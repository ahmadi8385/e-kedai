<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $startOfDay = now()->startOfDay();
        $endOfDay = now()->endOfDay();
        $search = $request->string('q')->trim()->toString();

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
            'categories' => Category::query()
                ->orderBy('name')
                ->get(),
            'popularProducts' => Product::query()
                ->with('category')
                ->withSum('orderItems', 'quantity')
                ->where('is_active', true)
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%');
                })
                ->orderByDesc('order_items_sum_quantity')
                ->latest('id')
                ->limit(4)
                ->get(),
        ]);
    }
}
