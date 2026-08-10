<?php

namespace App\Http\Controllers;

use App\Support\Canteen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        Canteen::expireUnpaidOrders();

        $today   = now()->toDateString();
        $canteen = Canteen::employeeCanteen();

        $ordersQ = DB::table('orders')->whereDate('created_at', $today);
        if ($canteen) {
            $ordersQ->where('canteen_id', $canteen->id);
        }

        $stats = [
            'pending'   => (clone $ordersQ)->where('status', 'pending')->count(),
            'preparing' => (clone $ordersQ)->where('status', 'preparing')->count(),
            'ready'     => (clone $ordersQ)->where('status', 'ready')->count(),
            'completed' => (clone $ordersQ)->where('status', 'completed')->count(),
            'menu'      => $canteen
                ? DB::table('canteen_menu_items')->where('canteen_id', $canteen->id)->count()
                : DB::table('menu_schedule')->where('day_of_week', now()->dayOfWeekIso)->distinct('menu_item_id')->count('menu_item_id'),
            'sales'     => $this->salesForDate($today, $canteen?->id),
        ];

        $recentQ = DB::table('orders')->latest('created_at')->limit(8);
        if ($canteen) {
            $recentQ->where('canteen_id', $canteen->id);
        }
        $recent = $recentQ->get()->map(fn ($order) => $this->decorateOrder($order));

        $topItems = DB::table('order_items')
            ->join('menu_items', 'menu_items.id', '=', 'order_items.item_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->whereDate('orders.created_at', $today)
            ->when($canteen, fn ($q) => $q->where('orders.canteen_id', $canteen->id))
            ->select('menu_items.name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('employee.dashboard', compact('stats', 'recent', 'topItems', 'canteen'));
    }

    public function orders(string $status, Request $request)
    {
        Canteen::expireUnpaidOrders();

        $canteen = Canteen::employeeCanteen();

        $orders = DB::table('orders')
            ->when($request->integer('order_id'), fn ($q, $id) => $q->where('id', $id))
            ->where('status', $status)
            ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
            ->latest('created_at')
            ->get()
            ->map(fn ($order) => $this->decorateOrder($order));

        return view('employee.orders', compact('orders', 'status'));
    }

    public function pos()
    {
        $canteen = Canteen::employeeCanteen();

        if ($canteen) {
            $items = DB::table('canteen_menu_items')
                ->join('menu_items', 'menu_items.id', '=', 'canteen_menu_items.menu_item_id')
                ->where('canteen_menu_items.canteen_id', $canteen->id)
                ->select(
                    'menu_items.id', 'menu_items.name', 'menu_items.price', 'menu_items.category',
                    'canteen_menu_items.stock'
                )
                ->orderBy('menu_items.category')
                ->orderBy('menu_items.name')
                ->get();
        } else {
            $items = DB::table('menu_items')->orderBy('category')->orderBy('name')->get();
        }

        $customers = [
            'students' => DB::table('students')->where('is_active', true)->orderBy('last_name')->get(),
            'teachers' => DB::table('teachers')->where('is_active', true)->orderBy('last_name')->get(),
        ];

        return view('employee.pos', compact('items', 'customers', 'canteen'));
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'customer_type' => ['required', 'in:Walk-in,Student,Teacher'],
            'customer_id'   => ['nullable', 'integer'],
            'items'         => ['required', 'array'],
        ]);

        $canteen = Canteen::employeeCanteen();

        $orderId = DB::transaction(function () use ($data, $canteen) {
            $orderId = DB::table('orders')->insertGetId([
                'student_id' => $data['customer_type'] === 'Student' ? $data['customer_id'] : null,
                'teacher_id' => $data['customer_type'] === 'Teacher' ? $data['customer_id'] : null,
                'canteen_id' => $canteen?->id,
                'status'     => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($data['items'] as $itemId => $quantity) {
                $quantity = (int) $quantity;
                if ($quantity < 1) {
                    continue;
                }

                if ($canteen) {
                    $cmi = DB::table('canteen_menu_items')
                        ->where('canteen_id', $canteen->id)
                        ->where('menu_item_id', $itemId)
                        ->lockForUpdate()
                        ->first();
                    if (!$cmi) {
                        continue;
                    }
                    $quantity = min($quantity, (int) $cmi->stock);
                } else {
                    $item = DB::table('menu_items')->where('id', $itemId)->lockForUpdate()->first();
                    if (!$item) {
                        continue;
                    }
                    $quantity = min($quantity, (int) $item->stock);
                }

                if ($quantity < 1) {
                    continue;
                }

                DB::table('order_items')->insert(['order_id' => $orderId, 'item_id' => $itemId, 'quantity' => $quantity]);
            }

            return $orderId;
        });

        return redirect()->route('employee.orders', 'pending')->with('success', "Order #{$orderId} created successfully.");
    }

    public function markPaid(int $id)
    {
        $canteen = Canteen::employeeCanteen();

        $transactionId = DB::transaction(function () use ($id, $canteen) {
            $order = DB::table('orders')->where('id', $id)->where('status', 'pending')
                ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
                ->lockForUpdate()->first();
            if (!$order) {
                return null;
            }

            if (\Carbon\Carbon::parse($order->updated_at)->addSeconds(Canteen::orderExpirySeconds())->isPast()) {
                DB::table('orders')->where('id', $id)->update(['status' => 'cancelled', 'updated_at' => now()]);
                return null;
            }

            $lines = DB::table('order_items')->where('order_id', $id)->get();

            // Verify stock
            foreach ($lines as $line) {
                if ($canteen) {
                    $cmi = DB::table('canteen_menu_items')
                        ->where('canteen_id', $canteen->id)
                        ->where('menu_item_id', $line->item_id)
                        ->lockForUpdate()->first();
                    if (!$cmi || $cmi->stock < $line->quantity) {
                        return null;
                    }
                } else {
                    $item = DB::table('menu_items')->where('id', $line->item_id)->lockForUpdate()->first();
                    if (!$item || $item->stock < $line->quantity) {
                        return null;
                    }
                }
            }

            // Deduct stock
            foreach ($lines as $line) {
                if ($canteen) {
                    DB::table('canteen_menu_items')
                        ->where('canteen_id', $canteen->id)
                        ->where('menu_item_id', $line->item_id)
                        ->decrement('stock', $line->quantity);
                } else {
                    DB::table('menu_items')->where('id', $line->item_id)->decrement('stock', $line->quantity);
                }
            }

            $existing = DB::table('transactions')->where('order_id', $id)->where('payment_status', 'completed')->first();
            if ($existing) {
                $transactionId = $existing->id;
            } else {
                $transactionId = DB::table('transactions')->insertGetId([
                    'order_id'         => $id,
                    'amount'           => Canteen::orderTotal($id),
                    'transaction_date' => now(),
                    'payment_status'   => 'completed',
                    'processed_by'     => Canteen::personId(Canteen::user()['username'], 'Staff') ?? DB::table('employees')->value('id'),
                ]);
            }

            DB::table('orders')->where('id', $id)->update(['status' => 'preparing', 'updated_at' => now()]);
            return $transactionId;
        });

        if (!$transactionId) {
            return back()->with('error', 'Cannot mark paid. The order may be expired, already processed, or stock is not enough.');
        }

        return redirect()
            ->route('employee.receipt', $transactionId)
            ->with('success', 'Payment recorded. Transaction ID: '.Canteen::transactionCode($transactionId));
    }

    public function markPreparing(int $id)
    {
        $canteen = Canteen::employeeCanteen();
        $updated = DB::table('orders')->where('id', $id)->where('status', 'pending')
            ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
            ->update(['status' => 'preparing', 'updated_at' => now()]);

        if (!$updated) {
            return back()->with('error', "Order #{$id} not found or cannot be updated.");
        }
        return back()->with('success', "Order #{$id} marked as preparing.");
    }

    public function markReady(int $id)
    {
        $canteen = Canteen::employeeCanteen();
        $updated = DB::table('orders')->where('id', $id)->where('status', 'preparing')
            ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
            ->update(['status' => 'ready', 'updated_at' => now()]);

        if (!$updated) {
            return back()->with('error', "Order #{$id} not found or cannot be updated.");
        }
        return back()->with('success', "Order #{$id} is ready for pickup.");
    }

    public function markCompleted(int $id)
    {
        $canteen = Canteen::employeeCanteen();
        $updated = DB::table('orders')->where('id', $id)->where('status', 'ready')
            ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
            ->update(['status' => 'completed', 'pickup_time' => now(), 'updated_at' => now()]);

        if (!$updated) {
            return back()->with('error', "Order #{$id} not found or cannot be updated.");
        }
        return back()->with('success', "Order #{$id} completed.");
    }

    public function cancel(int $id)
    {
        $canteen = Canteen::employeeCanteen();
        $updated = DB::table('orders')->where('id', $id)->whereIn('status', ['pending', 'preparing'])
            ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
            ->update(['status' => 'cancelled', 'updated_at' => now()]);

        if (!$updated) {
            return back()->with('error', "Order #{$id} not found or cannot be cancelled.");
        }
        return back()->with('success', 'Order cancelled.');
    }

    public function dailySales(Request $request)
    {
        $date    = $request->input('date', now()->toDateString());
        $canteen = Canteen::employeeCanteen();

        $orders = DB::table('orders')
            ->whereDate('created_at', $date)
            ->where('status', 'completed')
            ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
            ->get()
            ->map(fn ($order) => $this->decorateOrder($order));

        $totalSales = $this->salesForDate($date, $canteen?->id);

        return view('employee.daily-sales', compact('orders', 'date', 'totalSales'));
    }

    public function details(int $id)
    {
        $canteen = Canteen::employeeCanteen();

        $visible = DB::table('orders')->where('id', $id)
            ->when($canteen, fn ($q) => $q->where('canteen_id', $canteen->id))
            ->exists();

        if (!$visible) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        $lines = DB::table('order_items')
            ->join('menu_items', 'menu_items.id', '=', 'order_items.item_id')
            ->where('order_items.order_id', $id)
            ->select('menu_items.name', 'menu_items.price', 'order_items.quantity')
            ->get();

        return response()->json(['items' => $lines, 'total' => Canteen::orderTotal($id)]);
    }

    public function receipt(int $id)
    {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        abort_if(!$transaction, 404);

        $order = DB::table('orders')->where('id', $transaction->order_id)->first();
        abort_if(!$order, 404);

        $order = $this->decorateOrder($order);
        $lines = DB::table('order_items')
            ->join('menu_items', 'menu_items.id', '=', 'order_items.item_id')
            ->where('order_items.order_id', $order->id)
            ->select('menu_items.name', 'menu_items.price', 'order_items.quantity')
            ->get();

        $transaction->code = Canteen::transactionCode($transaction->id);

        return view('employee.receipt', compact('transaction', 'order', 'lines'));
    }

    private function decorateOrder(object $order): object
    {
        $customer = 'Walk-in';
        $type     = 'Walk-in';
        if ($order->student_id) {
            $s        = DB::table('students')->where('id', $order->student_id)->first();
            $customer = $s ? "{$s->first_name} {$s->last_name}" : 'Student';
            $type     = 'Student';
        } elseif ($order->teacher_id) {
            $t        = DB::table('teachers')->where('id', $order->teacher_id)->first();
            $customer = $t ? "{$t->first_name} {$t->last_name}" : 'Teacher';
            $type     = 'Teacher';
        }

        $order->customer_name = $customer;
        $order->customer_type = $type;
        $order->total         = Canteen::orderTotal($order->id);

        $transaction              = DB::table('transactions')->where('order_id', $order->id)->where('payment_status', 'completed')->latest('transaction_date')->first();
        $order->transaction_id    = $transaction?->id;
        $order->transaction_code  = $transaction ? Canteen::transactionCode($transaction->id) : null;
        $order->expires_at        = $order->status === 'pending'
            ? \Carbon\Carbon::parse($order->updated_at)->addSeconds(Canteen::orderExpirySeconds())
            : null;
        $order->preferred_time    = $order->preferred_time ?? null;

        return $order;
    }

    private function salesForDate(string $date, ?int $canteenId = null): float
    {
        return (float) DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'menu_items.id', '=', 'order_items.item_id')
            ->whereDate('orders.created_at', $date)
            ->where('orders.status', 'completed')
            ->when($canteenId, fn ($q) => $q->where('orders.canteen_id', $canteenId))
            ->sum(DB::raw('order_items.quantity * menu_items.price'));
    }

}
