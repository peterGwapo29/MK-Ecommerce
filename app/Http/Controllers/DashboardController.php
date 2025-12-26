<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $cancelledProductsQty = OrderItem::whereHas('order', fn($q) => $q->where('status', 'cancelled'))
            ->sum('quantity');

        $totalSales = Order::whereIn('status', ['paid', 'completed', 'shipped'])
            ->sum('total');

        $latestOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalOrders',
            'cancelledProductsQty',
            'totalSales',
            'latestOrders'
        ));
    }

    public function chartOverview()
    {
        $ordersByMonth = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as cnt")
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $salesByMonth = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COALESCE(SUM(total),0) as total")
            ->whereIn('status', ['paid', 'completed', 'shipped'])
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $sold = OrderItem::selectRaw("product_id, SUM(quantity) as sold_qty")
            ->groupBy('product_id');

        $marketableCount = DB::query()->fromSub($sold, 's')
            ->where('sold_qty', '>=', 10)
            ->count();

        $nonMarketableCount = DB::query()->fromSub($sold, 's')
            ->where('sold_qty', '<', 10)
            ->count();

        $labels = collect(range(0, 5))
            ->map(fn($i) => now()->subMonths(5 - $i)->format('Y-m'))
            ->values();

        $ordersMap = $ordersByMonth->keyBy('ym')->map->cnt;
        $salesMap  = $salesByMonth->keyBy('ym')->map->total;

        return response()->json([
            'labels' => $labels,
            'orders' => $labels->map(fn($m) => (int)($ordersMap[$m] ?? 0)),
            'sales'  => $labels->map(fn($m) => (float)($salesMap[$m] ?? 0)),
            'marketable' => $marketableCount,
            'non_marketable' => $nonMarketableCount,
        ]);
    }

    public function tableOrders(Request $request)
    {
        $q = Order::with('user')->latest();

        $total = $q->count();

        $start = (int) $request->get('start', 0);
        $len   = (int) $request->get('length', 10);

        $data = $q->skip($start)->take($len)->get()->map(function ($o) {
            return [
                'id' => $o->id,
                'customer' => $o->user ? ($o->user->first_name.' '.$o->user->last_name) : ('User #'.$o->user_id),
                'email' => $o->user?->email ?? '-',
                'payment_method' => $o->payment_method ?? '-',
                'payment_reference' => $o->payment_reference ?? '-',
                'total' => (float)$o->total,
                'status' => $o->status,
                'date' => $o->created_at->format('M d, Y'),
            ];
        });

        return response()->json([
            'draw' => (int) $request->get('draw', 1),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $data,
        ]);
    }

    public function tableMarketable(Request $request)
    {
        $base = Product::query()
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->selectRaw("products.id, products.name, products.price, COALESCE(SUM(order_items.quantity),0) as sold_qty")
            ->groupBy('products.id', 'products.name', 'products.price')
            ->havingRaw("COALESCE(SUM(order_items.quantity),0) >= 10")
            ->orderByDesc('sold_qty');

        return $this->datatableResponse($request, $base);
    }

    public function tableNonMarketable(Request $request)
    {
        $base = Product::query()
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->selectRaw("products.id, products.name, products.price, COALESCE(SUM(order_items.quantity),0) as sold_qty")
            ->groupBy('products.id', 'products.name', 'products.price')
            ->havingRaw("COALESCE(SUM(order_items.quantity),0) < 10")
            ->orderBy('sold_qty');

        return $this->datatableResponse($request, $base);
    }

    private function datatableResponse(Request $request, $query)
    {
        $total = $query->count();

        $start = (int) $request->get('start', 0);
        $len   = (int) $request->get('length', 10);

        $rows = $query->skip($start)->take($len)->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'price' => (float)$p->price,
                'sold_qty' => (int)$p->sold_qty,
            ];
        });

        return response()->json([
            'draw' => (int) $request->get('draw', 1),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $rows,
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,paid,completed,cancelled'
        ]);

        $order->status = $request->status;
        $order->save();

        return response()->json(['message' => 'Updated', 'status' => $order->status], 200);
    }
}
