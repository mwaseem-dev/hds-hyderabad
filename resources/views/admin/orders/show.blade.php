<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
                    ← Back to Orders
                </a>
                <span class="text-sky-200">|</span>
                <h1 class="font-heading font-extrabold text-2xl text-slate-900">
                    Dispatch Slip #{{ $order->reference }}
                </h1>
                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $order->status->badgeClasses() }}">
                    {{ $order->status->label() }}
                </span>
            </div>

            <div class="text-xs text-gray-500">
                Submitted: {{ $order->created_at->format('d M Y, h:i A') }} ({{ $order->created_at->diffForHumans() }})
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Message -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm font-bold shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <!-- Left 2 Cols: Order Details Slip -->
                <div class="lg:col-span-2 bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <div class="border-b border-sky-100 pb-4 flex items-center justify-between">
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">
                            Customer Order Slip Details
                        </h2>

                        <!-- Direct WhatsApp to Customer -->
                        @php
                            $customerPhoneDigits = preg_replace('/\D+/', '', $order->phone);
                            // If local format e.g. 0300..., convert to 92300... for wa.me
                            if (str_starts_with($customerPhoneDigits, '03')) {
                                $customerPhoneDigits = '92' . substr($customerPhoneDigits, 1);
                            }
                        @endphp
                        <a href="https://wa.me/{{ $customerPhoneDigits }}?text={{ rawurlencode("Assalam-o-Alaikum {$order->name}, this is HDS Hyderabad regarding your delivery slip #{$order->reference}.") }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-extrabold bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs transition">
                            <span>💬 WhatsApp Customer</span>
                        </a>
                    </div>

                    <!-- Customer Info Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="bg-brand-sky-light/50 p-4 rounded-xl border border-sky-100">
                            <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-extrabold mb-1">Customer Name</span>
                            <span class="font-heading font-extrabold text-base text-slate-900">{{ $order->name }}</span>
                        </div>

                        <div class="bg-brand-sky-light/50 p-4 rounded-xl border border-sky-100">
                            <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-extrabold mb-1">Phone Number</span>
                            <a href="tel:{{ $order->phone }}" class="font-heading font-extrabold text-base text-brand-sky-deep hover:underline block">
                                {{ $order->phone }}
                            </a>
                        </div>
                    </div>

                    <!-- Pickup Location -->
                    <div class="bg-brand-sky-light/50 p-4 rounded-xl border border-sky-100">
                        <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-extrabold mb-1">Pickup Store / Area</span>
                        <span class="font-extrabold text-slate-900 text-base">{{ $order->pickup_shop }}</span>
                    </div>

                    <!-- Items Description -->
                    <div class="bg-brand-sky-light/50 p-4 rounded-xl border border-sky-100">
                        <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-extrabold mb-1">Items Requested</span>
                        <div class="bg-white p-3.5 rounded-xl border border-sky-100 text-slate-800 text-sm leading-relaxed whitespace-pre-line mt-1">
                            {{ $order->items }}
                        </div>
                    </div>

                    <!-- Drop-off Address -->
                    <div class="bg-brand-sky-light/50 p-4 rounded-xl border border-sky-100">
                        <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-extrabold mb-1">Delivery Address in Hyderabad</span>
                        <span class="font-semibold text-slate-900 text-sm leading-relaxed block">{{ $order->address }}</span>
                    </div>
                </div>

                <!-- Right 1 Col: Status & Delivery Charge Editor -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 border-2 border-sky-100 shadow-sm space-y-6">
                    <h2 class="font-heading font-extrabold text-lg text-slate-900 border-b border-sky-100 pb-4">
                        Dispatch Controls
                    </h2>

                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-5">
                        @csrf
                        @method('PATCH')

                        <!-- Status Selection -->
                        <div>
                            <label for="status" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-2">
                                Order Status <span class="text-brand-red">*</span>
                            </label>
                            <select name="status" id="status" required
                                    class="w-full px-3 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm font-semibold focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                                @foreach (\App\Enums\OrderStatus::cases() as $statusCase)
                                    <option value="{{ $statusCase->value }}" {{ old('status', $order->status->value) === $statusCase->value ? 'selected' : '' }}>
                                        {{ $statusCase->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Delivery Charge Input -->
                        <div>
                            <label for="delivery_charge" class="block font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep mb-2">
                                Delivery Charge (PKR)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-xs font-bold">
                                    Rs.
                                </span>
                                <input type="number" step="0.01" min="0" max="99999.99" name="delivery_charge" id="delivery_charge"
                                       value="{{ old('delivery_charge', $order->delivery_charge) }}"
                                       placeholder="e.g. 250.00"
                                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-sky-200 text-slate-900 text-sm font-bold focus:border-brand-sky-deep focus:ring-2 focus:ring-brand-sky/25">
                            </div>
                            <span class="text-[11px] text-gray-400 mt-1 block">Set fair delivery rate based on trip distance</span>
                            @error('delivery_charge')
                                <p class="text-brand-red text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Update Button -->
                        <div class="pt-2">
                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl font-heading font-extrabold text-sm bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm hover:shadow transition">
                                Save Slip Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
