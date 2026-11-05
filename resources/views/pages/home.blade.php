<x-public-layout>
    <x-slot:title>{{ setting('hero_headline', 'Anything from Any Shop, Delivered to Your Door') }}</x-slot:title>

    @php
        $siteWhatsApp = setting('whatsapp', config('hds.whatsapp'));
        $sitePhone = setting('phone', config('hds.phone'));
        $hoursDaily = setting('hours_daily', config('hds.hours.daily'));
        $hoursFriday = setting('hours_friday', config('hds.hours.friday'));
        $hoursFridayNote = setting('hours_friday_note', config('hds.hours.friday_note'));
        $siteAddress = setting('address', config('hds.address'));
        $coverageAreas = setting('coverage_areas', 'Serving Hyderabad city areas including Saddar, Latifabad, Qasimabad, and surrounding neighborhoods.');
    @endphp

    <!-- SECTION 1: HERO -->
    <section class="relative bg-charcoal text-white overflow-hidden py-20 lg:py-28 border-b-4 border-brand-yellow">
        <!-- Background Decorative Elements -->
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffc21a_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="absolute -right-20 -top-20 w-96 h-96 rounded-full bg-teal-accent/20 blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <!-- Hyderabad Local Badge -->
                @if ($heroBadge = setting('hero_badge', "🏍️ Hyderabad's On-Demand City Delivery Service"))
                    <div class="inline-flex items-center gap-2 bg-charcoal-700/80 border border-charcoal-700 px-4 py-1.5 rounded-full text-xs font-semibold text-brand-yellow mb-6">
                        <span>{{ $heroBadge }}</span>
                    </div>
                @endif

                <!-- Headline -->
                <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight mb-6">
                    {{ setting('hero_headline', 'Anything from any shop, delivered to your door.') }}
                </h1>

                <!-- Subheadline -->
                @if ($heroSubheadline = setting('hero_subheadline', 'Need groceries, bakery treats, medicine, or have an urgent parcel to send across town? Our riders purchase, pick up, and deliver anywhere in Hyderabad within minutes.'))
                    <p class="text-lg sm:text-xl text-gray-300 leading-relaxed mb-8 max-w-2xl">
                        {{ $heroSubheadline }}
                    </p>
                @endif

                <!-- Hero Action Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <a href="#order" class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-heading font-extrabold text-base bg-brand-yellow text-charcoal shadow-lg hover:bg-brand-yellow-hover hover:shadow-xl transition transform active:scale-95">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Order Now
                    </a>

                    @if ($siteWhatsApp)
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteWhatsApp) }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-6 py-4 rounded-xl font-heading font-bold text-base bg-charcoal-700 text-white border border-charcoal-700 hover:bg-charcoal-700/80 hover:border-gray-500 transition">
                            <span class="mr-2 text-emerald-400">💬</span>
                            WhatsApp Order Desk
                        </a>
                    @endif
                </div>

                <!-- Quick Highlights (Rule 9: Real deliveries stat only when toggle on and count > 0) -->
                <div class="mt-12 pt-8 border-t border-charcoal-700 grid grid-cols-2 sm:grid-cols-3 gap-6 text-xs text-gray-300">
                    @if ($hoursDaily)
                        <div>
                            <span class="block font-heading font-bold text-xl text-brand-yellow">{{ $hoursDaily }}</span>
                            <span class="text-gray-400">Daily Operating Hours</span>
                        </div>
                    @endif

                    @if ($paymentNote = setting('hero_payment_note', 'Cash on Delivery'))
                        <div>
                            <span class="block font-heading font-bold text-xl text-brand-yellow">{{ $paymentNote }}</span>
                            <span class="text-gray-400">Pay Rider at Doorstep</span>
                        </div>
                    @endif

                    @if (setting('show_completed_orders_stat') === '1' && $completedDeliveriesCount > 0)
                        <div class="col-span-2 sm:col-span-1">
                            <span class="block font-heading font-bold text-xl text-brand-yellow">{{ $completedDeliveriesCount }} deliveries completed</span>
                            <span class="text-gray-400">Verified Doorstep Runs</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: ORDER FORM STYLED AS A DELIVERY SLIP -->
    <section id="order" class="py-16 lg:py-24 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs uppercase font-extrabold tracking-widest text-teal-accent bg-teal-accent/10 px-3 py-1 rounded-full">
                    Instant Dispatch Slip
                </span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-charcoal mt-3 mb-3">
                    Place Your Delivery Order
                </h2>
                <p class="text-gray-600 text-sm sm:text-base">
                    Fill in the details below. Our team receives your slip immediately and contacts you with the assigned rider details.
                </p>
            </div>

            <!-- Delivery Slip Component -->
            <x-order-slip />
        </div>
    </section>

    <!-- SECTION 3: SERVICES -->
    <section id="services" class="py-16 lg:py-24 bg-white border-y border-cream-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <span class="text-xs uppercase font-extrabold tracking-widest text-teal-accent bg-teal-accent/10 px-3 py-1 rounded-full">
                        What We Deliver
                    </span>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-charcoal mt-3">
                        Our Delivery Services
                    </h2>
                </div>
                <p class="text-gray-600 text-sm max-w-md">
                    Whatever you need moved or picked up in Hyderabad, our friendly riders have got you covered safely and promptly.
                </p>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 4: HOW IT WORKS (3 STEPS FROM SETTINGS) -->
    <section class="py-16 lg:py-24 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs uppercase font-extrabold tracking-widest text-teal-accent bg-teal-accent/10 px-3 py-1 rounded-full">
                    Simple 3-Step Process
                </span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-charcoal mt-3 mb-3">
                    How {{ setting('site_name', 'HDS Hyderabad') }} Works
                </h2>
                <p class="text-gray-600 text-sm sm:text-base">
                    No complicated apps or signups. Just order, let our rider do the legwork, and receive your items at your door.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <x-step-card
                    step="1"
                    :title="setting('step_1_title', '1. Tell Us What You Need')"
                    :description="setting('step_1_desc', 'Fill out our quick delivery slip or send a message via WhatsApp detailing the shop name and items you require.')"
                    icon="chat"
                />
                <x-step-card
                    step="2"
                    :title="setting('step_2_title', '2. Rider Purchases & Picks Up')"
                    :description="setting('step_2_desc', 'Our rider heads straight to the designated store or pickup address, inspects the items, and obtains the receipt.')"
                    icon="bike"
                />
                <x-step-card
                    step="3"
                    :title="setting('step_3_title', '3. Doorstep Handover')"
                    :description="setting('step_3_desc', 'Your delivery arrives at your door. Inspect your items, verify the original store bill, and settle the payment in cash.')"
                    icon="check"
                />
            </div>
        </div>
    </section>

    <!-- SECTION 5: TESTIMONIALS -->
    <section class="py-16 lg:py-24 bg-white border-t border-cream-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs uppercase font-extrabold tracking-widest text-teal-accent bg-teal-accent/10 px-3 py-1 rounded-full">
                    Customer Trust
                </span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-charcoal mt-3 mb-3">
                    What Hyderabad Says
                </h2>
                <p class="text-gray-600 text-sm sm:text-base">
                    Read feedback from residents, families, and local vendors who count on our daily delivery service.
                </p>
            </div>

            <!-- Testimonials Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($testimonials as $testimonial)
                    <x-testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 6: CONTACT & HOURS -->
    <section id="contact-hours" class="py-16 lg:py-24 bg-cream border-t border-cream-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Left: Hours & Coverage Info -->
                <div class="space-y-6">
                    <div>
                        <span class="text-xs uppercase font-extrabold tracking-widest text-teal-accent bg-teal-accent/10 px-3 py-1 rounded-full">
                            Operating Schedule
                        </span>
                        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-charcoal mt-3 mb-3">
                            Hours & Contact Details
                        </h2>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            We operate daily throughout Hyderabad. Have questions or need a custom delivery quote? Reach out to our team.
                        </p>
                    </div>

                    <!-- Hours Card -->
                    <div class="bg-white rounded-2xl p-6 border border-cream-border shadow-xs space-y-4">
                        <h3 class="font-heading font-bold text-lg text-charcoal flex items-center gap-2">
                            <span>🕒</span> Business Hours
                        </h3>
                        <div class="space-y-3 text-sm">
                            @if ($hoursDaily)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="font-semibold text-gray-700">Saturday — Thursday</span>
                                    <span class="font-bold text-teal-accent">{{ $hoursDaily }}</span>
                                </div>
                            @endif
                            @if ($hoursFriday || $hoursFridayNote)
                                <div class="flex justify-between items-start py-2 border-b border-gray-100">
                                    <div>
                                        <span class="font-semibold text-gray-700 block">Friday Hours</span>
                                        @if ($hoursFridayNote)
                                            <span class="text-xs text-amber-700 italic block mt-0.5">{{ $hoursFridayNote }}</span>
                                        @endif
                                    </div>
                                    @if ($hoursFriday)
                                        <span class="font-bold text-teal-accent text-right">{{ $hoursFriday }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Direct Contact Card -->
                    <div class="bg-white rounded-2xl p-6 border border-cream-border shadow-xs space-y-4">
                        <h3 class="font-heading font-bold text-lg text-charcoal flex items-center gap-2">
                            <span>📞</span> Quick Assistance
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            @if ($sitePhone)
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $sitePhone) }}" class="p-3 rounded-xl bg-cream hover:bg-brand-yellow-light border border-cream-border transition block">
                                    <span class="block text-xs text-gray-500 uppercase">Phone</span>
                                    <span class="font-bold text-charcoal">{{ $sitePhone }}</span>
                                </a>
                            @endif
                            @if ($siteWhatsApp)
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteWhatsApp) }}" target="_blank" rel="noopener" class="p-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition block">
                                    <span class="block text-xs text-emerald-800 uppercase">WhatsApp</span>
                                    <span class="font-bold text-emerald-700">+{{ $siteWhatsApp }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right: Map Placeholder Box per User Instruction -->
                <div>
                    <!-- TODO: Embed real Google Maps iframe once client provides verified business address coordinates -->
                    <div class="bg-charcoal rounded-3xl p-8 sm:p-12 text-center text-white relative overflow-hidden shadow-lg border border-charcoal-700 flex flex-col items-center justify-center min-h-[380px]">
                        <div class="w-16 h-16 rounded-2xl bg-charcoal-700 text-brand-yellow flex items-center justify-center text-3xl mb-4 shadow-inner">
                            📍
                        </div>
                        <h3 class="font-heading font-bold text-2xl text-white mb-2">
                            Hyderabad City Coverage
                        </h3>
                        @if ($coverageAreas)
                            <p class="text-gray-300 text-sm max-w-sm mb-6 leading-relaxed">
                                {{ $coverageAreas }}
                            </p>
                        @endif

                        <!-- Map coming soon placeholder box -->
                        <div class="bg-charcoal-700/80 border border-dashed border-gray-500 rounded-xl px-6 py-4 text-xs font-semibold tracking-wider uppercase text-brand-yellow">
                            Map Coming Soon — Serving All Hyderabad City
                        </div>

                        @if ($siteAddress)
                            <p class="text-[11px] text-gray-400 mt-4">
                                Address: {{ $siteAddress }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
