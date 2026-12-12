<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();

        return view('owner.dashboard', [
            'todayOrderCount' => Order::query()
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->count(),
            'todayOrderValue' => Order::query()
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->sum('total'),
            'bestSeller' => DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereBetween('orders.created_at', [$startOfDay, $endOfDay])
                ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as quantity'))
                ->groupBy('order_items.product_name')
                ->orderByDesc('quantity')
                ->orderBy('order_items.product_name')
                ->first(),
            'recentOrders' => Order::query()
                ->with('user:id,name')
                ->latest('created_at')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
