<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-sky-tint text-brand-sky-deep px-2 py-0.5 rounded-full mb-0.5">
                    Dispatch Control Center
                </span>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900 leading-tight">
                    Operations Dashboard
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">
                    Home Delivery Services Hyderabad — Daily Order Dispatch &amp; Metrics Overview ({{ config('app.timezone') }})
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-xs transition">
                    View All Orders →
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <!-- 4 STATUS STAT CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Pending -->
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                   class="bg-white rounded-xl p-3 sm:p-4 border-2 border-sky-100 border-l-4 border-l-brand-yellow shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-700">Pending Review</span>
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-brand-yellow-light text-amber-600 flex items-center justify-center text-xs shadow-xs">⏳</span>
                    </div>
                    <div class="text-2xl font-heading font-extrabold text-slate-900 group-hover:text-amber-600 transition leading-tight">
                        {{ $statusCounts['pending'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block truncate">Requires rider assignment</span>
                </a>

                <!-- Confirmed -->
                <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}"
                   class="bg-white rounded-xl p-3 sm:p-4 border-2 border-sky-100 border-l-4 border-l-brand-sky-deep shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-brand-sky-deep">Confirmed / In Route</span>
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-brand-sky-tint text-brand-sky-deep flex items-center justify-center text-xs shadow-xs">🏍️</span>
                    </div>
                    <div class="text-2xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition leading-tight">
                        {{ $statusCounts['confirmed'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block truncate">Rider dispatched to store</span>
                </a>

                <!-- Delivered -->
                <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}"
                   class="bg-white rounded-xl p-3 sm:p-4 border-2 border-sky-100 border-l-4 border-l-emerald-500 shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Delivered</span>
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs shadow-xs">✅</span>
                    </div>
                    <div class="text-2xl font-heading font-extrabold text-slate-900 group-hover:text-emerald-600 transition leading-tight">
                        {{ $statusCounts['delivered'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block truncate">Fulfilled successfully</span>
                </a>

                <!-- Cancelled -->
                <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}"
                   class="bg-white rounded-xl p-3 sm:p-4 border-2 border-sky-100 border-l-4 border-l-brand-red shadow-xs hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-brand-red">Cancelled</span>
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-brand-red-light text-brand-red flex items-center justify-center text-xs shadow-xs">✕</span>
                    </div>
                    <div class="text-2xl font-heading font-extrabold text-slate-900 group-hover:text-brand-red transition leading-tight">
                        {{ $statusCounts['cancelled'] }}
                    </div>
                    <span class="text-[11px] text-gray-500 mt-0.5 block truncate">Voided or store closed</span>
                </a>
            </div>

            <!-- PERIOD METRICS & DELIVERY CHARGES ROW -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                <!-- Orders Today -->
                <div class="bg-white rounded-xl p-3 sm:p-3.5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-brand-sky-deep mb-0.5 truncate">Today</span>
                    <div class="text-xl font-heading font-extrabold text-slate-900 leading-tight">
                        {{ $timeMetrics['today'] }}
                    </div>
                    <span class="text-[10px] sm:text-[11px] text-gray-500 mt-0.5 block truncate">Orders created today</span>
                </div>

                <!-- Orders This Week -->
                <div class="bg-white rounded-xl p-3 sm:p-3.5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-brand-sky-deep mb-0.5 truncate">This Week</span>
                    <div class="text-xl font-heading font-extrabold text-slate-900 leading-tight">
                        {{ $timeMetrics['this_week'] }}
                    </div>
                    <span class="text-[10px] sm:text-[11px] text-gray-500 mt-0.5 block truncate">Mon – Sun range</span>
                </div>

                <!-- Orders This Month -->
                <div class="bg-white rounded-xl p-3 sm:p-3.5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-brand-purple-deep mb-0.5 truncate">This Month</span>
                    <div class="text-xl font-heading font-extrabold text-slate-900 leading-tight">
                        {{ $timeMetrics['this_month'] }}
                    </div>
                    <span class="text-[10px] sm:text-[11px] text-gray-500 mt-0.5 block truncate">{{ now()->format('F Y') }}</span>
                </div>

                <!-- Total Orders -->
                <div class="bg-white rounded-xl p-3 sm:p-3.5 border-2 border-sky-100 shadow-xs">
                    <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-gray-500 mb-0.5 truncate">All-Time Orders</span>
                    <div class="text-xl font-heading font-extrabold text-slate-900 leading-tight">
                        {{ $statusCounts['total'] }}
                    </div>
                    <span class="text-[10px] sm:text-[11px] text-gray-500 mt-0.5 block truncate">Total recorded slips</span>
                </div>

                <!-- Delivery Charges Sum (Delivered Orders) -->
                <div class="col-span-2 sm:col-span-1 bg-gradient-to-br from-emerald-50 to-white rounded-xl p-3 sm:p-3.5 border-2 border-emerald-200 shadow-xs">
                    <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-emerald-800 mb-0.5 truncate">Delivery Charges Set</span>
                    <div class="text-lg sm:text-xl font-heading font-extrabold text-emerald-700 leading-tight truncate">
                        Rs. {{ number_format($deliveryChargesSum, 2) }}
                    </div>
                    <span class="text-[10px] sm:text-[11px] text-emerald-800 mt-0.5 block truncate">Delivered orders only</span>
                </div>
            </div>

            <!-- CATALOG & SERVICES OVERVIEW ROW -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <a href="{{ route('admin.products.index') }}" class="bg-white rounded-xl p-3 sm:p-3.5 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-sm transition flex items-center justify-between group">
                    <div>
                        <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-brand-purple-deep">Shop Catalog</span>
                        <div class="text-lg sm:text-xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition leading-tight">
                            {{ $catalogCounts['products'] }} Products
                        </div>
                    </div>
                    <span class="w-9 h-9 rounded-xl bg-brand-purple-light flex items-center justify-center text-lg">🛍️</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="bg-white rounded-xl p-3 sm:p-3.5 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-sm transition flex items-center justify-between group">
                    <div>
                        <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-brand-sky-deep">Categories</span>
                        <div class="text-lg sm:text-xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition leading-tight">
                            {{ $catalogCounts['categories'] }} Categories
                        </div>
                    </div>
                    <span class="w-9 h-9 rounded-xl bg-brand-sky-tint flex items-center justify-center text-lg">🗂️</span>
                </a>

                <a href="{{ route('admin.services.index') }}" class="bg-white rounded-xl p-3 sm:p-3.5 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-sm transition flex items-center justify-between group">
                    <div>
                        <span class="block text-[10px] sm:text-[11px] uppercase font-extrabold tracking-wider text-amber-600">Active Services</span>
                        <div class="text-lg sm:text-xl font-heading font-extrabold text-slate-900 group-hover:text-brand-sky-deep transition leading-tight">
                            {{ $catalogCounts['active_services'] }} Active Services
                        </div>
                    </div>
                    <span class="w-9 h-9 rounded-xl bg-brand-yellow-light flex items-center justify-center text-lg">⚡</span>
                </a>
            </div>

            <!-- RECENT PENDING ORDERS DESK -->
            <div class="bg-white rounded-2xl border-2 border-sky-100 shadow-sm overflow-hidden">
                <div class="px-4 py-3 sm:px-5 sm:py-3.5 border-b border-sky-100 flex items-center justify-between bg-brand-sky-light/40">
                    <div>
                        <h2 class="font-heading font-extrabold text-base text-slate-900 flex items-center gap-1.5 leading-snug">
                            <span>🚨</span> Urgent: Pending Orders Awaiting Action
                        </h2>
                        <p class="text-[11px] text-gray-500">Orders submitted by customers needing rider assignment</p>
                    </div>

                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline whitespace-nowrap ml-2">
                        Filter all pending ({{ $statusCounts['pending'] }}) →
                    </a>
                </div>

                @if ($recentPendingOrders->isEmpty())
                    <div class="p-6 text-center text-gray-500 text-sm">
                        <p class="font-semibold text-slate-700">No pending orders at this moment.</p>
                        <p class="text-xs text-gray-400 mt-0.5">All incoming slips have been processed!</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold">
                                <tr>
                                    <th class="px-4 py-2.5">Reference</th>
                                    <th class="px-4 py-2.5">Customer</th>
                                    <th class="px-4 py-2.5">Pickup Location</th>
                                    <th class="px-4 py-2.5">Items Summary</th>
                                    <th class="px-4 py-2.5">Time</th>
                                    <th class="px-4 py-2.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($recentPendingOrders as $order)
                                    <tr class="hover:bg-brand-yellow-light/30 transition">
                                        <td class="px-4 py-2.5 sm:py-3 font-extrabold text-brand-sky-deep font-mono">
                                            #{{ $order->reference }}
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3">
                                            <div class="font-bold text-slate-900 leading-snug">{{ $order->name }}</div>
                                            <div class="text-[11px] text-gray-500">{{ $order->phone }}</div>
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 font-medium text-slate-700">
                                            {{ $order->pickup_shop }}
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 text-gray-600 max-w-xs truncate">
                                            {{ $order->items }}
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->created_at->diffForHumans() }}
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-heading font-extrabold bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-xs transition">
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
                <div class="px-4 py-3 sm:px-5 sm:py-3.5 border-b border-sky-100 flex items-center justify-between bg-brand-sky-light/40">
                    <div>
                        <h2 class="font-heading font-extrabold text-base text-slate-900 leading-snug">
                            Recent Order Activity
                        </h2>
                        <p class="text-[11px] text-gray-500">Last 5 customer orders submitted across all statuses</p>
                    </div>

                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline whitespace-nowrap ml-2">
                        View all orders history →
                    </a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="p-6 text-center text-gray-500 text-sm">
                        No orders recorded yet.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold">
                                <tr>
                                    <th class="px-4 py-2.5">Reference</th>
                                    <th class="px-4 py-2.5">Customer</th>
                                    <th class="px-4 py-2.5">Pickup Location</th>
                                    <th class="px-4 py-2.5">Status</th>
                                    <th class="px-4 py-2.5">Delivery Charge</th>
                                    <th class="px-4 py-2.5">Date</th>
                                    <th class="px-4 py-2.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($recentOrders as $order)
                                    <tr class="hover:bg-sky-50/40 transition">
                                        <td class="px-4 py-2.5 sm:py-3 font-extrabold text-brand-sky-deep font-mono">
                                            #{{ $order->reference }}
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3">
                                            <div class="font-bold text-slate-900 leading-snug">{{ $order->name }}</div>
                                            <div class="text-[11px] text-gray-500">{{ $order->phone }}</div>
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 text-slate-700">{{ $order->pickup_shop }}</td>
                                        <td class="px-4 py-2.5 sm:py-3">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $order->status->badgeClasses() }}">
                                                {{ $order->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 font-extrabold text-slate-900">
                                            {{ $order->formattedDeliveryCharge() }}
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->created_at->format('d M, h:i A') }}
                                        </td>
                                        <td class="px-4 py-2.5 sm:py-3 text-right">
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
