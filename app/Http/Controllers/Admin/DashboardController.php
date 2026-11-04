<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with status counts and recent activity.
     */
    public function index(): View
    {
        $counts = [
            'pending' => Order::where('status', OrderStatus::Pending)->count(),
            'confirmed' => Order::where('status', OrderStatus::Confirmed)->count(),
            'delivered' => Order::where('status', OrderStatus::Delivered)->count(),
            'cancelled' => Order::where('status', OrderStatus::Cancelled)->count(),
            'total' => Order::count(),
        ];

        $recentPendingOrders = Order::where('status', OrderStatus::Pending)
            ->latest()
            ->take(5)
            ->get();

        $recentDelivered = Order::where('status', OrderStatus::Delivered)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('counts', 'recentPendingOrders', 'recentDelivered'));
    }
}
