<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of orders with status filtering and pagination.
     */
    public function index(Request $request): View
    {
        $selectedStatus = $request->query('status');
        $search = $request->query('search');
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Order::query()->latest();

        if ($selectedStatus && in_array($selectedStatus, array_column(OrderStatus::cases(), 'value'))) {
            $query->where('status', $selectedStatus);
        }

        $query->search($search);
        $query->dateRange($from, $to);

        $orders = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', OrderStatus::Pending)->count(),
            'confirmed' => Order::where('status', OrderStatus::Confirmed)->count(),
            'delivered' => Order::where('status', OrderStatus::Delivered)->count(),
            'cancelled' => Order::where('status', OrderStatus::Cancelled)->count(),
        ];

        return view('admin.orders.index', compact('orders', 'selectedStatus', 'search', 'from', 'to', 'counts'));
    }

    /**
     * Display the specified order details.
     */
    public function show(Order $order): View
    {
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update the specified order's status and delivery charge.
     */
    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $order->update([
            'status' => $request->validated('status'),
            'delivery_charge' => $request->validated('delivery_charge'),
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Order #{$order->reference} status and delivery charge updated successfully.");
    }
}
