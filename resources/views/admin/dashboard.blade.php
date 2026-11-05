<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl text-charcoal">
                    Operations Dashboard
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Home Delivery Services Hyderabad — Daily Order Dispatch & Metrics Overview ({{ config('app.timezone') }})
                </p>
            </div>

            <div class="flex items-center gap-3">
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
                        {{ $statusCounts['pending'] }}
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
                        {{ $statusCounts['confirmed'] }}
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
                        {{ $statusCounts['delivered'] }}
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
                        {{ $statusCounts['cancelled'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Voided or store closed</span>
                </a>
            </div>

            <!-- PERIOD METRICS & DELIVERY CHARGES ROW -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                <!-- Orders Today -->
                <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
                    <span class="block text-xs uppercase font-bold tracking-wider text-gray-400 mb-1">Today</span>
                    <div class="text-2xl font-heading font-extrabold text-charcoal">
                        {{ $timeMetrics['today'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">Orders created today</span>
                </div>

                <!-- Orders This Week -->
                <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
                    <span class="block text-xs uppercase font-bold tracking-wider text-gray-400 mb-1">This Week</span>
                    <div class="text-2xl font-heading font-extrabold text-charcoal">
                        {{ $timeMetrics['this_week'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">Mon – Sun range</span>
                </div>

                <!-- Orders This Month -->
                <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
                    <span class="block text-xs uppercase font-bold tracking-wider text-gray-400 mb-1">This Month</span>
                    <div class="text-2xl font-heading font-extrabold text-charcoal">
                        {{ $timeMetrics['this_month'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">{{ now()->format('F Y') }}</span>
                </div>

                <!-- Total Orders -->
                <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
                    <span class="block text-xs uppercase font-bold tracking-wider text-gray-400 mb-1">All-Time Orders</span>
                    <div class="text-2xl font-heading font-extrabold text-charcoal">
                        {{ $statusCounts['total'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">Total recorded slips</span>
                </div>

                <!-- Delivery Charges Sum (Delivered Orders) -->
                <div class="bg-emerald-50/70 rounded-2xl p-5 border border-emerald-200 shadow-xs">
                    <span class="block text-xs uppercase font-bold tracking-wider text-emerald-800 mb-1">Delivery Charges Set</span>
                    <div class="text-2xl font-heading font-extrabold text-emerald-700">
                        Rs. {{ number_format($deliveryChargesSum, 2) }}
                    </div>
                    <span class="text-[11px] text-emerald-800 mt-0.5 block">Delivered orders only (not item costs)</span>
                </div>
            </div>

            <!-- CATALOG & SERVICES OVERVIEW ROW -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <a href="{{ route('admin.products.index') }}" class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs hover:border-brand-yellow transition flex items-center justify-between group">
                    <div>
                        <span class="block text-xs uppercase font-bold tracking-wider text-gray-400">Shop Catalog</span>
                        <div class="text-2xl font-heading font-extrabold text-charcoal group-hover:text-teal-accent transition">
                            {{ $catalogCounts['products'] }} Products
                        </div>
                    </div>
                    <span class="text-2xl">🛍️</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs hover:border-brand-yellow transition flex items-center justify-between group">
                    <div>
                        <span class="block text-xs uppercase font-bold tracking-wider text-gray-400">Categories</span>
                        <div class="text-2xl font-heading font-extrabold text-charcoal group-hover:text-teal-accent transition">
                            {{ $catalogCounts['categories'] }} Categories
                        </div>
                    </div>
                    <span class="text-2xl">🗂️</span>
                </a>

                <a href="{{ route('admin.services.index') }}" class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs hover:border-brand-yellow transition flex items-center justify-between group">
                    <div>
                        <span class="block text-xs uppercase font-bold tracking-wider text-gray-400">Active Services</span>
                        <div class="text-2xl font-heading font-extrabold text-charcoal group-hover:text-teal-accent transition">
                            {{ $catalogCounts['active_services'] }} Active Services
                        </div>
                    </div>
                    <span class="text-2xl">⚡</span>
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
                        Filter all pending ({{ $statusCounts['pending'] }}) →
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
                                    <th class="px-6 py-3">Reference</th>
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
                                        <td class="px-6 py-4 font-bold text-charcoal font-mono">
                                            #{{ $order->reference }}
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

            <!-- 5 MOST RECENT ORDERS (ACROSS ALL STATUSES) -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-charcoal">
                            Recent Order Activity
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">Last 5 customer orders submitted across all statuses</p>
                    </div>

                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-teal-accent hover:underline">
                        View all orders history →
                    </a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="p-8 text-center text-gray-500 text-sm">
                        No orders recorded yet.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold">
                                <tr>
                                    <th class="px-6 py-3">Reference</th>
                                    <th class="px-6 py-3">Customer</th>
                                    <th class="px-6 py-3">Pickup Location</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Delivery Charge</th>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($recentOrders as $order)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 font-bold text-charcoal font-mono">
                                            #{{ $order->reference }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-charcoal">{{ $order->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->phone }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-700">{{ $order->pickup_shop }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $order->status->badgeClasses() }}">
                                                {{ $order->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-charcoal">
                                            {{ $order->formattedDeliveryCharge() }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->created_at->format('d M, h:i A') }}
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
