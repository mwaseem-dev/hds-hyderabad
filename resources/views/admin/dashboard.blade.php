<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-sky-tint text-brand-sky-deep px-2.5 py-0.5 rounded-full mb-1">
                    Dispatch Control Center
                </span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Operations Dashboard
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Home Delivery Services Hyderabad — Daily Order Dispatch &amp; Metrics Overview ({{ config('app.timezone') }})
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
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
                   class="bg-white rounded-2xl p-6 border-2 border-sky-100 border-l-4 border-l-brand-yellow shadow-sm hover:shadow-lg transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-amber-700">Pending Review</span>
                        <span class="w-9 h-9 rounded-xl bg-brand-yellow-light text-amber-600 flex items-center justify-center text-sm shadow-xs">⏳</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-slate-900 group-hover:text-amber-600 transition">
                        {{ $statusCounts['pending'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Requires rider assignment</span>
                </a>

                <!-- Confirmed -->
                <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}"
                   class="bg-white rounded-2xl p-6 border-2 border-sky-100 border-l-4 border-l-brand-sky-deep shadow-sm hover:shadow-lg transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-brand-sky-deep">Confirmed / In Route</span>
                        <span class="w-9 h-9 rounded-xl bg-brand-sky-tint text-brand-sky-deep flex items-center justify-center text-sm shadow-xs">🏍️</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition">
                        {{ $statusCounts['confirmed'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Rider dispatched to store</span>
                </a>

                <!-- Delivered -->
                <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}"
                   class="bg-white rounded-2xl p-6 border-2 border-sky-100 border-l-4 border-l-emerald-500 shadow-sm hover:shadow-lg transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">Delivered</span>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shadow-xs">✅</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-slate-900 group-hover:text-emerald-600 transition">
                        {{ $statusCounts['delivered'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Fulfilled successfully</span>
                </a>

                <!-- Cancelled -->
                <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}"
                   class="bg-white rounded-2xl p-6 border-2 border-sky-100 border-l-4 border-l-brand-red shadow-sm hover:shadow-lg transition group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-brand-red">Cancelled</span>
                        <span class="w-9 h-9 rounded-xl bg-brand-red-light text-brand-red flex items-center justify-center text-sm shadow-xs">✕</span>
                    </div>
                    <div class="text-3xl font-heading font-extrabold text-slate-900 group-hover:text-brand-red transition">
                        {{ $statusCounts['cancelled'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-1 block">Voided or store closed</span>
                </a>
            </div>

            <!-- PERIOD METRICS & DELIVERY CHARGES ROW -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                <!-- Orders Today -->
                <div class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-xs uppercase font-extrabold tracking-wider text-brand-sky-deep mb-1">Today</span>
                    <div class="text-2xl font-heading font-extrabold text-slate-900">
                        {{ $timeMetrics['today'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">Orders created today</span>
                </div>

                <!-- Orders This Week -->
                <div class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-xs uppercase font-extrabold tracking-wider text-brand-sky-deep mb-1">This Week</span>
                    <div class="text-2xl font-heading font-extrabold text-slate-900">
                        {{ $timeMetrics['this_week'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">Mon – Sun range</span>
                </div>

                <!-- Orders This Month -->
                <div class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-xs uppercase font-extrabold tracking-wider text-brand-purple-deep mb-1">This Month</span>
                    <div class="text-2xl font-heading font-extrabold text-slate-900">
                        {{ $timeMetrics['this_month'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">{{ now()->format('F Y') }}</span>
                </div>

                <!-- Total Orders -->
                <div class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-xs uppercase font-extrabold tracking-wider text-gray-500 mb-1">All-Time Orders</span>
                    <div class="text-2xl font-heading font-extrabold text-slate-900">
                        {{ $statusCounts['total'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block">Total recorded slips</span>
                </div>

                <!-- Delivery Charges Sum (Delivered Orders) -->
                <div class="bg-gradient-to-br from-emerald-50 to-white rounded-2xl p-5 border-2 border-emerald-200 shadow-xs">
                    <span class="block text-xs uppercase font-extrabold tracking-wider text-emerald-800 mb-1">Delivery Charges Set</span>
                    <div class="text-2xl font-heading font-extrabold text-emerald-700">
                        Rs. {{ number_format($deliveryChargesSum, 2) }}
                    </div>
                    <span class="text-[11px] text-emerald-800 mt-0.5 block">Delivered orders only (not item costs)</span>
                </div>
            </div>

            <!-- CATALOG & SERVICES OVERVIEW ROW -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <a href="{{ route('admin.products.index') }}" class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition flex items-center justify-between group">
                    <div>
                        <span class="block text-xs uppercase font-extrabold tracking-wider text-brand-purple-deep">Shop Catalog</span>
                        <div class="text-2xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition">
                            {{ $catalogCounts['products'] }} Products
                        </div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-brand-purple-light flex items-center justify-center text-2xl">🛍️</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition flex items-center justify-between group">
                    <div>
                        <span class="block text-xs uppercase font-extrabold tracking-wider text-brand-sky-deep">Categories</span>
                        <div class="text-2xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition">
                            {{ $catalogCounts['categories'] }} Categories
                        </div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-brand-sky-tint flex items-center justify-center text-2xl">🗂️</span>
                </a>

                <a href="{{ route('admin.services.index') }}" class="bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition flex items-center justify-between group">
                    <div>
                        <span class="block text-xs uppercase font-extrabold tracking-wider text-amber-600">Active Services</span>
                        <div class="text-2xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition">
                            {{ $catalogCounts['active_services'] }} Active Services
                        </div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-brand-yellow-light flex items-center justify-center text-2xl">⚡</span>
                </a>
            </div>

            <!-- RECENT PENDING ORDERS DESK -->
            <div class="bg-white rounded-2xl border-2 border-sky-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-sky-100 flex items-center justify-between bg-brand-sky-light/40">
                    <div>
                        <h2 class="font-heading font-extrabold text-lg text-slate-900 flex items-center gap-2">
                            <span>🚨</span> Urgent: Pending Orders Awaiting Action
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">Orders submitted by customers needing rider assignment</p>
                    </div>

                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
                        Filter all pending ({{ $statusCounts['pending'] }}) →
                    </a>
                </div>

                @if ($recentPendingOrders->isEmpty())
                    <div class="p-8 text-center text-gray-500 text-sm">
                        <p class="font-semibold text-slate-700">No pending orders at this moment.</p>
                        <p class="text-xs text-gray-400 mt-1">All incoming slips have been processed!</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold">
                                <tr>
                                    <th class="px-6 py-3.5">Reference</th>
                                    <th class="px-6 py-3.5">Customer</th>
                                    <th class="px-6 py-3.5">Pickup Location</th>
                                    <th class="px-6 py-3.5">Items Summary</th>
                                    <th class="px-6 py-3.5">Time</th>
                                    <th class="px-6 py-3.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($recentPendingOrders as $order)
                                    <tr class="hover:bg-brand-yellow-light/30 transition">
                                        <td class="px-6 py-4 font-extrabold text-brand-sky-deep font-mono">
                                            #{{ $order->reference }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-900">{{ $order->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->phone }}</div>
                                        </td>
                                        <td class="px-6 py-4 font-medium text-slate-700">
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
                                               class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-heading font-extrabold bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-xs transition">
                                                Review &amp; Assign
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
            <div class="bg-white rounded-2xl border-2 border-sky-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-sky-100 flex items-center justify-between bg-brand-sky-light/40">
                    <div>
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">
                            Recent Order Activity
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">Last 5 customer orders submitted across all statuses</p>
                    </div>

                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
                        View all orders history →
                    </a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="p-8 text-center text-gray-500 text-sm">
                        No orders recorded yet.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold">
                                <tr>
                                    <th class="px-6 py-3.5">Reference</th>
                                    <th class="px-6 py-3.5">Customer</th>
                                    <th class="px-6 py-3.5">Pickup Location</th>
                                    <th class="px-6 py-3.5">Status</th>
                                    <th class="px-6 py-3.5">Delivery Charge</th>
                                    <th class="px-6 py-3.5">Date</th>
                                    <th class="px-6 py-3.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($recentOrders as $order)
                                    <tr class="hover:bg-sky-50/40 transition">
                                        <td class="px-6 py-4 font-extrabold text-brand-sky-deep font-mono">
                                            #{{ $order->reference }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-900">{{ $order->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->phone }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-700">{{ $order->pickup_shop }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $order->status->badgeClasses() }}">
                                                {{ $order->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-extrabold text-slate-900">
                                            {{ $order->formattedDeliveryCharge() }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->created_at->format('d M, h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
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
