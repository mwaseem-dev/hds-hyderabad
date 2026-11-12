<x-public-layout>
    <x-slot:title>Order Confirmed — Delivery Slip #{{ $order['reference'] ?? sprintf('HDS-%06d', $order['id']) }}</x-slot:title>

    <section class="py-16 lg:py-24 bg-gradient-to-b from-brand-sky-light to-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Success Card -->
            <div class="bg-white rounded-3xl p-8 sm:p-12 border-2 border-sky-200 shadow-xl shadow-sky-100/60 text-center">
                <!-- Checkmark Icon -->
                <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm ring-4 ring-brand-yellow/40">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <span class="inline-block bg-brand-sky-tint text-brand-sky-deep font-heading font-extrabold text-xs uppercase tracking-widest px-3.5 py-1.5 rounded-full mb-3 border border-sky-200">
                    Slip Dispatched Successfully
                </span>

                <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mb-3">
                    Thank You, {{ $order['name'] }}!
                </h1>

                <p class="text-gray-600 text-sm sm:text-base max-w-lg mx-auto mb-8 leading-relaxed">
                    We have received your delivery slip <strong class="text-brand-sky-deep font-extrabold">#{{ $order['reference'] ?? sprintf('HDS-%06d', $order['id']) }}</strong>. Our Hyderabad dispatch desk is reviewing your order to assign the closest available rider.
                </p>

                <!-- WhatsApp Quick Action Callout -->
                <div class="bg-emerald-50 rounded-2xl p-6 border-2 border-emerald-200 mb-8 text-left">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-emerald-900 flex items-center gap-2">
                                <span>💬</span> Fast-Track Confirmation via WhatsApp
                            </h3>
                            <p class="text-xs text-emerald-700 mt-1">
                                Click below to instantly forward your prefilled order slip details directly to our WhatsApp dispatch desk for instant rider allocation.
                            </p>
                        </div>

                        <a href="{{ $order['whatsapp_url'] }}" target="_blank" rel="noopener"
                           class="shrink-0 w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-heading font-extrabold text-sm bg-emerald-600 hover:bg-emerald-700 text-white shadow-md hover:shadow-lg transition transform active:scale-95">
                            <span>Also Send on WhatsApp</span>
                            <svg class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.303-.058.116-.087.188-.173.289l-.26.302c-.087.101-.177.21-.077.382.101.173.449.741.965 1.2.664.592 1.224.776 1.397.863.173.086.274.072.375-.044.101-.115.433-.505.549-.679.115-.173.231-.144.39-.086s1.011.477 1.184.563.289.13.332.202c.043.073.043.42-.101.825z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Order Receipt Slip Details -->
                <div class="bg-brand-sky-light/50 rounded-2xl p-6 border-2 border-dashed border-brand-sky text-left text-sm space-y-4 mb-8">
                    <div class="border-b border-sky-200 pb-3 flex justify-between items-center">
                        <span class="font-heading font-extrabold text-brand-sky-deep uppercase text-xs">Dispatch Ticket</span>
                        <span class="font-heading font-extrabold text-slate-900 text-base">#{{ $order['reference'] ?? sprintf('HDS-%06d', $order['id']) }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-bold">Customer Name</span>
                            <span class="font-bold text-slate-900">{{ $order['name'] }}</span>
                        </div>
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-bold">Contact Phone</span>
                            <span class="font-bold text-slate-900">{{ $order['phone'] }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-bold">Pickup Shop / Store</span>
                        <span class="font-semibold text-slate-900">{{ $order['pickup_shop'] }}</span>
                    </div>

                    <div>
                        <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-bold">Items Required</span>
                        <p class="text-slate-700 bg-white p-3 rounded-xl border border-sky-100 mt-1 whitespace-pre-line">{{ $order['items'] }}</p>
                    </div>

                    <div>
                        <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-bold">Delivery Address</span>
                        <span class="font-semibold text-slate-900">{{ $order['address'] }}</span>
                    </div>
                </div>

                <!-- Secondary Actions -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl text-sm font-extrabold text-brand-sky-deep bg-brand-sky-light hover:bg-sky-100 border border-sky-200 transition">
                        ← Return to Home Page
                    </a>
                    <a href="{{ route('home') }}#order" class="px-6 py-3 rounded-xl text-sm font-extrabold bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-sm transition">
                        ⚡ Submit Another Order
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
