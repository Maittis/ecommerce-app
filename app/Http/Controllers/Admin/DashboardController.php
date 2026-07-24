<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $orderCount = Order::count();
        $pendingOrders = Order::pending()->count();
        $processingOrders = Order::processing()->count();
        $completedOrders = Order::completed()->count();

        $productCount = Product::count();
        $publishedProducts = Product::published()->count();
        $outOfStockProducts = Product::where('stock_status', 'outofstock')->count();

        $userCount = User::count();
        $customerCount = User::customers()->count();
        $activeUsers = User::active()->count();

        $completedStatuses = ['delivered', 'shipped', 'completed', 'processing'];
        $revenue = Order::whereIn('status', $completedStatuses)->sum('total');

        $todayRevenue = Order::whereIn('status', $completedStatuses)
            ->whereDate('created_at', today())
            ->sum('total');

        $monthRevenue = Order::whereIn('status', $completedStatuses)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        // Revenue chart (last 30 days)
        $revenueChart = Order::select(
            DB::raw("strftime('%Y-%m-%d', created_at) as date"),
            DB::raw('SUM(total) as total')
        )
            ->whereIn('status', $completedStatuses)
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        // Orders chart (last 30 days)
        $ordersChart = Order::select(
            DB::raw("strftime('%Y-%m-%d', created_at) as date"),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        // Orders by status (pie chart)
        $ordersByStatus = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Revenue by category (pie chart)
        $revenueByCategory = OrderItem::select(
            'categories.name as category_name',
            DB::raw('SUM(order_items.price * order_items.quantity) as total')
        )
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $completedStatuses)
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->pluck('total', 'category_name');

        // Top selling products
        $topProducts = OrderItem::select(
            'products.name',
            'products.featured_image',
            DB::raw('SUM(order_items.quantity) as total_qty'),
            DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
        )
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $completedStatuses)
            ->groupBy('products.id', 'products.name', 'products.featured_image')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'orderCount', 'pendingOrders', 'processingOrders', 'completedOrders',
            'productCount', 'publishedProducts', 'outOfStockProducts',
            'userCount', 'customerCount', 'activeUsers',
            'revenue', 'todayRevenue', 'monthRevenue',
            'recentOrders', 'revenueChart', 'ordersChart',
            'ordersByStatus', 'revenueByCategory', 'topProducts'
        ));
    }
}
