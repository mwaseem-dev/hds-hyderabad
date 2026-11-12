<x-public-layout>
    <x-slot:title>Services — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section (Facebook Sky-Blue Cover Style) -->
    <section class="relative bg-gradient-to-br from-brand-sky via-brand-sky-deep to-sky-700 text-white py-16 lg:py-20 border-b-4 border-brand-yellow overflow-hidden">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 w-72 h-72 rounded-full bg-brand-purple/20 blur-3xl"></div>
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#ffffff_1.2px,transparent_1.2px)] [background-size:20px_20px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center gap-1.5 text-xs uppercase font-extrabold tracking-widest bg-white/20 backdrop-blur-sm border border-white/30 text-white px-3.5 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                        Doorstep Solutions
                    </span>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-4 mb-4 drop-shadow-xs">
                        Our Delivery Services
                    </h1>
                    <p class="text-sky-50 text-base sm:text-lg max-w-2xl leading-relaxed">
                        From everyday shopping runs to urgent intra-city parcels and commercial delivery logistics across Hyderabad.
                    </p>
                </div>

                <!-- Friendly Parcel & Rider SVG Card -->
                <div class="lg:col-span-4 hidden lg:block">
                    <div class="bg-white/95 backdrop-blur-sm rounded-3xl p-5 shadow-2xl border-4 border-brand-yellow/90 text-center">
                        <svg class="w-full h-36 mx-auto" viewBox="0 0 260 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="130" cy="70" r="58" fill="#EDE9FE"/>
                            <!-- Friendly Delivery Scooter -->
                            <circle cx="88" cy="106" r="14" fill="#1E293B"/>
                            <circle cx="88" cy="106" r="6" fill="#E2E8F0"/>
                            <circle cx="152" cy="106" r="14" fill="#1E293B"/>
                            <circle cx="152" cy="106" r="6" fill="#E2E8F0"/>
                            <path d="M84 104C84 88 96 80 112 80H134L145 94L158 104H84Z" fill="#0EA5E9"/>
                            <path d="M132 80L140 62H152" stroke="#0369A1" stroke-width="4.5" stroke-linecap="round"/>
                            <rect x="68" y="64" width="28" height="22" rx="4" fill="#FFC21A" stroke="#D97706" stroke-width="2"/>
                            <path d="M108 80V60C108 55 122 55 122 60V80" fill="#0284C7"/>
                            <circle cx="115" cy="45" r="10" fill="#FFC21A"/>
                            <path d="M106 44C106 38 111 34 117 34C123 34 126 39 126 44H106Z" fill="#EF4444"/>
                            <!-- Stacked Parcel Boxes -->
                            <rect x="176" y="74" width="44" height="36" rx="5" fill="#FFC21A" stroke="#D97706" stroke-width="2"/>
                            <rect x="184" y="48" width="32" height="26" rx="4" fill="#A78BFA" stroke="#7C3AED" stroke-width="2"/>
                            <rect x="28" y="120" width="204" height="5" rx="2.5" fill="#DDD6FE"/>
                        </svg>
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-brand-purple-deep mt-2">
                            Fast City-Wide Pickup &amp; Drop
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid Section -->
    <section class="py-16 bg-gradient-to-b from-brand-sky-light to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                @foreach ($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>

            <!-- How Pricing Works Notice -->
            @if (setting('pricing_explanation'))
                <div class="bg-white rounded-3xl p-8 sm:p-10 border-2 border-sky-200 shadow-lg shadow-sky-100/50 max-w-4xl mx-auto">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <div class="shrink-0 w-16 h-16 rounded-2xl bg-brand-purple-tint text-brand-purple-deep border border-brand-purple/30 flex items-center justify-center text-3xl shadow-xs">
                            💡
                        </div>
                        <div>
                            <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-brand-red-light text-brand-red px-2.5 py-0.5 rounded-full mb-2">
                                Transparent Dispatch Rates
                            </span>
                            <h3 class="font-heading font-extrabold text-xl text-slate-900 mb-2">
                                How Delivery Charges are Calculated
                            </h3>
                            <!-- TODO: Client to confirm standardized distance/zone rate chart -->
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                {{ setting('pricing_explanation', "Delivery charges depend on the pickup location and drop-off distance within Hyderabad. Our dispatch desk confirms the exact fair delivery charge with you before our rider begins the trip. You pay the store's exact receipt amount plus the agreed delivery charge upon arrival.") }}
                            </p>
                            <a href="{{ route('home') }}#order" class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover transition shadow-xs">
                                ⚡ Place your delivery request now →
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
