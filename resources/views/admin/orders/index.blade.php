<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-extrabold text-2xl text-charcoal">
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
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-semibold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- SEARCH & DATE RANGE FILTER BAR -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-200 shadow-xs">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-stretch md:items-end">
                    @if (! empty($selectedStatus))
                        <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    @endif

                    <!-- Search Input -->
                    <div class="flex-grow">
                        <label for="search" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1">
                            Search Orders
                        </label>
                        <input type="text" name="search" id="search" value="{{ $search }}"
                               placeholder="Search customer name, phone, or shop..."
                               class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-charcoal text-xs focus:border-teal-accent focus:ring-1 focus:ring-teal-accent">
                    </div>

                    <!-- Date From -->
                    <div class="w-full md:w-40">
                        <label for="from" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1">
                            From Date
                        </label>
                        <input type="date" name="from" id="from" value="{{ $from }}"
                               class="w-full px-3 py-2 rounded-xl border border-gray-300 text-charcoal text-xs focus:border-teal-accent focus:ring-1 focus:ring-teal-accent">
                    </div>

                    <!-- Date To -->
                    <div class="w-full md:w-40">
                        <label for="to" class="block font-heading font-bold text-xs uppercase tracking-wider text-charcoal mb-1">
                            To Date
                        </label>
                        <input type="date" name="to" id="to" value="{{ $to }}"
                               class="w-full px-3 py-2 rounded-xl border border-gray-300 text-charcoal text-xs focus:border-teal-accent focus:ring-1 focus:ring-teal-accent">
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="w-full md:w-auto px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover shadow-xs transition">
                            Apply
                        </button>
                        @if ($search || $from || $to)
                            <a href="{{ route('admin.orders.index', array_filter(['status' => $selectedStatus])) }}"
                               class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-gray-500 hover:text-charcoal bg-gray-100 hover:bg-gray-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- STATUS FILTER PILLS -->
            <div class="flex flex-wrap gap-2 items-center">
                <a href="{{ route('admin.orders.index', array_filter(['search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-bold transition flex items-center gap-2 {{ empty($selectedStatus) ? 'bg-charcoal text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                    <span>All Orders</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ empty($selectedStatus) ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'pending', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-bold transition flex items-center gap-2 {{ $selectedStatus === 'pending' ? 'bg-amber-500 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-amber-50 border border-gray-200' }}">
                    <span>Pending</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $counts['pending'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'confirmed', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-bold transition flex items-center gap-2 {{ $selectedStatus === 'confirmed' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-blue-50 border border-gray-200' }}">
                    <span>Confirmed</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'confirmed' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800' }}">{{ $counts['confirmed'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'delivered', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-bold transition flex items-center gap-2 {{ $selectedStatus === 'delivered' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-emerald-50 border border-gray-200' }}">
                    <span>Delivered</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'delivered' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $counts['delivered'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', array_filter(['status' => 'cancelled', 'search' => $search, 'from' => $from, 'to' => $to])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-heading font-bold transition flex items-center gap-2 {{ $selectedStatus === 'cancelled' ? 'bg-rose-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-rose-50 border border-gray-200' }}">
                    <span>Cancelled</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $selectedStatus === 'cancelled' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800' }}">{{ $counts['cancelled'] }}</span>
                </a>
            </div>

            <!-- ORDERS TABLE -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                @if ($orders->isEmpty())
                    <div class="p-12 text-center text-gray-500">
                        <span class="text-3xl block mb-2">📋</span>
                        <p class="font-heading font-bold text-base text-gray-700">No orders found</p>
                        <p class="text-xs text-gray-400 mt-1">There are no orders matching the selected filter criteria.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-heading font-bold tracking-wider">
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
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($orders as $order)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <td class="px-6 py-4 font-heading font-extrabold text-charcoal font-mono">
                                            #{{ $order->reference }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-charcoal">{{ $order->name }}</div>
                                            <a href="tel:{{ $order->phone }}" class="text-xs text-teal-accent hover:underline font-semibold block">
                                                {{ $order->phone }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-medium text-gray-800 block">{{ $order->pickup_shop }}</span>
                                            <span class="text-xs text-gray-500 block max-w-xs truncate">{{ $order->items }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $order->status->badgeClasses() }}">
                                                {{ $order->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($order->delivery_charge !== null)
                                                <span class="font-bold text-charcoal">{{ $order->formattedDeliveryCharge() }}</span>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Not set</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                            {{ $order->created_at->format('d M Y, h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-heading font-bold bg-charcoal text-white hover:bg-charcoal-700 transition">
                                                View Slip
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION LINKS -->
                    <div class="p-6 border-t border-gray-100">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
