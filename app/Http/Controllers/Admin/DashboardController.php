<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with real aggregate metrics and recent activity.
     */
    public function index(): View
    {
        $now = now();

        $statusCounts = [
            'pending' => Order::where('status', OrderStatus::Pending)->count(),
            'confirmed' => Order::where('status', OrderStatus::Confirmed)->count(),
            'delivered' => Order::where('status', OrderStatus::Delivered)->count(),
            'cancelled' => Order::where('status', OrderStatus::Cancelled)->count(),
            'total' => Order::count(),
        ];

        $timeMetrics = [
            'today' => Order::whereDate('created_at', $now->toDateString())->count(),
            'this_week' => Order::whereBetween('created_at', [$now->clone()->startOfWeek(), $now->clone()->endOfWeek()])->count(),
            'this_month' => Order::whereBetween('created_at', [$now->clone()->startOfMonth(), $now->clone()->endOfMonth()])->count(),
        ];

        // Sum of delivery charges on delivered orders (labeled clearly as delivery charges, not sales)
        $deliveryChargesSum = (float) Order::where('status', OrderStatus::Delivered)->sum('delivery_charge');

        $catalogCounts = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'active_services' => Service::where('is_active', true)->count(),
        ];

        // 5 most recent orders across all statuses
        $recentOrders = Order::latest()->take(5)->get();

        // 5 most recent pending orders
        $recentPendingOrders = Order::where('status', OrderStatus::Pending)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'statusCounts',
            'timeMetrics',
            'deliveryChargesSum',
            'catalogCounts',
            'recentOrders',
            'recentPendingOrders'
        ));
    }
}
