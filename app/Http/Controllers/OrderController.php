<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Store a newly created delivery order.
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        // Honeypot check (single-place check):
        // If a bot filled out the hidden "website" field, silently redirect without saving
        if ($request->filled('website')) {
            session()->flash('order_summary', [
                'id' => rand(1000, 9999),
                'name' => $request->input('name'),
                'phone' => $request->input('phone'),
                'pickup_shop' => $request->input('pickup_shop'),
                'items' => $request->input('items'),
                'address' => $request->input('address'),
                'whatsapp_url' => 'https://wa.me/'.preg_replace('/\D+/', '', config('hds.whatsapp', '923001234567')),
            ]);

            return redirect()->route('order.success');
        }

        // Save genuine order to database
        $order = Order::create([
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'pickup_shop' => $request->validated('pickup_shop'),
            'items' => $request->validated('items'),
            'address' => $request->validated('address'),
            'status' => OrderStatus::Pending,
            'delivery_charge' => null,
        ]);

        // Flash only needed fields to the session (no order ID in URL)
        session()->flash('order_summary', [
            'id' => $order->id,
            'reference' => $order->reference,
            'name' => $order->name,
            'phone' => $order->phone,
            'pickup_shop' => $order->pickup_shop,
            'items' => $order->items,
            'address' => $order->address,
            'whatsapp_url' => $order->whatsAppUrl(),
        ]);

        return redirect()->route('order.success');
    }

    /**
     * Display the order success confirmation page.
     * Order data is retrieved exclusively from session flash.
     */
    public function success(Request $request): View|RedirectResponse
    {
        $orderSummary = $request->session()->get('order_summary');

        if (! $orderSummary) {
            return redirect()->route('home');
        }

        return view('orders.success', ['order' => $orderSummary]);
    }
}
