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
        $heroBadge = setting('hero_badge', "🏍️ Hyderabad's On-Demand City Delivery Service");
        $heroHeadline = setting('hero_headline', 'Anything from any shop, delivered to your door.');
        $heroSubheadline = setting('hero_subheadline', 'Need groceries, bakery treats, medicine, or have an urgent parcel to send across town? Our riders purchase, pick up, and deliver anywhere in Hyderabad within minutes.');
        $paymentNote = setting('hero_payment_note', 'Cash on Delivery');
        $whatsappClean = $siteWhatsApp ? preg_replace('/\D+/', '', $siteWhatsApp) : '';
    @endphp

    <!-- SECTION 1: FULL-WIDTH PROMOTIONAL BANNER SLIDER (FACEBOOK BRAND IDENTITY) -->
    <section
        x-data="{
            current: 0,
            total: 4,
            paused: false,
            userPaused: false,
            prefersReducedMotion: false,
            timer: null,
            touchStartX: 0,
            slideLabels: ['Mobiles', 'Accessories', 'Grocery', 'Bakery'],
            init() {
                this.prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (!this.prefersReducedMotion) {
                    this.startAutoplay();
                }
            },
            startAutoplay() {
                this.stopAutoplay();
                if (this.prefersReducedMotion || this.userPaused) {
                    return;
                }
                this.timer = setInterval(() => {
                    if (!this.paused && !this.userPaused) {
                        this.next();
                    }
                }, 6000);
            },
            stopAutoplay() {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },
            pause() {
                this.paused = true;
            },
            resume() {
                this.paused = false;
            },
            togglePlayPause() {
                this.userPaused = !this.userPaused;
                if (this.userPaused) {
                    this.stopAutoplay();
                } else {
                    this.startAutoplay();
                }
            },
            next() {
                this.current = (this.current + 1) % this.total;
            },
            prev() {
                this.current = (this.current - 1 + this.total) % this.total;
            },
            goTo(index) {
                this.current = index;
                this.startAutoplay();
            },
            handleKeydown(e) {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    this.prev();
                    this.startAutoplay();
                } else if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    this.next();
                    this.startAutoplay();
                }
            },
            handleTouchStart(e) {
                this.touchStartX = e.changedTouches[0].screenX;
            },
            handleTouchEnd(e) {
                const diff = e.changedTouches[0].screenX - this.touchStartX;
                if (Math.abs(diff) > 40) {
                    if (diff < 0) {
                        this.next();
                    } else {
                        this.prev();
                    }
                    this.startAutoplay();
                }
            }
        }"
        @mouseenter="pause()"
        @mouseleave="resume()"
        @focusin="pause()"
        @focusout="resume()"
        @keydown="handleKeydown($event)"
        tabindex="0"
        role="region"
        aria-roledescription="carousel"
        aria-label="HDS Hyderabad Delivery Promotional Banners"
        class="relative bg-gradient-to-br from-sky-500 via-sky-600 to-sky-700 text-white overflow-hidden border-b-4 border-brand-yellow select-none focus:outline-none focus:ring-4 focus:ring-brand-yellow/60"
    >
        <!-- Friendly Sky-Blue Cover Decorative Atmosphere & City Horizon -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-24 -left-16 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
            <div class="absolute top-12 right-12 w-96 h-96 rounded-full bg-sky-300/20 blur-3xl"></div>
            <div class="absolute -bottom-12 left-1/3 w-72 h-72 rounded-full bg-purple-400/15 blur-3xl"></div>
            <!-- Dotted Pattern Overlay -->
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#ffffff_1.2px,transparent_1.2px)] [background-size:20px_20px]"></div>
            <!-- Subtle Road & House Horizon at Bottom -->
            <svg class="absolute bottom-0 left-0 right-0 w-full h-16 text-sky-800/25" preserveAspectRatio="none" viewBox="0 0 1440 80" fill="currentColor">
                <path d="M0,80 L0,48 L55,48 L55,28 L85,12 L115,28 L115,48 L190,48 L190,34 L240,34 L240,48 L360,48 L360,22 L395,8 L430,22 L430,48 L600,48 L600,36 L650,36 L650,48 L880,48 L880,26 L920,10 L960,26 L960,48 L1120,48 L1120,30 L1180,30 L1180,48 L1310,48 L1310,20 L1350,6 L1390,20 L1390,48 L1440,48 L1440,80 Z"/>
            </svg>
        </div>

        <!-- Slides Track -->
        <div class="relative overflow-hidden">
            <div
                class="flex transition-transform duration-700 ease-out"
                :style="'transform: translateX(-' + (current * 100) + '%)'"
            >
                <!-- SLIDE 1: MOBILES (Flagship Dynamic Hero + Mobiles Delivery Banner) -->
                <div role="group" aria-roledescription="slide" aria-label="1 of 4: Mobiles" class="w-full shrink-0 py-12 sm:py-16 lg:py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            <!-- Left Content -->
                            <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                                    @if ($heroBadge)
                                        <span class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-sm border border-white/30 px-3.5 py-1.5 rounded-full text-xs font-bold text-white shadow-xs">
                                            {{ $heroBadge }}
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1 bg-red-500 text-white px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider shadow-sm">
                                        📱 Mobiles Delivery
                                    </span>
                                </div>

                                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-[3.25rem] text-white tracking-tight leading-[1.12] drop-shadow-xs">
                                    {{ $heroHeadline }}
                                </h1>

                                <p class="text-sm sm:text-base font-bold text-brand-yellow uppercase tracking-wide">
                                    Buy Top Smartphones &amp; Mobiles in Hyderabad — Delivered to You.
                                </p>

                                @if ($heroSubheadline)
                                    <p class="text-base sm:text-lg text-sky-50 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                                        {{ $heroSubheadline }}
                                    </p>
                                @endif

                                <!-- Yellow CTA & WhatsApp -->
                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3.5 pt-2">
                                    <a href="#order" class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-heading font-extrabold text-base bg-brand-yellow text-slate-900 shadow-lg shadow-sky-900/20 hover:bg-yellow-300 hover:-translate-y-0.5 transition-all active:scale-95">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        Order Now
                                    </a>

                                    @if ($whatsappClean)
                                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-6 py-4 rounded-xl font-heading font-bold text-base bg-white text-sky-700 border-2 border-white hover:bg-sky-50 hover:-translate-y-0.5 transition-all shadow-md">
                                            <span class="mr-2">💬</span>
                                            WhatsApp Order Desk
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Right Banner Illustration Card (Mobiles + Friendly Rider) -->
                            <div class="lg:col-span-5">
                                <div class="relative bg-white/95 backdrop-blur-md rounded-3xl p-6 sm:p-8 text-slate-900 shadow-2xl border-4 border-brand-yellow/90 overflow-hidden">
                                    <div class="absolute top-3 right-3 bg-red-500 text-white text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full shadow-xs">
                                        Same-Day City Run
                                    </div>
                                    <div class="flex items-center justify-center py-4">
                                        <!-- Friendly Smartphone & Delivery Rider SVG Illustration -->
                                        <svg class="w-full max-w-[290px] h-48" viewBox="0 0 320 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <!-- Sky cloud circle backdrop -->
                                            <circle cx="160" cy="100" r="82" fill="#E0F2FE"/>
                                            <circle cx="235" cy="58" r="24" fill="#FEF08A" opacity="0.8"/>
                                            <!-- Road line -->
                                            <rect x="28" y="164" width="264" height="6" rx="3" fill="#BAE6FD"/>
                                            <!-- Smartphone mockup -->
                                            <rect x="190" y="34" width="76" height="124" rx="14" fill="#0284C7" stroke="#0369A1" stroke-width="3"/>
                                            <rect x="197" y="45" width="62" height="98" rx="8" fill="#FFFFFF"/>
                                            <rect x="218" y="38" width="20" height="3" rx="1.5" fill="#7DD3FC"/>
                                            <circle cx="228" cy="82" r="14" fill="#FEF08A"/>
                                            <path d="M228 73C224 73 221 76 221 80C221 85.5 228 92 228 92C228 92 235 85.5 235 80C235 76 232 73 228 73Z" fill="#EF4444"/>
                                            <rect x="208" y="106" width="40" height="6" rx="3" fill="#0EA5E9"/>
                                            <rect x="212" y="118" width="32" height="12" rx="6" fill="#FFC21A"/>
                                            <!-- Friendly Delivery Scooter & Rider -->
                                            <circle cx="88" cy="150" r="16" fill="#1E293B"/>
                                            <circle cx="88" cy="150" r="7" fill="#E2E8F0"/>
                                            <circle cx="156" cy="150" r="16" fill="#1E293B"/>
                                            <circle cx="156" cy="150" r="7" fill="#E2E8F0"/>
                                            <path d="M84 148C84 128 98 118 116 118H136L148 134L162 146H84Z" fill="#0EA5E9"/>
                                            <path d="M134 118L142 96H156" stroke="#0369A1" stroke-width="5" stroke-linecap="round"/>
                                            <!-- Yellow Delivery Parcel Box on Back -->
                                            <rect x="66" y="102" width="32" height="26" rx="5" fill="#FFC21A" stroke="#D97706" stroke-width="2"/>
                                            <path d="M74 115H90" stroke="#92400E" stroke-width="2.5" stroke-linecap="round"/>
                                            <!-- Rider with Helmet -->
                                            <path d="M110 118V94C110 88 126 88 126 94V118" fill="#0284C7"/>
                                            <circle cx="118" cy="76" r="12" fill="#FFC21A"/>
                                            <path d="M108 75C108 68 114 63 121 63C128 63 131 69 131 75H108Z" fill="#EF4444"/>
                                            <!-- Motion speed lines -->
                                            <rect x="34" y="112" width="22" height="4" rx="2" fill="#38BDF8"/>
                                            <rect x="24" y="124" width="28" height="4" rx="2" fill="#FFC21A"/>
                                        </svg>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 border-t border-sky-100 text-xs">
                                        <span class="font-bold text-sky-700">📱 Saddar &amp; Auto Bhan Markets</span>
                                        <span class="bg-sky-100 text-sky-800 font-extrabold px-2.5 py-1 rounded-full">Fast Dispatch</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 2: MOBILE ACCESSORIES (Purple Campaign + Sky Blue Theme) -->
                <div role="group" aria-roledescription="slide" aria-label="2 of 4: Accessories" class="w-full shrink-0 py-12 sm:py-16 lg:py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            <!-- Left Content -->
                            <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                                    <span class="inline-flex items-center gap-1.5 bg-purple-600 text-white px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider shadow-sm">
                                        🎧 Accessories Express
                                    </span>
                                    <span class="inline-flex items-center gap-1 bg-brand-yellow text-slate-900 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                        ⚡ Quick Pickup
                                    </span>
                                </div>

                                <h2 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-[3.25rem] text-white tracking-tight leading-[1.12] drop-shadow-xs">
                                    Buy Mobile Accessories, Delivered to You.
                                </h2>

                                <p class="text-base sm:text-lg text-sky-50 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                                    Need fast chargers, USB-C cables, earbuds, protective cases, or power banks from your preferred mobile shop? Send us a quick slip and our rider brings it straight to your door.
                                </p>

                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3.5 pt-2">
                                    <a href="#order" class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-heading font-extrabold text-base bg-brand-yellow text-slate-900 shadow-lg shadow-sky-900/20 hover:bg-yellow-300 hover:-translate-y-0.5 transition-all active:scale-95">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        Order Now
                                    </a>
                                    <a href="{{ route('shop.index') }}" class="inline-flex items-center justify-center px-6 py-4 rounded-xl font-heading font-bold text-base bg-white/15 backdrop-blur-sm text-white border-2 border-white/40 hover:bg-white hover:text-sky-700 transition-all">
                                        Browse Shop Catalog →
                                    </a>
                                </div>
                            </div>

                            <!-- Right Banner Illustration Card (Accessories + Purple Campaign) -->
                            <div class="lg:col-span-5">
                                <div class="relative bg-white/95 backdrop-blur-md rounded-3xl p-6 sm:p-8 text-slate-900 shadow-2xl border-4 border-purple-300 overflow-hidden">
                                    <div class="absolute top-3 right-3 bg-purple-600 text-white text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full shadow-xs">
                                        Tech Essentials
                                    </div>
                                    <div class="flex items-center justify-center py-4">
                                        <!-- Friendly Accessories & Express Box SVG Illustration -->
                                        <svg class="w-full max-w-[290px] h-48" viewBox="0 0 320 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="160" cy="100" r="82" fill="#EDE9FE"/>
                                            <circle cx="88" cy="60" r="22" fill="#BAE6FD" opacity="0.9"/>
                                            <!-- Headphones vector -->
                                            <path d="M108 110C108 78 130 56 160 56C190 56 212 78 212 110" stroke="#7C3AED" stroke-width="10" stroke-linecap="round"/>
                                            <rect x="96" y="102" width="22" height="38" rx="10" fill="#0EA5E9"/>
                                            <rect x="202" y="102" width="22" height="38" rx="10" fill="#0EA5E9"/>
                                            <!-- Smartwatch / Powerbank Card -->
                                            <rect x="132" y="92" width="56" height="68" rx="12" fill="#FFFFFF" stroke="#DDD6FE" stroke-width="3"/>
                                            <rect x="145" y="106" width="30" height="24" rx="5" fill="#FFC21A"/>
                                            <path d="M162 111L156 119H161L159 125L165 117H160L162 111Z" fill="#EF4444"/>
                                            <rect x="142" y="138" width="36" height="5" rx="2.5" fill="#8B5CF6"/>
                                            <rect x="147" y="147" width="26" height="4" rx="2" fill="#CBD5E1"/>
                                            <!-- Floating sparkles -->
                                            <circle cx="242" cy="72" r="6" fill="#FFC21A"/>
                                            <circle cx="76" cy="134" r="5" fill="#EF4444"/>
                                            <rect x="40" y="164" width="240" height="6" rx="3" fill="#DDD6FE"/>
                                        </svg>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 border-t border-purple-100 text-xs">
                                        <span class="font-bold text-purple-700">🎧 Chargers, Cables &amp; Audio</span>
                                        <span class="bg-purple-100 text-purple-800 font-extrabold px-2.5 py-1 rounded-full">Any Store</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 3: GROCERY & MART ESSENTIALS -->
                <div role="group" aria-roledescription="slide" aria-label="3 of 4: Grocery" class="w-full shrink-0 py-12 sm:py-16 lg:py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            <!-- Left Content -->
                            <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                                    <span class="inline-flex items-center gap-1.5 bg-white text-sky-700 px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider shadow-sm">
                                        🛒 Grocery &amp; Supermarkets
                                    </span>
                                    <span class="inline-flex items-center gap-1 bg-red-500 text-white px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                        HOME ESSENTIALS
                                    </span>
                                </div>

                                <h2 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-[3.25rem] text-white tracking-tight leading-[1.12] drop-shadow-xs">
                                    Buy Daily Groceries &amp; Mart Items, Delivered to You.
                                </h2>

                                <p class="text-base sm:text-lg text-sky-50 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                                    Skip the supermarket queues and Hyderabad heat. Send us your shopping list for milk, flour, pantry staples, beverages, or pharmacy items from your chosen store.
                                </p>

                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3.5 pt-2">
                                    <a href="#order" class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-heading font-extrabold text-base bg-brand-yellow text-slate-900 shadow-lg shadow-sky-900/20 hover:bg-yellow-300 hover:-translate-y-0.5 transition-all active:scale-95">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        Order Now
                                    </a>
                                    @if ($whatsappClean)
                                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-6 py-4 rounded-xl font-heading font-bold text-base bg-white/15 backdrop-blur-sm text-white border-2 border-white/40 hover:bg-white hover:text-sky-700 transition-all">
                                            💬 Send Grocery List on WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Right Banner Illustration Card (Delivery Van + House + Grocery Basket) -->
                            <div class="lg:col-span-5">
                                <div class="relative bg-white/95 backdrop-blur-md rounded-3xl p-6 sm:p-8 text-slate-900 shadow-2xl border-4 border-brand-yellow/90 overflow-hidden">
                                    <div class="absolute top-3 right-3 bg-emerald-600 text-white text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full shadow-xs">
                                        Mart &amp; Store Runs
                                    </div>
                                    <div class="flex items-center justify-center py-4">
                                        <!-- Friendly Delivery Van & Cozy House SVG Illustration -->
                                        <svg class="w-full max-w-[290px] h-48" viewBox="0 0 320 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="160" cy="100" r="82" fill="#E0F2FE"/>
                                            <!-- Cozy House on Right -->
                                            <rect x="200" y="92" width="70" height="68" rx="4" fill="#FFFFFF" stroke="#0EA5E9" stroke-width="3"/>
                                            <path d="M190 96L235 58L280 96H190Z" fill="#EF4444"/>
                                            <rect x="224" y="124" width="22" height="36" rx="3" fill="#FFC21A"/>
                                            <rect x="210" y="104" width="14" height="12" rx="2" fill="#BAE6FD"/>
                                            <rect x="246" y="104" width="14" height="12" rx="2" fill="#BAE6FD"/>
                                            <!-- Friendly Sky-Blue Delivery Truck on Left -->
                                            <rect x="44" y="96" width="102" height="52" rx="8" fill="#0284C7"/>
                                            <path d="M146 110H174C181 110 186 115 186 122V148H146V110Z" fill="#38BDF8"/>
                                            <path d="M152 116H172L178 128H152V116Z" fill="#FFFFFF"/>
                                            <!-- Yellow brand stripe on truck -->
                                            <rect x="54" y="114" width="80" height="14" rx="4" fill="#FFC21A"/>
                                            <!-- Wheels -->
                                            <circle cx="76" cy="152" r="14" fill="#1E293B"/>
                                            <circle cx="76" cy="152" r="6" fill="#E2E8F0"/>
                                            <circle cx="164" cy="152" r="14" fill="#1E293B"/>
                                            <circle cx="164" cy="152" r="6" fill="#E2E8F0"/>
                                            <!-- Ground road -->
                                            <rect x="28" y="164" width="264" height="6" rx="3" fill="#BAE6FD"/>
                                        </svg>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 border-t border-sky-100 text-xs">
                                        <span class="font-bold text-sky-700">🏠 Direct to Your Doorstep</span>
                                        <span class="bg-emerald-100 text-emerald-800 font-extrabold px-2.5 py-1 rounded-full">Mart &amp; Kiryana</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 4: BAKERY & SWEETS -->
                <div role="group" aria-roledescription="slide" aria-label="4 of 4: Bakery" class="w-full shrink-0 py-12 sm:py-16 lg:py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            <!-- Left Content -->
                            <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                                    <span class="inline-flex items-center gap-1.5 bg-red-500 text-white px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider shadow-sm">
                                        🎂 Bakery &amp; Cakes
                                    </span>
                                    <span class="inline-flex items-center gap-1 bg-purple-600 text-white px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                        GIFT &amp; CELEBRATION
                                    </span>
                                </div>

                                <h2 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-[3.25rem] text-white tracking-tight leading-[1.12] drop-shadow-xs">
                                    Buy Fresh Bakery Treats &amp; Cakes, Delivered to You.
                                </h2>

                                <p class="text-base sm:text-lg text-sky-50 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                                    Craving coffee cake, warm patties, pastries, or traditional mithai from your favorite bakery in Hyderabad? We handle fragile bakery boxes with extra care.
                                </p>

                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3.5 pt-2">
                                    <a href="#order" class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-heading font-extrabold text-base bg-brand-yellow text-slate-900 shadow-lg shadow-sky-900/20 hover:bg-yellow-300 hover:-translate-y-0.5 transition-all active:scale-95">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        Order Now
                                    </a>
                                    @if ($whatsappClean)
                                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-6 py-4 rounded-xl font-heading font-bold text-base bg-white text-sky-700 border-2 border-white hover:bg-sky-50 transition-all shadow-md">
                                            💬 Order Custom Cake Run
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Right Banner Illustration Card (Celebration Cake & Careful Box) -->
                            <div class="lg:col-span-5">
                                <div class="relative bg-white/95 backdrop-blur-md rounded-3xl p-6 sm:p-8 text-slate-900 shadow-2xl border-4 border-brand-yellow/90 overflow-hidden">
                                    <div class="absolute top-3 right-3 bg-red-500 text-white text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full shadow-xs">
                                        Handle With Care
                                    </div>
                                    <div class="flex items-center justify-center py-4">
                                        <!-- Friendly Celebration Cake & Ribbon Parcel Illustration -->
                                        <svg class="w-full max-w-[290px] h-48" viewBox="0 0 320 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="160" cy="100" r="82" fill="#FEF9C3"/>
                                            <circle cx="234" cy="64" r="22" fill="#EDE9FE"/>
                                            <!-- Cake Stand -->
                                            <rect x="82" y="150" width="156" height="10" rx="5" fill="#0EA5E9"/>
                                            <rect x="148" y="160" width="24" height="8" fill="#0284C7"/>
                                            <!-- Bottom Cake Tier -->
                                            <rect x="96" y="108" width="128" height="42" rx="8" fill="#FFC21A" stroke="#D97706" stroke-width="2"/>
                                            <path d="M96 122C108 130 120 116 132 124C144 132 156 116 168 124C180 132 192 116 204 124C212 129 218 124 224 122V108H96V122Z" fill="#FFFFFF"/>
                                            <!-- Top Cake Tier -->
                                            <rect x="120" y="72" width="80" height="36" rx="8" fill="#8B5CF6"/>
                                            <path d="M120 84C130 90 140 80 150 86C160 92 170 80 180 86C188 90 194 86 200 84V72H120V84Z" fill="#FFFBEB"/>
                                            <!-- Candle & Flame -->
                                            <rect x="156" y="48" width="8" height="24" rx="3" fill="#0EA5E9"/>
                                            <path d="M160 32C160 32 167 40 167 44C167 48 164 51 160 51C156 51 153 48 153 44C153 40 160 32 160 32Z" fill="#EF4444"/>
                                            <!-- Confetti dots -->
                                            <circle cx="80" cy="78" r="5" fill="#EF4444"/>
                                            <circle cx="242" cy="118" r="6" fill="#0EA5E9"/>
                                            <circle cx="220" cy="54" r="4" fill="#8B5CF6"/>
                                        </svg>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 border-t border-amber-100 text-xs">
                                        <span class="font-bold text-slate-800">🎂 Saddar &amp; City Bakeries</span>
                                        <span class="bg-red-100 text-red-700 font-extrabold px-2.5 py-1 rounded-full">Careful Delivery</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Previous / Next Slider Arrows -->
            <button
                type="button"
                @click="prev(); startAutoplay();"
                aria-label="Previous slide"
                class="hidden sm:flex items-center justify-center w-11 h-11 rounded-full bg-white/90 hover:bg-brand-yellow text-sky-700 hover:text-slate-900 shadow-lg transition-all absolute left-3 lg:left-5 top-1/2 -translate-y-1/2 z-20 focus:outline-none focus:ring-4 focus:ring-brand-yellow/50"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <button
                type="button"
                @click="next(); startAutoplay();"
                aria-label="Next slide"
                class="hidden sm:flex items-center justify-center w-11 h-11 rounded-full bg-white/90 hover:bg-brand-yellow text-sky-700 hover:text-slate-900 shadow-lg transition-all absolute right-3 lg:right-5 top-1/2 -translate-y-1/2 z-20 focus:outline-none focus:ring-4 focus:ring-brand-yellow/50"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Bottom Slider Controls (Dots + Mobile Arrows + Highlights Strip) -->
        <div class="relative z-20 bg-sky-700/60 backdrop-blur-sm border-t border-white/15">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <!-- Pagination Dots & Category Labels -->
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="prev(); startAutoplay();"
                            aria-label="Previous slide"
                            class="sm:hidden flex items-center justify-center w-8 h-8 rounded-full bg-white/20 text-white hover:bg-brand-yellow hover:text-slate-900 transition"
                        >
                            ‹
                        </button>

                        <div class="flex items-center gap-2" role="tablist" aria-label="Slide selector">
                            <template x-for="(label, idx) in slideLabels" :key="idx">
                                <button
                                    type="button"
                                    @click="goTo(idx)"
                                    :aria-label="'Go to slide ' + (idx + 1) + ': ' + label"
                                    :aria-selected="current === idx"
                                    class="group flex items-center gap-1.5 rounded-full transition-all duration-300 px-2.5 py-1 text-[11px] font-bold"
                                    :class="current === idx ? 'bg-brand-yellow text-slate-900 shadow-sm px-3.5' : 'bg-white/20 text-white hover:bg-white/30'"
                                >
                                    <span
                                        class="w-2 h-2 rounded-full transition-all"
                                        :class="current === idx ? 'bg-slate-900' : 'bg-white/70'"
                                    ></span>
                                    <span class="hidden sm:inline" x-text="label"></span>
                                </button>
                            </template>
                        </div>

                        <button
                            type="button"
                            @click="next(); startAutoplay();"
                            aria-label="Next slide"
                            class="sm:hidden flex items-center justify-center w-8 h-8 rounded-full bg-white/20 text-white hover:bg-brand-yellow hover:text-slate-900 transition"
                        >
                            ›
                        </button>

                        <!-- Pause / Play Rotation Button (WCAG 2.2.2 Pause, Stop, Hide) -->
                        <button
                            type="button"
                            @click="togglePlayPause()"
                            :aria-label="userPaused ? 'Play slide rotation' : 'Pause slide rotation'"
                            :aria-pressed="userPaused"
                            class="flex items-center justify-center w-8 h-8 rounded-full bg-white/20 text-white hover:bg-brand-yellow hover:text-slate-900 transition focus:outline-none focus:ring-2 focus:ring-brand-yellow"
                        >
                            <svg x-show="!userPaused" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                            </svg>
                            <svg x-show="userPaused" class="w-3.5 h-3.5 ml-0.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Quick Highlights Strip (Hours, Payment, Real Completed Deliveries) -->
                    <div class="flex flex-wrap items-center justify-center md:justify-end gap-4 sm:gap-6 text-xs text-white">
                        @if ($hoursDaily)
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                                <span><strong class="text-brand-yellow">{{ $hoursDaily }}</strong> <span class="text-sky-100">Daily</span></span>
                            </div>
                        @endif

                        @if ($paymentNote)
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                                <span><strong class="text-brand-yellow">{{ $paymentNote }}</strong> <span class="text-sky-100">at Doorstep</span></span>
                            </div>
                        @endif

                        @if (setting('show_completed_orders_stat') === '1' && $completedDeliveriesCount > 0)
                            <div class="flex items-center gap-2 bg-white/15 px-3 py-1 rounded-full border border-white/20">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                <span class="font-bold text-brand-yellow">{{ $completedDeliveriesCount }} deliveries completed</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: ORDER FORM STYLED AS A FRIENDLY DELIVERY SLIP -->
    <section id="order" class="py-16 lg:py-24 bg-gradient-to-b from-brand-sky-light to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-flex items-center gap-1.5 text-xs uppercase font-extrabold tracking-widest text-brand-sky-deep bg-brand-sky-tint border border-sky-200 px-3.5 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                    Instant Dispatch Slip
                </span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mt-3 mb-3">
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
    <section id="services" class="py-16 lg:py-24 bg-white border-y border-sky-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-xs uppercase font-extrabold tracking-widest text-brand-purple-deep bg-brand-purple-light border border-brand-purple/30 px-3.5 py-1 rounded-full">
                        What We Deliver
                    </span>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mt-3">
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

    <!-- SECTION 4: HOW IT WORKS (3 STEPS WITH FRIENDLY DELIVERY VISUALS) -->
    <section class="py-16 lg:py-24 bg-brand-sky-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs uppercase font-extrabold tracking-widest text-brand-sky-deep bg-brand-sky-tint border border-sky-200 px-3.5 py-1 rounded-full">
                    Simple 3-Step Process
                </span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mt-3 mb-3">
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
    <section class="py-16 lg:py-24 bg-white border-t border-sky-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs uppercase font-extrabold tracking-widest text-brand-red bg-brand-red-light border border-brand-red/30 px-3.5 py-1 rounded-full">
                    Customer Trust
                </span>
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mt-3 mb-3">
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
    <section id="contact-hours" class="py-16 lg:py-24 bg-gradient-to-b from-brand-sky-light to-white border-t border-sky-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Left: Hours & Coverage Info -->
                <div class="space-y-6">
                    <div>
                        <span class="text-xs uppercase font-extrabold tracking-widest text-brand-sky-deep bg-brand-sky-tint border border-sky-200 px-3.5 py-1 rounded-full">
                            Operating Schedule
                        </span>
                        <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 mt-3 mb-3">
                            Hours & Contact Details
                        </h2>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            We operate daily throughout Hyderabad. Have questions or need a custom delivery quote? Reach out to our team.
                        </p>
                    </div>

                    <!-- Hours Card -->
                    <div class="bg-white rounded-2xl p-6 border-2 border-sky-100 shadow-xs space-y-4">
                        <h3 class="font-heading font-extrabold text-lg text-slate-900 flex items-center gap-2">
                            <span>🕒</span> Business Hours
                        </h3>
                        <div class="space-y-3 text-sm">
                            @if ($hoursDaily)
                                <div class="flex justify-between items-center py-2 border-b border-sky-50">
                                    <span class="font-semibold text-gray-700">Saturday — Thursday</span>
                                    <span class="font-extrabold text-brand-sky-deep">{{ $hoursDaily }}</span>
                                </div>
                            @endif
                            @if ($hoursFriday || $hoursFridayNote)
                                <div class="flex justify-between items-start py-2 border-b border-sky-50">
                                    <div>
                                        <span class="font-semibold text-gray-700 block">Friday Hours</span>
                                        @if ($hoursFridayNote)
                                            <span class="text-xs text-amber-700 italic block mt-0.5">{{ $hoursFridayNote }}</span>
                                        @endif
                                    </div>
                                    @if ($hoursFriday)
                                        <span class="font-extrabold text-brand-sky-deep text-right">{{ $hoursFriday }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Direct Contact Card -->
                    <div class="bg-white rounded-2xl p-6 border-2 border-sky-100 shadow-xs space-y-4">
                        <h3 class="font-heading font-extrabold text-lg text-slate-900 flex items-center gap-2">
                            <span>📞</span> Quick Assistance
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            @if ($sitePhone)
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $sitePhone) }}" class="p-3.5 rounded-xl bg-brand-sky-light hover:bg-brand-yellow-light border border-sky-200 transition block">
                                    <span class="block text-xs text-brand-sky-deep font-extrabold uppercase">Phone</span>
                                    <span class="font-bold text-slate-900">{{ $sitePhone }}</span>
                                </a>
                            @endif
                            @if ($whatsappClean)
                                <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="p-3.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition block">
                                    <span class="block text-xs text-emerald-800 font-bold uppercase">WhatsApp</span>
                                    <span class="font-bold text-emerald-700">+{{ $siteWhatsApp }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right: Sky-Blue Brand Coverage Card & Friendly Delivery Pin Visual -->
                <div>
                    <!-- TODO: Embed real Google Maps iframe once client provides verified business address coordinates -->
                    <div class="bg-gradient-to-br from-sky-500 via-sky-600 to-sky-700 rounded-3xl p-8 sm:p-12 text-center text-white relative overflow-hidden shadow-xl border-4 border-brand-yellow/80 flex flex-col items-center justify-center min-h-[380px]">
                        <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/15 blur-2xl pointer-events-none"></div>
                        <div class="w-16 h-16 rounded-2xl bg-white text-red-500 flex items-center justify-center text-3xl mb-4 shadow-md">
                            📍
                        </div>
                        <h3 class="font-heading font-bold text-2xl text-white mb-2">
                            Hyderabad City Coverage
                        </h3>
                        @if ($coverageAreas)
                            <p class="text-sky-50 text-sm max-w-sm mb-6 leading-relaxed">
                                {{ $coverageAreas }}
                            </p>
                        @endif

                        <!-- Map coming soon placeholder box -->
                        <div class="bg-white/20 backdrop-blur-sm border-2 border-dashed border-brand-yellow rounded-xl px-6 py-4 text-xs font-extrabold tracking-wider uppercase text-brand-yellow">
                            Map Coming Soon — Serving All Hyderabad City
                        </div>

                        @if ($siteAddress)
                            <p class="text-[11px] text-sky-100 mt-4">
                                Address: {{ $siteAddress }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
