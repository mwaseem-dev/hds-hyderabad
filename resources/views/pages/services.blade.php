<x-public-layout>
    <x-slot:title>Services — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section -->
    <section class="relative bg-gradient-to-b from-[#7fcdf2] via-[#bfe6f9] to-hds-bg text-hds-ink py-12 sm:py-16 border-b border-hds-line overflow-hidden">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="max-w-2xl">
                <span class="inline-block bg-white text-hds-red font-extrabold text-xs px-4 py-1.5 rounded-full shadow-xs mb-3">
                    Doorstep Solutions
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-hds-ink leading-tight mb-3">
                    Our Delivery Services
                </h1>
                <p class="text-base sm:text-lg text-[#17385a] leading-relaxed">
                    From everyday shopping runs to urgent intra-city parcels and commercial delivery logistics across Hyderabad.
                </p>
            </div>
        </div>
    </section>

    <!-- Services Grid Section -->
    <section class="py-12 sm:py-16 bg-hds-bg">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>

            <!-- How Pricing Works Notice -->
            @if (setting('pricing_explanation'))
                <div class="bg-white rounded-[28px] p-8 sm:p-10 border-2 border-hds-line shadow-xs max-w-4xl mx-auto">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <div class="shrink-0 w-16 h-16 rounded-2xl bg-hds-sky2 text-hds-navy border border-hds-line flex items-center justify-center text-3xl shadow-xs">
                            💡
                        </div>
                        <div>
                            <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-2.5 py-1 rounded-full mb-2">
                                Transparent Dispatch Rates
                            </span>
                            <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-hds-ink mb-2">
                                How Delivery Charges are Calculated
                            </h2>
                            <p class="text-hds-muted text-sm sm:text-base leading-relaxed mb-4">
                                {{ setting('pricing_explanation', "Delivery charges depend on the pickup location and drop-off distance within Hyderabad. Our dispatch desk confirms the exact fair delivery charge with you before our rider begins the trip. You pay the store's exact receipt amount plus the agreed delivery charge upon arrival.") }}
                            </p>
                            <a href="{{ route('home') }}#order" class="hds-btn hds-btn-sun">
                                ⚡ Place your delivery request now &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
