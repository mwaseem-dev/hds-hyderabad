<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                    Operations Dashboard
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Home Delivery Services Hyderabad — Daily Order Dispatch Overview
                </p>
            </div>

            <div>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 rounded-lg font-heading font-bold text-xs uppercase tracking-wider bg-charcoal text-white hover:bg-charcoal-700 transition">
                    View All Orders →
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- 4 STATUS STAT CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Pending -->
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                   class="bg-white rounded-2xl p-6 border-l-4 border-amber-400 shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Pending Review</span>
                        <span class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-sm">⏳</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-charcoal group-hover:text-amber-600 transition">
                        {{ $counts['pending'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Requires rider assignment</span>
                </a>

                <!-- Confirmed -->
                <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}"
                   class="bg-white rounded-2xl p-6 border-l-4 border-blue-500 shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Confirmed / In Route</span>
                        <span class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-sm">🏍️</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-charcoal group-hover:text-blue-600 transition">
                        {{ $counts['confirmed'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Rider dispatched to store</span>
                </a>

                <!-- Delivered -->
                <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}"
                   class="bg-white rounded-2xl p-6 border-l-4 border-emerald-500 shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Delivered</span>
                        <span class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">✅</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-charcoal group-hover:text-emerald-600 transition">
                        {{ $counts['delivered'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Fulfilled successfully</span>
                </a>

                <!-- Cancelled -->
                <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}"
                   class="bg-white rounded-2xl p-6 border-l-4 border-rose-500 shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Cancelled</span>
                        <span class="w-8 h-8 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-sm">✕</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-charcoal group-hover:text-rose-600 transition">
                        {{ $counts['cancelled'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Voided or shop closed</span>
                </a>
            </div>

            <!-- RECENT PENDING ORDERS DESK -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-charcoal flex items-center gap-2">
                            <span>🚨</span> Urgent: Pending Orders Awaiting Action
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">Orders submitted by customers needing rider assignment</p>
                    </div>

                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-xs font-bold text-teal-accent hover:underline">
                        Filter all pending ({{ $counts['pending'] }}) →
                    </a>
                </div>

                @if ($recentPendingOrders->isEmpty())
                    <div class="p-8 text-center text-gray-500 text-sm">
                        <p class="font-medium text-gray-600">No pending orders at this moment.</p>
                        <p class="text-xs text-gray-400 mt-1">All incoming slips have been processed!</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold">
                                <tr>
                                    <th class="px-6 py-3">Slip #</th>
                                    <th class="px-6 py-3">Customer</th>
                                    <th class="px-6 py-3">Pickup Location</th>
                                    <th class="px-6 py-3">Items Summary</th>
                                    <th class="px-6 py-3">Time</th>
                                    <th class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($recentPendingOrders as $order)
                                    <tr class="hover:bg-amber-50/40 transition">
                                        <td class="px-6 py-4 font-bold text-charcoal">
                                            #{{ $order->id }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-charcoal">{{ $order->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->phone }}</div>
                                        </td>
                                        <td class="px-6 py-4 font-medium text-gray-700">
                                            {{ $order->pickup_shop }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 max-w-xs truncate">
                                            {{ $order->items }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->created_at->diffForHumans() }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-heading font-bold bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                                                Review & Assign
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- RECENT FULFILLED DELIVERIES -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-charcoal">
                            Recent Completed Deliveries
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">Recently fulfilled customer orders</p>
                    </div>

                    <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="text-xs font-bold text-teal-accent hover:underline">
                        View delivered history →
                    </a>
                </div>

                @if ($recentDelivered->isEmpty())
                    <div class="p-8 text-center text-gray-500 text-sm">
                        No delivered orders recorded yet.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold">
                                <tr>
                                    <th class="px-6 py-3">Slip #</th>
                                    <th class="px-6 py-3">Customer</th>
                                    <th class="px-6 py-3">Pickup Location</th>
                                    <th class="px-6 py-3">Delivery Charge</th>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3 text-right">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($recentDelivered as $order)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 font-bold text-charcoal">#{{ $order->id }}</td>
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-charcoal">{{ $order->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->phone }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-700">{{ $order->pickup_shop }}</td>
                                        <td class="px-6 py-4 font-bold text-emerald-700">
                                            {{ $order->formattedDeliveryCharge() }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->updated_at->format('d M, h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-teal-accent hover:underline">
                                                View Slip
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

