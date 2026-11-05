<x-public-layout>
    <x-slot:title>Services — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section -->
    <section class="bg-charcoal text-white py-16 border-b-4 border-brand-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs uppercase font-extrabold tracking-widest text-brand-yellow">
                Doorstep Solutions
            </span>
            <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-2 mb-4">
                Our Delivery Services
            </h1>
            <p class="text-gray-300 text-base sm:text-lg max-w-2xl leading-relaxed">
                From everyday shopping runs to urgent intra-city parcels and commercial delivery logistics across Hyderabad.
            </p>
        </div>
    </section>

    <!-- Services Grid Section -->
    <section class="py-16 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                @foreach ($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>

            <!-- How Pricing Works Notice -->
            @if (setting('pricing_explanation'))
                <div class="bg-white rounded-3xl p-8 sm:p-10 border border-cream-border shadow-xs max-w-4xl mx-auto">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <div class="shrink-0 w-16 h-16 rounded-2xl bg-teal-accent-light text-teal-accent flex items-center justify-center text-3xl">
                            💡
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-xl text-charcoal mb-2">
                                How Delivery Charges are Calculated
                            </h3>
                            <!-- TODO: Client to confirm standardized distance/zone rate chart -->
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                {{ setting('pricing_explanation', "Delivery charges depend on the pickup location and drop-off distance within Hyderabad. Our dispatch desk confirms the exact fair delivery charge with you before our rider begins the trip. You pay the store's exact receipt amount plus the agreed delivery charge upon arrival.") }}
                            </p>
                            <a href="{{ route('home') }}#order" class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-teal-accent hover:text-brand-yellow-hover transition">
                                Place your delivery request now →
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>

