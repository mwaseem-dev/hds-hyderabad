<x-public-layout>
    <x-slot:title>Order Confirmed — Delivery Slip #{{ $order['reference'] ?? sprintf('HDS-%06d', $order['id']) }}</x-slot:title>

    <section class="py-12 sm:py-20 bg-hds-bg">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Success Card -->
            <div class="bg-white rounded-[28px] p-8 sm:p-12 border-2 border-hds-line shadow-xs text-center">
                <!-- Checkmark Icon -->
                <div class="w-20 h-20 bg-emerald-100 text-[#14773d] rounded-full flex items-center justify-center mx-auto mb-6 shadow-xs ring-4 ring-hds-sun/40">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <span class="inline-block bg-hds-sky2 text-hds-navy font-heading font-extrabold text-xs uppercase tracking-widest px-3.5 py-1.5 rounded-full mb-3 border border-hds-line">
                    Slip Dispatched Successfully
                </span>

                <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-hds-ink mb-3">
                    Thank You, {{ $order['name'] }}!
                </h1>

                <p class="text-hds-muted text-sm sm:text-base max-w-lg mx-auto mb-8 leading-relaxed">
                    We have received your delivery slip <strong class="text-hds-navy font-extrabold">#{{ $order['reference'] ?? sprintf('HDS-%06d', $order['id']) }}</strong>. Our Hyderabad dispatch desk is reviewing your order to assign the closest available rider.
                </p>

                <!-- WhatsApp Quick Action Callout -->
                <div class="bg-emerald-50 rounded-2xl p-6 border-2 border-emerald-200 mb-8 text-left">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-heading font-extrabold text-base text-emerald-900 flex items-center gap-2">
                                <span>💬</span> Fast-Track Confirmation via WhatsApp
                            </h2>
                            <p class="text-xs text-emerald-800 mt-1">
                                Click below to instantly forward your prefilled order slip details directly to our WhatsApp dispatch desk for instant rider allocation.
                            </p>
                        </div>

                        <a href="{{ $order['whatsapp_url'] }}" target="_blank" rel="noopener"
                           class="shrink-0 w-full sm:w-auto hds-btn hds-btn-wa text-sm py-3 px-6 shadow-sm flex items-center justify-center gap-2">
                            <span>Also Send on WhatsApp</span>
                            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Order Receipt Slip Details -->
                <div class="bg-hds-bg rounded-2xl p-6 border-2 border-dashed border-hds-line text-left text-sm space-y-4 mb-8">
                    <div class="border-b border-hds-line pb-3 flex justify-between items-center">
                        <span class="font-heading font-extrabold text-hds-muted uppercase text-xs">Dispatch Ticket</span>
                        <span class="font-heading font-extrabold text-hds-ink text-base">#{{ $order['reference'] ?? sprintf('HDS-%06d', $order['id']) }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-hds-muted font-bold">Customer Name</span>
                            <span class="font-bold text-hds-ink">{{ $order['name'] }}</span>
                        </div>
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-hds-muted font-bold">Contact Phone</span>
                            <span class="font-bold text-hds-ink">{{ $order['phone'] }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs uppercase tracking-wider text-hds-muted font-bold">Pickup Shop / Store</span>
                        <span class="font-semibold text-hds-ink">{{ $order['pickup_shop'] }}</span>
                    </div>

                    <div>
                        <span class="block text-xs uppercase tracking-wider text-hds-muted font-bold">Items Required</span>
                        <p class="text-hds-ink bg-white p-3 rounded-xl border border-hds-line mt-1 whitespace-pre-line">{{ $order['items'] }}</p>
                    </div>

                    <div>
                        <span class="block text-xs uppercase tracking-wider text-hds-muted font-bold">Delivery Address</span>
                        <span class="font-semibold text-hds-ink">{{ $order['address'] }}</span>
                    </div>
                </div>

                <!-- Secondary Actions -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-3.5">
                    <a href="{{ route('home') }}" class="hds-btn hds-btn-white">
                        &larr; Return to Home Page
                    </a>
                    <a href="{{ route('home') }}#order" class="hds-btn hds-btn-sun">
                        ⚡ Submit Another Order
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
