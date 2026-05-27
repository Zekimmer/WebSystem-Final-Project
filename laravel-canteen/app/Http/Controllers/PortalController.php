<?php

namespace App\Http\Controllers;

use App\Support\Canteen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortalController extends Controller
{
    public function dashboard()
    {
        Canteen::expireUnpaidOrders();

        $day = now()->dayOfWeekIso;

        // All canteens that have items scheduled today (for the selector)
        $canteens = DB::table('canteens')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Default to first canteen; fall back to null (General Canteen / unassigned)
        $selectedId = request()->integer('canteen_id') ?: ($canteens->first()?->id ?? null);
        $selected   = $canteens->firstWhere('id', $selectedId);

        $query = DB::table('menu_schedule')
            ->join('menu_items', 'menu_items.id', '=', 'menu_schedule.menu_item_id')
            ->where('menu_schedule.day_of_week', $day);

        if ($selectedId) {
            // Show only items offered by the selected canteen
            $query->join('canteen_menu_items', function ($join) use ($selectedId) {
                $join->on('canteen_menu_items.menu_item_id', '=', 'menu_items.id')
                     ->where('canteen_menu_items.canteen_id', $selectedId);
            })->select(
                'menu_items.id', 'menu_items.name', 'menu_items.price',
                'menu_items.category', 'menu_items.image_url',
                'canteen_menu_items.stock',
                DB::raw("{$selectedId} as canteen_id")
            );
        } else {
            // No canteens set up yet — show all scheduled items with global stock
            $query->select(
                'menu_items.id', 'menu_items.name', 'menu_items.price',
                'menu_items.category', 'menu_items.image_url',
                'menu_items.stock',
                DB::raw('NULL as canteen_id')
            );
        }

        $items = $query->orderBy('menu_items.category')->orderBy('menu_items.name')->get();

        return view('portal.dashboard', compact('items', 'canteens', 'selected', 'selectedId'));
    }

    public function addToOrder(Request $request)
    {
        $data = $request->validate([
            'item_id'    => ['required', 'integer', 'exists:menu_items,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
            'canteen_id' => ['nullable', 'integer', 'exists:canteens,id'],
        ]);

        $user = Canteen::user();
        if (!in_array($user['role'], ['Student', 'Teacher'], true)) {
            return back()->with('error', 'Only students and teachers can place orders.');
        }

        $personId = Canteen::personId($user['username'], $user['role']);
        if (!$personId) {
            return back()->with('error', 'Could not identify your account.');
        }

        $canteenId = $data['canteen_id'] ?: null;
        $item      = DB::table('menu_items')->where('id', $data['item_id'])->first();

        // Check stock — use canteen-specific stock if assigned, else global stock
        if ($canteenId) {
            $cmi = DB::table('canteen_menu_items')
                ->where('canteen_id', $canteenId)
                ->where('menu_item_id', $data['item_id'])
                ->first();
            $availableStock = $cmi ? $cmi->stock : 0;
        } else {
            $availableStock = $item->stock;
        }

        if ($availableStock < $data['quantity']) {
            return back()->with('error', 'Item is unavailable or stock is not enough.');
        }

        $ownerColumn = $user['role'] === 'Student' ? 'student_id' : 'teacher_id';

        // Find existing draft — enforce single-canteen per order only when both have a canteen
        $order = DB::table('orders')
            ->where($ownerColumn, $personId)
            ->where('status', 'draft')
            ->latest('created_at')
            ->first();

        if ($order && $order->canteen_id && $canteenId && $order->canteen_id != $canteenId) {
            $existingCanteen = DB::table('canteens')->where('id', $order->canteen_id)->value('name');
            return back()->with('error', "Your current order is from {$existingCanteen}. Confirm or clear it before ordering from a different canteen.");
        }

        if (!$order) {
            $orderId = DB::table('orders')->insertGetId([
                'student_id' => $user['role'] === 'Student' ? $personId : null,
                'teacher_id' => $user['role'] === 'Teacher' ? $personId : null,
                'canteen_id' => $canteenId,
                'status'     => 'draft',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $order = DB::table('orders')->where('id', $orderId)->first();
        } elseif (!$order->canteen_id && $canteenId) {
            DB::table('orders')->where('id', $order->id)->update(['canteen_id' => $canteenId]);
        }

        $line   = DB::table('order_items')->where('order_id', $order->id)->where('item_id', $item->id)->first();
        $newQty = ($line->quantity ?? 0) + $data['quantity'];

        if ($newQty > $availableStock) {
            return back()->with('error', "You can only order up to {$availableStock} pcs of {$item->name}.");
        }

        if ($line) {
            DB::table('order_items')->where('id', $line->id)->update(['quantity' => $newQty]);
        } else {
            DB::table('order_items')->insert(['order_id' => $order->id, 'item_id' => $item->id, 'quantity' => $data['quantity']]);
        }

        return back()->with('success', "Added to Order #{$order->id}.");
    }

    public function myOrder()
    {
        Canteen::expireUnpaidOrders();

        $order = $this->currentDraftOrder();
        $lines = collect();

        if ($order) {
            $lines = DB::table('order_items')
                ->join('menu_items', 'menu_items.id', '=', 'order_items.item_id')
                ->where('order_items.order_id', $order->id)
                ->select('order_items.*', 'menu_items.name', 'menu_items.price', 'menu_items.stock')
                ->get();
        }

        return view('portal.my-order', compact('order', 'lines'));
    }

    public function updateOrderItem(Request $request, int $id)
    {
        $quantity = max(0, (int) $request->input('quantity'));
        $line = DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.id', $id)
            ->where('orders.status', 'draft')
            ->select('order_items.*')
            ->first();

        if (!$line) {
            return back()->with('error', 'Order item not found or cannot be edited.');
        }

        if ($quantity === 0) {
            DB::table('order_items')->where('id', $id)->delete();
        } else {
            DB::table('order_items')->where('id', $id)->update(['quantity' => $quantity]);
        }

        return back()->with('success', 'Order updated.');
    }

    public function removeOrderItem(int $id)
    {
        DB::table('order_items')->where('id', $id)->delete();

        return back()->with('success', 'Item removed.');
    }

    public function confirm(Request $request, int $id)
    {
        $hasItems = DB::table('order_items')->where('order_id', $id)->exists();

        if (!$hasItems) {
            return back()->with('error', 'You cannot confirm an empty order.');
        }

        $preferredTime = $request->input('preferred_time') ?: null;

        DB::table('orders')->where('id', $id)->where('status', 'draft')->update([
            'status' => 'pending',
            'preferred_time' => $preferredTime,
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('portal.orders', 'pending')
            ->with('success', "Order #{$id} confirmed. Please pay at the cashier within ".Canteen::orderExpiryLabel().".")
            ->with('show_payment_warning', $id);
    }

    public function orders(string $status)
    {
        Canteen::expireUnpaidOrders();

        $user = Canteen::user();
        $personId = Canteen::personId($user['username'], $user['role']);
        $ownerColumn = $user['role'] === 'Student' ? 'student_id' : 'teacher_id';

        $orders = DB::table('orders')
            ->where($ownerColumn, $personId)
            ->where('status', $status)
            ->latest('created_at')
            ->get()
            ->map(function ($order) {
                $order->total = Canteen::orderTotal($order->id);
                $order->expires_at = $order->status === 'pending'
                    ? \Carbon\Carbon::parse($order->updated_at)->addSeconds(Canteen::orderExpirySeconds())
                    : null;
                return $order;
            });

        $expiryLabel = Canteen::orderExpiryLabel();
        return view('portal.orders', compact('orders', 'status', 'expiryLabel'));
    }

    public function details(int $id)
    {
        $lines = DB::table('order_items')
            ->join('menu_items', 'menu_items.id', '=', 'order_items.item_id')
            ->where('order_items.order_id', $id)
            ->select('menu_items.name', 'menu_items.price', 'order_items.quantity')
            ->get();

        return response()->json(['items' => $lines, 'total' => Canteen::orderTotal($id)]);
    }

    private function currentDraftOrder(): ?object
    {
        $user = Canteen::user();
        if (!in_array($user['role'], ['Student', 'Teacher'], true)) {
            return null;
        }

        $personId = Canteen::personId($user['username'], $user['role']);
        $ownerColumn = $user['role'] === 'Student' ? 'student_id' : 'teacher_id';

        return DB::table('orders')->where($ownerColumn, $personId)->where('status', 'draft')->latest('created_at')->first();
    }
}
