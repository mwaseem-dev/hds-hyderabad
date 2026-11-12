<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-sky-tint text-brand-sky-deep px-2.5 py-0.5 rounded-full mb-1">
                    Dispatch Queue
                </span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Order Dispatch Slips
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Manage and update all customer delivery requests across Hyderabad
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Alert -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-bold flex items-center justify-between shadow-xs">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- SEARCH & DATE RANGE FILTER BAR -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border-2 border-sky-100 shadow-sm">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-stretch md:items-end">
                    @if (! empty($selectedStatus))
                        <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    @endif

                    <!-- Search Input -->
                    <div class="flex-grow">
                        <label for="search" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                            Search Orders
                        </label>
                        <input type="text" name="search" id="search" value="{{ $search }}"
                               placeholder="Search customer name, phone, or shop..."
                               class="w-full px-3.5 py-2 rounded-xl border border-sky-200 text-slate-900 text-xs focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                    </div>

                    <!-- Date From -->
                    <div class="w-full md:w-40">
                        <label for="from" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                            From Date
                        </label>
                        <input type="date" name="from" id="from" value="{{ $from }}"
                               class="w-full px-3 py-2 rounded-xl border border-sky-200 text-slate-900 text-xs focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                    </div>

                    <!-- Date To -->
                    <div class="w-full md:w-40">
                        <label for="to" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-1">
                            To Date
                        </label>
                        <input type="date" name="to" id="to" value="{{ $to }}"
                               class="w-full px-3 py-2 rounded-xl border border-sky-200 text-slate-900 text-xs focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="w-full md:w-auto px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-xs transition">
                            Apply
                        </button>
                        @if ($search || $from || $to)
                            <a href="{{ route('admin.orders.index', array_filter(['status' => $selectedStatus])) }}"
                               class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 bg-sky-50 hover:bg-sky-100 border border-sky-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- STATUS FILTER PILLS -->
            <div class="flex flex-wrap gap-2 items-center">
                <a href="{{ route('admin.orders.index', array_filter(['search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition flex items-center gap-2 {{ empty($selectedStatus) ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100' }}">
                    <span>All Orders</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ empty($selectedStatus) ? 'bg-white/20 text-white' : 'bg-sky-50 text-brand-sky-deep' }}">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'pending', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition flex items-center gap-2 {{ $selectedStatus === 'pending' ? 'bg-brand-yellow text-slate-900 shadow-sm' : 'bg-white text-slate-700 hover:bg-brand-yellow-light border-2 border-sky-100' }}">
                    <span>Pending</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'pending' ? 'bg-slate-900/15 text-slate-900' : 'bg-amber-100 text-amber-800' }}">{{ $counts['pending'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'confirmed', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition flex items-center gap-2 {{ $selectedStatus === 'confirmed' ? 'bg-brand-sky-deep text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-sky-50 border-2 border-sky-100' }}">
                    <span>Confirmed</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'confirmed' ? 'bg-white/20 text-white' : 'bg-sky-100 text-brand-sky-deep' }}">{{ $counts['confirmed'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'delivered', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition flex items-center gap-2 {{ $selectedStatus === 'delivered' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-emerald-50 border-2 border-sky-100' }}">
                    <span>Delivered</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'delivered' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $counts['delivered'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'cancelled', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-extrabold transition flex items-center gap-2 {{ $selectedStatus === 'cancelled' ? 'bg-brand-red text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-brand-red-light border-2 border-sky-100' }}">
                    <span>Cancelled</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'cancelled' ? 'bg-white/20 text-white' : 'bg-red-100 text-brand-red' }}">{{ $counts['cancelled'] }}</span>
                </a>
            </div>

            <!-- ORDERS TABLE -->
            <div class="bg-white rounded-2xl border-2 border-sky-100 shadow-sm overflow-hidden">
                @if ($orders->isEmpty())
                    <div class="p-12 text-center text-gray-500">
                        <span class="text-3xl block mb-2">📋</span>
                        <p class="font-heading font-extrabold text-base text-slate-700">No orders found</p>
                        <p class="text-xs text-gray-400 mt-1">There are no orders matching the selected filter criteria.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                            <thead class="bg-brand-sky-light text-brand-sky-deep text-xs uppercase font-heading font-extrabold tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Reference</th>
                                    <th class="px-6 py-4">Customer Details</th>
                                    <th class="px-6 py-4">Pickup Shop</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">Delivery Charge</th>
                                    <th class="px-6 py-4">Submitted</th>
                                    <th class="px-6 py-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-50">
                                @foreach ($orders as $order)
                                    <tr class="hover:bg-sky-50/40 transition">
                                        <td class="px-6 py-4 font-heading font-extrabold text-brand-sky-deep font-mono">
                                            #{{ $order->reference }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-900">{{ $order->name }}</div>
                                            <a href="tel:{{ $order->phone }}" class="text-xs text-brand-sky-deep hover:underline font-semibold block">
                                                {{ $order->phone }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-slate-800 block">{{ $order->pickup_shop }}</span>
                                            <span class="text-xs text-gray-500 block max-w-xs truncate">{{ $order->items }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $order->status->badgeClasses() }}">
                                                {{ $order->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($order->delivery_charge !== null)
                                                <span class="font-extrabold text-slate-900">{{ $order->formattedDeliveryCharge() }}</span>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Not set</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->created_at->format('d M Y, h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                               class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-heading font-extrabold bg-brand-sky-deep text-white hover:bg-sky-700 shadow-xs transition">
                                                View Slip
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION LINKS -->
                    <div class="p-6 border-t border-sky-100">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
