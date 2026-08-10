<?php

namespace App\Http\Controllers;

use App\Support\Canteen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();
        $canteen = Canteen::employeeCanteen();

        $ordersQ = DB::table('orders')->whereDate('created_at', $today);
        if ($canteen) {
            $ordersQ->where('canteen_id', $canteen->id);
        }

        $stats = [
            'menu_items'      => $canteen
                ? DB::table('canteen_menu_items')->where('canteen_id', $canteen->id)->count()
                : DB::table('menu_items')->count(),
            'scheduled_today' => DB::table('menu_schedule')->where('day_of_week', now()->dayOfWeekIso)->count(),
            'pending'         => (clone $ordersQ)->where('status', 'pending')->count(),
            'preparing'       => (clone $ordersQ)->where('status', 'preparing')->count(),
            'ready'           => (clone $ordersQ)->where('status', 'ready')->count(),
            'completed'       => (clone $ordersQ)->where('status', 'completed')->count(),
        ];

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

        return view('admin.dashboard', compact('stats', 'topItems'));
    }

    public function menu()
    {
        $canteen = Canteen::employeeCanteen();

        if ($canteen) {
            // Items this canteen currently offers
            $items = DB::table('canteen_menu_items')
                ->join('menu_items', 'menu_items.id', '=', 'canteen_menu_items.menu_item_id')
                ->where('canteen_menu_items.canteen_id', $canteen->id)
                ->select(
                    'menu_items.id', 'menu_items.name', 'menu_items.price',
                    'menu_items.category', 'menu_items.image_url',
                    'canteen_menu_items.stock', 'canteen_menu_items.id as cmi_id'
                )
                ->orderBy('menu_items.category')
                ->orderBy('menu_items.name')
                ->get();

            // Global items not yet offered by this canteen
            $assignedIds = $items->pluck('id')->all() ?: [0];
            $unassigned = DB::table('menu_items')
                ->whereNotIn('id', $assignedIds)
                ->orderBy('category')
                ->orderBy('name')
                ->get();
        } else {
            // Staff with no canteen assigned — show all items
            $items = DB::table('menu_items')
                ->orderBy('category')
                ->orderBy('name')
                ->get()
                ->map(function ($item) {
                    $item->cmi_id = null;
                    return $item;
                });
            $unassigned = collect();
        }

        return view('admin.menu', compact('items', 'canteen', 'unassigned'));
    }

    public function createMenu()
    {
        $canteen = Canteen::employeeCanteen();
        return view('admin.menu-form', ['item' => null, 'canteen' => $canteen]);
    }

    public function storeMenu(Request $request)
    {
        $data = $this->validateMenu($request);
        $image = $this->storeImage($request);

        $itemId = DB::table('menu_items')->insertGetId([
            'name'      => $data['name'],
            'price'     => $data['price'],
            'category'  => $data['category'] ?? null,
            'stock'     => $data['stock'],
            'image_url' => $image,
        ]);

        $canteen = Canteen::employeeCanteen();
        if ($canteen) {
            DB::table('canteen_menu_items')->insertOrIgnore([
                'canteen_id'   => $canteen->id,
                'menu_item_id' => $itemId,
                'stock'        => $data['stock'],
            ]);
        }

        return redirect()->route('admin.menu')->with('success', 'Menu item created and added to your canteen.');
    }

    public function assignToCanteen(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'stock'        => ['required', 'integer', 'min:0'],
        ]);

        $canteen = Canteen::employeeCanteen();
        if (!$canteen) {
            return back()->with('error', 'You are not assigned to a canteen.');
        }

        DB::table('canteen_menu_items')->updateOrInsert(
            ['canteen_id' => $canteen->id, 'menu_item_id' => $data['menu_item_id']],
            ['stock' => $data['stock']]
        );

        return back()->with('success', 'Item added to your canteen menu.');
    }

    public function editMenu(int $id)
    {
        $item = DB::table('menu_items')->where('id', $id)->first();
        abort_if(!$item, 404);

        $canteen = Canteen::employeeCanteen();
        if ($canteen) {
            $cmi = DB::table('canteen_menu_items')
                ->where('canteen_id', $canteen->id)
                ->where('menu_item_id', $id)
                ->first();
            if ($cmi) {
                $item->stock = $cmi->stock;
            }
        }

        return view('admin.menu-form', compact('item', 'canteen'));
    }

    public function updateMenu(Request $request, int $id)
    {
        $data = $this->validateMenu($request);
        $image = $this->storeImage($request);

        $update = [
            'name'     => $data['name'],
            'price'    => $data['price'],
            'category' => $data['category'] ?? null,
            'stock'    => $data['stock'],
        ];
        if ($image) {
            $update['image_url'] = $image;
        }

        DB::table('menu_items')->where('id', $id)->update($update);

        $canteen = Canteen::employeeCanteen();
        if ($canteen) {
            DB::table('canteen_menu_items')
                ->where('canteen_id', $canteen->id)
                ->where('menu_item_id', $id)
                ->update(['stock' => $data['stock']]);
        }

        return redirect()->route('admin.menu')->with('success', 'Menu item updated.');
    }

    public function deleteMenu(int $id)
    {
        $canteen = Canteen::employeeCanteen();

        if ($canteen) {
            // Remove from this canteen only — keep the global item
            DB::table('canteen_menu_items')
                ->where('canteen_id', $canteen->id)
                ->where('menu_item_id', $id)
                ->delete();
            return back()->with('success', 'Item removed from your canteen menu.');
        }

        // No canteen assigned — delete globally
        try {
            DB::table('menu_items')->where('id', $id)->delete();
            return back()->with('success', 'Menu item deleted.');
        } catch (\Illuminate\Database\QueryException $e) {
            // SQLSTATE 23000 = integrity constraint violation (e.g. a foreign
            // key from order_items still references this item). Any other
            // database error is a real failure and should surface normally
            // instead of being mislabeled as "used in existing orders".
            if ($e->getCode() === '23000') {
                return back()->with('error', 'Cannot delete: item is used in existing orders.');
            }
            throw $e;
        }
    }

    public function schedule()
    {
        $rows = DB::table('menu_schedule')
            ->join('menu_items', 'menu_items.id', '=', 'menu_schedule.menu_item_id')
            ->select('menu_schedule.*', 'menu_items.name', 'menu_items.category')
            ->orderBy('day_of_week')
            ->orderBy('name')
            ->get();
        $items = DB::table('menu_items')->orderBy('category')->orderBy('name')->get();

        return view('admin.schedule', compact('rows', 'items'));
    }

    public function storeSchedule(Request $request)
    {
        $data = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'menu_items'  => ['required', 'array'],
        ]);

        foreach ($data['menu_items'] as $itemId) {
            DB::table('menu_schedule')->updateOrInsert([
                'day_of_week'  => $data['day_of_week'],
                'menu_item_id' => $itemId,
            ]);
        }

        return back()->with('success', 'Menu schedule updated.');
    }

    public function deleteSchedule(int $id)
    {
        DB::table('menu_schedule')->where('id', $id)->delete();
        return back()->with('success', 'Schedule entry removed.');
    }


    private function validateMenu(Request $request): array
    {
        return $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'price'    => ['required', 'numeric', 'min:0'],
            'category' => ['nullable', 'string', 'max:50'],
            'stock'    => ['required', 'integer', 'min:0'],
        ]);
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $name = uniqid('', true).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('img/menu'), $name);

        return '/img/menu/'.$name;
    }
}
