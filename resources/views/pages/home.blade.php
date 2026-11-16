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
        $waOrderUrl = $whatsappClean
            ? 'https://wa.me/' . $whatsappClean . '?text=' . rawurlencode('Hello HDS Hyderabad, I would like to place a delivery order.')
            : '#order';

        $categories = \App\Models\Category::active()->get();
    @endphp

    <!-- SECTION 1: HERO SLIDER WITH DRIFTING CLOUDS & SCOOTER ANIMATION -->
    <section
        x-data="{
            current: 0,
            total: 3,
            paused: false,
            userPaused: false,
            prefersReducedMotion: false,
            timer: null,
            touchStartX: 0,
            slideLabels: ['Any Shop', 'Surprise Gifts', 'Mobiles & Gadgets'],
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
        @touchstart="handleTouchStart($event)"
        @touchend="handleTouchEnd($event)"
        tabindex="0"
        role="region"
        aria-roledescription="carousel"
        aria-label="What we deliver"
        class="relative overflow-hidden bg-gradient-to-b from-[#7fcdf2] via-[#bfe6f9] to-hds-bg text-hds-ink select-none focus:outline-none focus:ring-4 focus:ring-hds-sun"
    >
        <!-- Drifting CSS Clouds (Decorative) -->
        <div class="pointer-events-none overflow-hidden absolute inset-0 z-0" aria-hidden="true">
            <span class="absolute w-[130px] h-[42px] bg-white rounded-[50px] opacity-85 top-[50px] -left-[160px] animate-hds-drift-1 before:content-[''] before:absolute before:left-[24px] before:-top-[22px] before:w-[56px] before:h-[56px] before:rounded-full before:bg-white"></span>
            <span class="absolute w-[130px] h-[42px] bg-white rounded-[50px] opacity-80 top-[140px] -left-[160px] animate-hds-drift-2 scale-75 before:content-[''] before:absolute before:left-[24px] before:-top-[22px] before:w-[56px] before:h-[56px] before:rounded-full before:bg-white"></span>
            <span class="absolute w-[130px] h-[42px] bg-white rounded-[50px] opacity-90 top-[25px] -left-[160px] animate-hds-drift-3 scale-110 before:content-[''] before:absolute before:left-[24px] before:-top-[22px] before:w-[56px] before:h-[56px] before:rounded-full before:bg-white"></span>
        </div>

        <!-- SLIDE 1: ANY SHOP (PRIMARY HERO) -->
        <div x-show="current === 0" x-cloak role="group" aria-roledescription="slide" aria-label="1 of 3" class="relative z-10">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6 pt-12 pb-28 sm:pb-36 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <span class="inline-block bg-white text-hds-red font-extrabold text-xs sm:text-sm px-4 py-1.5 rounded-full shadow-xs mb-3.5">
                        {{ $heroBadge }}
                    </span>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-hds-ink leading-tight mb-3">
                        {{ $heroHeadline }}
                    </h1>
                    <p class="text-base sm:text-lg text-[#17385a] max-w-lg mb-6 leading-relaxed">
                        {{ $heroSubheadline }}
                    </p>

                    <!-- Order Action & Delivery Slip Buttons -->
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="{{ $waOrderUrl }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa">
                            Order on WhatsApp
                        </a>
                        <a href="#order" class="hds-btn hds-btn-sun">
                            Order Now
                        </a>
                        <a href="{{ route('shop.index') }}" class="hds-btn hds-btn-white">
                            Browse the shop
                        </a>
                    </div>

                    <!-- Highlight Badges -->
                    <div class="mt-6 flex flex-wrap items-center gap-2 text-xs font-bold">
                        <span class="inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-xs text-hds-navy px-3 py-1 rounded-full border border-white/60">
                            💵 {{ $paymentNote }}
                        </span>
                        @if ($hoursDaily)
                            <span class="inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-xs text-hds-navy px-3 py-1 rounded-full border border-white/60">
                                🕒 {{ $hoursDaily }}
                            </span>
                        @endif
                        @if (setting('show_completed_orders_stat', '0') === '1' && $completedDeliveriesCount > 0)
                            <span class="inline-flex items-center gap-1.5 bg-hds-navy text-hds-sun px-3 py-1 rounded-full shadow-xs">
                                ⚡ {{ $completedDeliveriesCount }} deliveries completed
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Animated Scooter & Delivery House Scene -->
                <div class="w-full max-w-[520px] mx-auto block overflow-visible py-4" aria-hidden="true">
                    <svg class="w-full h-auto overflow-visible select-none" viewBox="0 0 540 360" role="img" aria-label="A delivery rider on a scooter arriving at a house">
                        <!-- Road Strip -->
                        <rect x="0" y="312" width="540" height="30" rx="15" fill="#2b3f55"/>
                        <path d="M20 327h40M100 327h40M180 327h40M260 327h40M340 327h40M420 327h40" stroke="#fff" stroke-width="3" stroke-linecap="round"/>

                        <!-- House with gentle floating motion -->
                        <g class="animate-hds-float">
                            <polygon points="372,176 428,120 484,176" fill="#e8a900"/>
                            <rect x="380" y="176" width="96" height="136" fill="#ffd35a"/>
                            <rect x="396" y="196" width="26" height="26" fill="#6ec1ea"/>
                            <rect x="434" y="196" width="26" height="26" fill="#6ec1ea"/>
                            <rect x="415" y="250" width="30" height="62" rx="3" fill="#d7262e"/>
                        </g>

                        <!-- Delivery Scooter & Rider with Riding + Spinning Wheels -->
                        <g class="animate-hds-ride">
                            <!-- Back Wheel -->
                            <g class="animate-hds-spin">
                                <circle cx="120" cy="296" r="19" fill="#1d2b3a"/>
                                <path d="M120 280v32M104 296h32" stroke="#8fa3b5" stroke-width="3"/>
                            </g>
                            <!-- Front Wheel -->
                            <g class="animate-hds-spin">
                                <circle cx="230" cy="296" r="19" fill="#1d2b3a"/>
                                <path d="M230 280v32M214 296h32" stroke="#8fa3b5" stroke-width="3"/>
                            </g>
                            <!-- Scooter Frame -->
                            <path d="M120 296l24-44h50l36 44M194 252l-10-46h24" fill="none" stroke="#d7262e" stroke-width="12" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="150" y="226" width="62" height="30" rx="8" fill="#d7262e"/>
                            <!-- Rear Cargo Box -->
                            <rect x="96" y="216" width="46" height="40" rx="4" fill="#c98f4a"/>
                            <rect x="96" y="232" width="46" height="6" fill="#a9712f"/>
                            <!-- Rider Head & Yellow Helmet -->
                            <circle cx="190" cy="168" r="17" fill="#f2c9a0"/>
                            <path d="M172 164a18 18 0 0 1 36 0z" fill="#ffc21a"/>
                            <!-- Rider Torso / Uniform -->
                            <rect x="174" y="186" width="32" height="42" rx="12" fill="#2d7fd1"/>
                        </g>
                    </svg>
                </div>
            </div>
        </div>

        <!-- SLIDE 2: SURPRISE GIFT DELIVERY -->
        <div x-show="current === 1" x-cloak role="group" aria-roledescription="slide" aria-label="2 of 3" class="relative z-10">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6 pt-12 pb-28 sm:pb-36 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <span class="inline-block bg-white text-hds-red font-extrabold text-xs sm:text-sm px-4 py-1.5 rounded-full shadow-xs mb-3.5">
                        Surprise gift delivery
                    </span>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-hds-ink leading-tight mb-3">
                        Surprise someone <em class="not-italic text-hds-red">you love.</em>
                    </h2>
                    <p class="text-base sm:text-lg text-[#17385a] max-w-lg mb-6 leading-relaxed">
                        Flowers, chocolates, cakes, and gifts, delivered with care to the people who matter most to you in Hyderabad.
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="{{ $waOrderUrl }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa">
                            Send a surprise
                        </a>
                        <a href="#gifts" class="hds-btn hds-btn-white">
                            See how it works
                        </a>
                    </div>
                </div>

                <!-- Gift Hamper Graphic Scene -->
                <div class="w-full max-w-[480px] mx-auto block py-6 animate-hds-float" aria-hidden="true">
                    <div class="relative bg-white/90 backdrop-blur-xs rounded-3xl p-3 border-2 border-white shadow-xl overflow-hidden group">
                        <img src="{{ asset('images/banner-surprise-gifts.jpg') }}"
                             alt="Surprise gift delivery hamper in Hyderabad"
                             class="w-full h-56 sm:h-64 object-cover rounded-2xl shadow-inner">
                        <div class="p-3 text-center">
                            <h3 class="font-heading font-extrabold text-lg text-hds-ink">
                                Carefully Handled With Care
                            </h3>
                            <p class="text-xs text-hds-muted mt-0.5">
                                Cakes, bouquets, sweets from your chosen bakery, and customized gift wraps delivered right on time.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SLIDE 3: MOBILES & GADGETS -->
        <div x-show="current === 2" x-cloak role="group" aria-roledescription="slide" aria-label="3 of 3" class="relative z-10">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6 pt-12 pb-28 sm:pb-36 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <span class="inline-block bg-white text-hds-red font-extrabold text-xs sm:text-sm px-4 py-1.5 rounded-full shadow-xs mb-3.5">
                        Mobiles and accessories
                    </span>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-hds-ink leading-tight mb-3">
                        Phones and gadgets, <em class="not-italic text-hds-red">delivered.</em>
                    </h2>
                    <p class="text-base sm:text-lg text-[#17385a] max-w-lg mb-6 leading-relaxed">
                        Tell us the brand and model. We purchase it from the tech shop you choose and bring it directly to your doorstep.
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="{{ $waOrderUrl }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa">
                            Order a phone
                        </a>
                        <a href="{{ route('shop.index') }}" class="hds-btn hds-btn-white">
                            Browse tech catalog
                        </a>
                    </div>
                </div>

                <!-- Gadget Scene -->
                <div class="w-full max-w-[480px] mx-auto block py-6 animate-hds-float" aria-hidden="true">
                    <div class="relative bg-white/90 backdrop-blur-xs rounded-3xl p-3 border-2 border-white shadow-xl overflow-hidden group">
                        <img src="{{ asset('images/banner-gadgets.jpg') }}"
                             alt="Phones and gadgets delivery in Hyderabad"
                             class="w-full h-56 sm:h-64 object-cover rounded-2xl shadow-inner">
                        <div class="p-3 text-center">
                            <h3 class="font-heading font-extrabold text-lg text-hds-ink">
                                Genuine Gadgets &amp; Accessories
                            </h3>
                            <p class="text-xs text-hds-muted mt-0.5">
                                Chargers, earbuds, powerbanks, and smartphones with original shop receipts.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slider Controls: Prev/Next, Dots, and Pause/Play Toggle Button -->
        <div class="absolute left-0 right-0 bottom-6 z-20">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6 flex items-center gap-3">
                <button
                    type="button"
                    @click="prev(); startAutoplay()"
                    aria-label="Previous slide"
                    class="w-10 h-10 rounded-full border-2 border-hds-ink bg-white text-hds-ink hover:bg-hds-sun hover:border-hds-sun font-bold text-xl flex items-center justify-center transition focus:outline-none focus:ring-2 focus:ring-hds-red"
                >
                    &lsaquo;
                </button>
                <button
                    type="button"
                    @click="next(); startAutoplay()"
                    aria-label="Next slide"
                    class="w-10 h-10 rounded-full border-2 border-hds-ink bg-white text-hds-ink hover:bg-hds-sun hover:border-hds-sun font-bold text-xl flex items-center justify-center transition focus:outline-none focus:ring-2 focus:ring-hds-red"
                >
                    &rsaquo;
                </button>

                <!-- Indicator Dots -->
                <div class="flex items-center gap-2 ml-1" role="tablist" aria-label="Slider tabs">
                    <template x-for="(label, idx) in slideLabels" :key="idx">
                        <button
                            type="button"
                            @click="goTo(idx)"
                            :aria-label="'Go to slide ' + (idx + 1) + ': ' + label"
                            :aria-current="current === idx ? 'true' : 'false'"
                            class="w-3.5 h-3.5 rounded-full border-2 border-hds-ink transition-colors cursor-pointer"
                            :class="current === idx ? 'bg-hds-red border-hds-red' : 'bg-white hover:bg-slate-200'"
                        ></button>
                    </template>
                </div>

                <!-- Accessible Pause/Play Toggle Button (WCAG 2.2.2 Pause, Stop, Hide) -->
                <button
                    type="button"
                    @click="togglePlayPause()"
                    :aria-label="userPaused ? 'Play slide rotation' : 'Pause slide rotation'"
                    :aria-pressed="userPaused"
                    class="ml-auto px-4 py-2 rounded-full border-2 border-hds-ink bg-white text-hds-ink hover:bg-hds-sun hover:border-hds-sun font-bold text-xs flex items-center gap-1.5 transition focus:outline-none focus:ring-2 focus:ring-hds-red"
                >
                    <svg x-show="!userPaused" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                    </svg>
                    <svg x-show="userPaused" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <span x-text="userPaused ? 'Play' : 'Pause'">Pause</span>
                </button>
            </div>
        </div>
    </section>

    <!-- SECTION 2: OVERLAPPING QUICK-SERVICE STRIP (.strip with .q cards) -->
    <div class="relative z-20 -mt-12 sm:-mt-14 max-w-[1180px] mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Feature 1: Any shop -->
            <div class="bg-white rounded-[20px] p-5 shadow-[0_12px_30px_rgba(15,42,71,0.12)] border border-hds-line flex items-start gap-3.5 hover:-translate-y-1.5 transition-transform duration-200">
                <span class="flex-none w-12 h-12 rounded-2xl bg-hds-sky2 flex items-center justify-center">
                    <svg class="w-6 h-6 stroke-hds-red fill-none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 9l2-5h14l2 5M4 9v11h16V9M9 20v-6h6v6"/>
                    </svg>
                </span>
                <div>
                    <h3 class="font-heading font-extrabold text-base text-hds-ink">Any shop, any amount</h3>
                    <p class="text-xs text-hds-muted mt-0.5 leading-snug">Pick the store, mart or shop.</p>
                </div>
            </div>

            <!-- Feature 2: Surprise gifts -->
            <div class="bg-white rounded-[20px] p-5 shadow-[0_12px_30px_rgba(15,42,71,0.12)] border border-hds-line flex items-start gap-3.5 hover:-translate-y-1.5 transition-transform duration-200">
                <span class="flex-none w-12 h-12 rounded-2xl bg-hds-sky2 flex items-center justify-center">
                    <svg class="w-6 h-6 stroke-hds-red fill-none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 9h18v4H3zM5 13h14v8H5zM12 9v12M12 9c-3-5-6-1-3 0M12 9c3-5 6-1 3 0"/>
                    </svg>
                </span>
                <div>
                    <h3 class="font-heading font-extrabold text-base text-hds-ink">Surprise deliveries</h3>
                    <p class="text-xs text-hds-muted mt-0.5 leading-snug">Gifts for your loved ones.</p>
                </div>
            </div>

            <!-- Feature 3: Contactless -->
            <div class="bg-white rounded-[20px] p-5 shadow-[0_12px_30px_rgba(15,42,71,0.12)] border border-hds-line flex items-start gap-3.5 hover:-translate-y-1.5 transition-transform duration-200">
                <span class="flex-none w-12 h-12 rounded-2xl bg-hds-sky2 flex items-center justify-center">
                    <svg class="w-6 h-6 stroke-hds-red fill-none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z"/>
                    </svg>
                </span>
                <div>
                    <h3 class="font-heading font-extrabold text-base text-hds-ink">Contactless delivery</h3>
                    <p class="text-xs text-hds-muted mt-0.5 leading-snug">Safe handover at your door.</p>
                </div>
            </div>

            <!-- Feature 4: Order on WhatsApp -->
            <div class="bg-white rounded-[20px] p-5 shadow-[0_12px_30px_rgba(15,42,71,0.12)] border border-hds-line flex items-start gap-3.5 hover:-translate-y-1.5 transition-transform duration-200">
                <span class="flex-none w-12 h-12 rounded-2xl bg-hds-sky2 flex items-center justify-center">
                    <svg class="w-6 h-6 stroke-hds-red fill-none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 5h16v11H9l-5 4z"/>
                    </svg>
                </span>
                <div>
                    <h3 class="font-heading font-extrabold text-base text-hds-ink">Order on WhatsApp</h3>
                    <p class="text-xs text-hds-muted mt-0.5 leading-snug">Message us and we reply.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 3: EMBEDDED DELIVERY ORDER FORM CARD (.ord / #order) -->
    <section id="order" class="py-16 sm:py-20">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <x-order-slip />
        </div>
    </section>

    <!-- SECTION 4: SHOP BY CATEGORY TILES (#shop) -->
    @if ($categories->isNotEmpty())
        <section id="shop" class="py-12 sm:py-16 bg-white border-y border-hds-line">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink mb-1.5">
                            Shop by category
                        </h2>
                        <p class="text-sm text-hds-muted max-w-xl">
                            Browse active categories available for order.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-1.5 font-bold text-sm text-hds-navy hover:text-hds-red transition">
                            <span>View complete shop catalog</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Category Grid with real database categories -->
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @php
                        $pastelColors = ['bg-[#cfeefc]', 'bg-[#ffe9a8]', 'bg-[#d4f5dc]', 'bg-[#ffd9e2]'];
                    @endphp
                    @foreach ($categories as $index => $category)
                        <a href="{{ route('shop.category', $category) }}" class="{{ $pastelColors[$index % count($pastelColors)] }} rounded-[22px] p-6 text-center text-hds-ink transition-transform duration-200 hover:-translate-y-2 hover:-rotate-1 block shadow-xs group">
                            <div class="w-20 h-20 rounded-2xl bg-white mx-auto mb-3 flex items-center justify-center overflow-hidden shadow-xs group-hover:scale-105 transition-transform">
                                @if ($category->imageUrl())
                                    <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-8 h-8 text-hds-navy/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                @endif
                            </div>
                            <h3 class="font-heading font-extrabold text-lg text-hds-ink leading-tight">
                                {{ $category->name }}
                            </h3>
                            <small class="block font-sans font-bold text-xs text-hds-muted mt-1">
                                View products
                            </small>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 5: SURPRISE GIFT DELIVERY BAND (#gifts) -->
    <section id="gifts" class="py-14 sm:py-18">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-gradient-to-br from-[#ffe3ea] via-[#fff0f4] to-[#fff3d6] rounded-[32px] p-8 sm:p-12 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center border border-pink-100 shadow-sm">
                <div>
                    <span class="inline-block bg-white text-hds-red font-extrabold text-xs px-3.5 py-1.5 rounded-full shadow-xs mb-3">
                        Surprise gift delivery
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink mb-3 leading-tight">
                        A gift that arrives with a smile.
                    </h2>
                    <p class="text-sm sm:text-base text-hds-ink/80 max-w-lg mb-6 leading-relaxed">
                        Tell us who it is for, what to buy and where to deliver in Hyderabad. We collect it, wrap it where possible, and hand it over with utmost care.
                    </p>
                    <a href="{{ $waOrderUrl }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa">
                        Plan a surprise
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white/90 backdrop-blur-xs rounded-2xl p-3.5 border border-pink-200/70 shadow-sm flex flex-col items-center text-center group hover:shadow-md transition">
                        <img src="{{ asset('images/gift-bouquets.jpg') }}"
                             alt="Fresh floral bouquets in Hyderabad"
                             class="w-full h-36 sm:h-40 object-cover rounded-xl mb-3 shadow-xs">
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Fresh Bouquets</h3>
                        <p class="text-xs text-hds-muted mt-0.5">Local flower arrangements</p>
                    </div>
                    <div class="bg-white/90 backdrop-blur-xs rounded-2xl p-3.5 border border-pink-200/70 shadow-sm flex flex-col items-center text-center group hover:shadow-md transition">
                        <img src="{{ asset('images/gift-bakery-cakes.jpg') }}"
                             alt="Cakes and sweets from chosen bakeries"
                             class="w-full h-36 sm:h-40 object-cover rounded-xl mb-3 shadow-xs">
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Bakeries</h3>
                        <p class="text-xs text-hds-muted mt-0.5">Cakes &amp; sweets from your chosen bakery</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 6: SHOPS AND BRANDS WE BUY FROM (#brands) -->
    {{-- TODO: Render partner brands marquee once client supplies confirmed partner names in an approved setting/source. See CLIENT_ASSETS.md --}}

    <!-- SECTION 7: HOW TO ORDER / HOW IT WORKS (#how) -->
    <section id="how" class="py-16 sm:py-24 bg-gradient-to-b from-white via-hds-sky2/20 to-white border-t border-b border-hds-line/60">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">

            <!-- Section Header & Intro -->
            <div class="text-center max-w-3xl mx-auto mb-14">
                <div class="inline-flex items-center gap-2 bg-hds-sky2 text-hds-navy font-heading font-extrabold text-xs tracking-wider uppercase px-4 py-1.5 rounded-full mb-3">
                    <span class="w-2 h-2 rounded-full bg-hds-red"></span>
                    Official Ordering Guide
                </div>
                <h2 class="font-heading font-extrabold text-3xl sm:text-5xl text-hds-ink mb-4">
                    How HDS Hyderabad Works
                </h2>
                <p class="text-base sm:text-lg text-hds-ink/80 leading-relaxed">
                    Ordering from HDS Hyderabad is quick, simple, and designed around your convenience. Built on our promise to deliver <strong>anything, from anywhere, and in any amount</strong>, our process keeps everything clear from the moment you reach out to the moment your order arrives.
                </p>
            </div>

            <!-- The 4 Core Step Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                <!-- Step 1 -->
                <div class="relative bg-white rounded-[24px] p-6 pt-8 border-2 border-dashed border-hds-line hover:border-hds-sky shadow-[0_4px_16px_rgba(15,42,71,0.06)] hover:shadow-[0_12px_28px_rgba(15,42,71,0.1)] transition-all flex flex-col justify-between group">
                    <div class="absolute -top-5 left-6 w-11 h-11 rounded-full bg-hds-red text-white flex items-center justify-center font-heading font-extrabold text-lg shadow-sm group-hover:scale-110 transition-transform">
                        1
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink mb-2 group-hover:text-hds-red transition">
                            Choose How You Want to Order
                        </h3>
                        <p class="text-xs text-hds-muted mb-4">Pick whichever option is easiest for you:</p>
                        <ul class="space-y-2.5 text-xs text-hds-ink/85">
                            <li class="flex items-start gap-2 bg-hds-bg p-2.5 rounded-xl border border-hds-line">
                                <span class="text-hds-wa font-bold text-sm">💬</span>
                                <div>
                                    <strong class="text-hds-ink block">Call or WhatsApp</strong>
                                    Reach us directly at <a href="https://wa.me/923072613378" target="_blank" rel="noopener" class="font-bold text-hds-navy underline">0307 2613378</a> for fast personal assistance.
                                </div>
                            </li>
                            <li class="flex items-start gap-2 bg-hds-bg p-2.5 rounded-xl border border-hds-line">
                                <span class="text-hds-navy font-bold text-sm">📝</span>
                                <div>
                                    <strong class="text-hds-ink block">Website Order Form</strong>
                                    Fill out the order form right here on our website with your details.
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-4 pt-3 border-t border-hds-line/60 text-[11px] text-hds-muted font-medium">
                        Quick dispatch &amp; instant response
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative bg-white rounded-[24px] p-6 pt-8 border-2 border-dashed border-hds-line hover:border-hds-sky shadow-[0_4px_16px_rgba(15,42,71,0.06)] hover:shadow-[0_12px_28px_rgba(15,42,71,0.1)] transition-all flex flex-col justify-between group">
                    <div class="absolute -top-5 left-6 w-11 h-11 rounded-full bg-hds-navy text-white flex items-center justify-center font-heading font-extrabold text-lg shadow-sm group-hover:scale-110 transition-transform">
                        2
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink mb-2 group-hover:text-hds-navy transition">
                            Share Complete Order Details
                        </h3>
                        <p class="text-xs text-hds-muted mb-3">To help us get your order right the first time, please include:</p>
                        <ul class="space-y-1.5 text-xs text-hds-ink/85">
                            <li class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-hds-sun shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span><strong>What You Need:</strong> Exact items &amp; quantities</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-hds-sun shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span><strong>Where to Pick Up:</strong> Preferred shop/market</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-hds-sun shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span><strong>Brand Preference:</strong> Specific brand if desired</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-hds-sun shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span><strong>Where to Deliver:</strong> Drop address &amp; phone</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-hds-sun shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span><strong>Timing:</strong> Standard, urgent, or midnight</span>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-4 pt-3 border-t border-hds-line/60 text-[11px] text-hds-muted font-medium">
                        Accurate info prevents delivery delays
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative bg-white rounded-[24px] p-6 pt-8 border-2 border-dashed border-hds-line hover:border-hds-sky shadow-[0_4px_16px_rgba(15,42,71,0.06)] hover:shadow-[0_12px_28px_rgba(15,42,71,0.1)] transition-all flex flex-col justify-between group">
                    <div class="absolute -top-5 left-6 w-11 h-11 rounded-full bg-hds-wa text-white flex items-center justify-center font-heading font-extrabold text-lg shadow-sm group-hover:scale-110 transition-transform">
                        3
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink mb-2 group-hover:text-hds-wa transition">
                            Confirm Charges Upfront
                        </h3>
                        <p class="text-xs text-hds-muted mb-3">No surprises and no hidden fees before our rider departs:</p>
                        <div class="space-y-2 text-xs text-hds-ink/85">
                            <div class="bg-hds-bg p-2 rounded-xl border border-hds-line">
                                <strong class="block text-hds-ink font-bold">Local Deliveries:</strong>
                                Fair rates via Schedule of Charges in Hyderabad, Jamshoro, Kotri, Hosri, Hatri, Matiari, Multan.
                            </div>
                            <div class="bg-hds-bg p-2 rounded-xl border border-hds-line">
                                <strong class="block text-hds-ink font-bold">Outstation (All Over Sindh):</strong>
                                Transparent pricing at <span class="font-bold text-hds-red">Rs. 80 per km</span> from Hyderabad.
                            </div>
                            <div class="bg-hds-bg p-2 rounded-xl border border-hds-line">
                                <strong class="block text-hds-ink font-bold">24/7 &amp; Midnight:</strong>
                                Emergency medicines &amp; midnight surprises charges confirmed in advance.
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-hds-line/60 text-[11px] text-hds-muted font-medium">
                        Always 100% transparent pricing
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative bg-white rounded-[24px] p-6 pt-8 border-2 border-dashed border-hds-line hover:border-hds-sky shadow-[0_4px_16px_rgba(15,42,71,0.06)] hover:shadow-[0_12px_28px_rgba(15,42,71,0.1)] transition-all flex flex-col justify-between group">
                    <div class="absolute -top-5 left-6 w-11 h-11 rounded-full bg-hds-sun text-hds-navy flex items-center justify-center font-heading font-extrabold text-lg shadow-sm group-hover:scale-110 transition-transform">
                        4
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink mb-2 group-hover:text-hds-navy transition">
                            Relax While We Deliver
                        </h3>
                        <p class="text-xs sm:text-sm text-hds-ink/80 leading-relaxed mb-4">
                            Once confirmed, our team handles your pickup, packing, or errand with <strong>personal responsibility</strong> and delivers it safely to your doorstep.
                        </p>
                        <div class="p-3 rounded-xl bg-hds-sky2/40 border border-hds-sky/40 text-xs text-hds-navy space-y-1.5">
                            <div class="font-bold flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-hds-wa shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Original store receipt included
                            </div>
                            <div class="font-bold flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-hds-wa shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Doorstep cash or online settlement
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-hds-line/60 text-[11px] text-hds-muted font-medium">
                        Safe, trusted, and hassle-free
                    </div>
                </div>
            </div>

            <!-- Quick Tips for Faster Service -->
            <div class="mt-16 mb-16">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <div class="inline-flex items-center gap-2 bg-hds-sky2 text-hds-navy font-heading font-extrabold text-xs tracking-wider uppercase px-4 py-1.5 rounded-full mb-2">
                        <span>💡</span>
                        Quick Tips for Faster Service
                    </div>
                    <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-hds-ink">
                        Ordering Tips by Service Category
                    </h3>
                    <p class="text-xs sm:text-sm text-hds-muted mt-1">
                        Help us serve you faster by following these simple tips for your specific request.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <!-- Tip 1 -->
                    <div class="bg-white rounded-2xl p-5 border border-hds-line shadow-xs hover:border-hds-sky transition">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg mb-3">
                            🛒
                        </div>
                        <h4 class="font-heading font-bold text-base text-hds-ink mb-1.5">Groceries, Food, Meat &amp; Essentials</h4>
                        <p class="text-xs text-hds-muted leading-relaxed">
                            Send your complete list with brand names, your chosen store, and your delivery address.
                        </p>
                    </div>

                    <!-- Tip 2 -->
                    <div class="bg-white rounded-2xl p-5 border border-hds-line shadow-xs hover:border-hds-sky transition">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg mb-3">
                            🔄
                        </div>
                        <h4 class="font-heading font-bold text-base text-hds-ink mb-1.5">Item Exchange Service</h4>
                        <p class="text-xs text-hds-muted leading-relaxed">
                            Share the shop name, receipt or item details, and what needs to be exchanged.
                        </p>
                    </div>

                    <!-- Tip 3 -->
                    <div class="bg-white rounded-2xl p-5 border border-hds-line shadow-xs hover:border-hds-sky transition">
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-lg mb-3">
                            💊
                        </div>
                        <h4 class="font-heading font-bold text-base text-hds-ink mb-1.5">24/7 Life Saving Medicines</h4>
                        <p class="text-xs text-hds-muted leading-relaxed">
                            Share the exact medicine name or a clear photo of the prescription along with your location.
                        </p>
                    </div>

                    <!-- Tip 4 -->
                    <div class="bg-white rounded-2xl p-5 border border-hds-line shadow-xs hover:border-hds-sky transition">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg mb-3">
                            🎁
                        </div>
                        <h4 class="font-heading font-bold text-base text-hds-ink mb-1.5">Surprise Gifts &amp; Midnight Deliveries</h4>
                        <p class="text-xs text-hds-muted leading-relaxed">
                            Book a little in advance when possible, and share your gift idea, recipient details, and personal message so we can deliver your emotions with care.
                        </p>
                    </div>

                    <!-- Tip 5 -->
                    <div class="bg-white rounded-2xl p-5 border border-hds-line shadow-xs hover:border-hds-sky transition">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg mb-3">
                            ✨
                        </div>
                        <h4 class="font-heading font-bold text-base text-hds-ink mb-1.5">Hyderabad Ki Famous Soghat (Outstation)</h4>
                        <p class="text-xs text-hds-muted leading-relaxed">
                            Let us know your items (Bombay Bakery cakes, Rabri, Gajak, Ajrak, Topi, or Chooriyan) along with the destination city and receiver's phone number for public transport dispatch.
                        </p>
                    </div>

                    <!-- Tip 6 -->
                    <div class="bg-white rounded-2xl p-5 border border-hds-line shadow-xs hover:border-hds-sky transition">
                        <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-lg mb-3">
                            🛵
                        </div>
                        <h4 class="font-heading font-bold text-base text-hds-ink mb-1.5">Repairs, Laundry, Appointments &amp; Student Commute</h4>
                        <p class="text-xs text-hds-muted leading-relaxed">
                            Message us your preferred schedule, address, and requirement, and we will coordinate it smoothly.
                        </p>
                    </div>

                    <!-- Tip 7 (Spans 3 cols on large screens or centered) -->
                    <div class="bg-white rounded-2xl p-5 border border-hds-line shadow-xs hover:border-hds-sky transition md:col-span-2 lg:col-span-3">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center font-bold text-xl shrink-0">
                                💍
                            </div>
                            <div>
                                <h4 class="font-heading font-bold text-base text-hds-ink mb-1">Wedding and Event Support</h4>
                                <p class="text-xs text-hds-muted leading-relaxed">
                                    Contact us with your event dates and needs (catering, hall food, staff, room Sej decor, suits packing, mithai decoration, or Nikkah Chuharay packs and distribution) to plan everything together.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Good to Know Before You Order (Operational Guidelines & Customer Terms) -->
            <div class="mt-16 mb-14 bg-white rounded-[28px] border-2 border-hds-line p-6 sm:p-10 shadow-sm">
                <div class="max-w-3xl mb-8">
                    <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-hds-navy bg-hds-sun/30 px-3 py-1 rounded-full mb-2">
                        <span>🛡️</span>
                        Important Guidelines &amp; Policies
                    </div>
                    <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-hds-ink mb-2">
                        Good to Know Before You Order
                    </h3>
                    <p class="text-sm text-hds-muted">
                        To ensure a smooth and transparent experience for everyone, please keep these simple guidelines in mind:
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Policy 1 -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-hds-sky2 text-hds-navy flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            🏪
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Your Selected Store Only</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                We purchase and pick up strictly from the shop or location chosen by you.
                            </p>
                        </div>
                    </div>

                    <!-- Policy 2 -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-hds-sky2 text-hds-navy flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            ⏰
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Vendor Availability &amp; Service Hours</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                Items listed on our website depend on vendor availability, and all standard orders are delivered during regular service hours.
                            </p>
                        </div>
                    </div>

                    <!-- Policy 3 -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            ⚠️
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Unavailable Items</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                If a requested item is out of stock at your chosen store, it is automatically skipped from your order list. HDS Hyderabad is not responsible for store stock unavailability, and service charges still apply as per our Schedule of Charges.
                            </p>
                        </div>
                    </div>

                    <!-- Policy 4 -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            ⚖️
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Ride Weight and Size Limit (15 kg Max)</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                Each ride carries up to 15 kg, and items must be of a size that can be safely carried on a motorbike.
                            </p>
                        </div>
                    </div>

                    <!-- Policy 5 -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            🔍
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Open Parcel Check &amp; Legal Compliance</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                For personal parcel deliveries, please keep parcels unsealed before pickup so our rider can verify the contents. In line with Government of Pakistan laws and policies, illegal or prohibited items are never delivered.
                            </p>
                        </div>
                    </div>

                    <!-- Policy 6 -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            🚫
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Right to Refuse at Pickup</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                HDS Hyderabad reserves the right to refuse any parcel at pickup. If false information or misrepresentation is found regarding a package's contents, weight, or nature, the pickup will be declined and service charges will still apply.
                            </p>
                        </div>
                    </div>

                    <!-- Policy 7 (Wide) -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5 md:col-span-2">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-800 flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            🍔
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Branded Food Orders, Hygiene, and Quality Policy</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                When you order from major restaurants, fast food chains, and food courts in Hyderabad such as KFC, McDonald's, OPTP, Subway, Broadway Pizza, Domino's Pizza, Kababjees Fried Chicken, Boulevard Mall Food Court, or other stores that hand over fully sealed packages, our riders never open those sealed parcels in order to maintain proper hygiene and food quality. Because the packaging remains sealed from the restaurant or store to your doorstep, HDS Hyderabad is not responsible for any item shortage inside the package or for the quality of the food or ordered items. However, if you face any issue, we will gladly share your complaint with the store or restaurant on your behalf.
                            </p>
                        </div>
                    </div>

                    <!-- Policy 8 (Wide) -->
                    <div class="p-4 rounded-2xl bg-hds-bg border border-hds-line flex items-start gap-3.5 md:col-span-2">
                        <div class="w-8 h-8 rounded-lg bg-cyan-100 text-cyan-800 flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                            ❄️
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-sm text-hds-ink mb-1">Delicate and Temperature Sensitive Items</h4>
                            <p class="text-xs text-hds-muted leading-relaxed">
                                While we handle every order with care, HDS Hyderabad cannot be held responsible if fragile items, cakes, ice cream, coffee, or soft drinks melt, spill, or get damaged during transit due to their delicate nature.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ready to Order Dual Action CTA Banner -->
            <div class="bg-hds-navy text-white rounded-[28px] p-8 sm:p-10 shadow-lg text-center relative overflow-hidden border-2 border-hds-sun/40">
                <div class="relative z-10 max-w-2xl mx-auto space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-hds-sun text-xs font-bold uppercase tracking-wider">
                        ⚡ Quick Booking
                    </span>
                    <h3 class="font-heading font-extrabold text-2xl sm:text-4xl text-white">
                        Ready to Order?
                    </h3>
                    <p class="text-sm sm:text-base text-slate-200 leading-relaxed">
                        Call or WhatsApp HDS Hyderabad at <strong class="text-hds-sun">0307 2613378</strong>, or submit your order using our website form right now. We are here to help!
                    </p>
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="https://wa.me/923072613378" target="_blank" rel="noopener" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-hds-wa hover:bg-emerald-600 text-white font-bold text-sm transition shadow-md">
                            <span>WhatsApp: 0307 2613378</span>
                        </a>
                        <a href="#order" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-hds-sun hover:bg-yellow-400 text-hds-navy font-bold text-sm transition shadow-md">
                            <span>Fill Website Order Form</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 8: TRUST BAND (.trust) -->
    @if (setting('show_completed_orders_stat', '0') === '1' && $completedDeliveriesCount > 0)
        <section class="py-8">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
                <div class="bg-hds-navy text-white rounded-[32px] p-8 sm:p-12 text-center shadow-md">
                    <b class="block font-heading font-extrabold text-4xl sm:text-5xl text-hds-sun mb-2">
                        {{ number_format($completedDeliveriesCount) }}+
                    </b>
                    <span class="text-base sm:text-lg text-slate-200 font-semibold">Deliveries completed across Hyderabad</span>
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 9: ACTIVE SERVICES LIST -->
    @if ($services->isNotEmpty())
        <section class="py-14 sm:py-18 bg-white border-y border-hds-line">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="inline-block bg-hds-sky2 text-hds-navy font-extrabold text-xs px-3.5 py-1.5 rounded-full mb-2">
                            Dedicated Fleets
                        </span>
                        <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink">
                            Our Delivery Services
                        </h2>
                    </div>
                    <a href="{{ route('services') }}" class="inline-flex items-center gap-1.5 font-bold text-sm text-hds-navy hover:text-hds-red transition">
                        <span>All services & pricing details</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($services as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 10: CUSTOMER TESTIMONIALS -->
    @if ($testimonials->isNotEmpty())
        <section class="py-16 sm:py-20">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink mb-2">
                        What customers say
                    </h2>
                    <p class="text-sm text-hds-muted">
                        Real experiences from our customers across Hyderabad.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($testimonials as $testimonial)
                        <x-testimonial-card :testimonial="$testimonial" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 11: YELLOW CTA STRIP (.cta / #contact) -->
    <div class="max-w-[1180px] mx-auto px-4 sm:px-6 pb-16">
        <div class="bg-hds-sun text-hds-navy rounded-[32px] p-8 sm:p-12 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
            <div>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl mb-1.5 leading-tight">
                    Ready to order?
                </h2>
                @if ($siteWhatsApp)
                    <p class="text-base sm:text-lg font-bold text-hds-ink">
                        Message us on WhatsApp {{ $siteWhatsApp }}
                    </p>
                @else
                    <p class="text-base sm:text-lg font-bold text-hds-ink">
                        Our riders are ready across Hyderabad.
                    </p>
                @endif
            </div>

            <a href="{{ $waOrderUrl }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa text-base py-3.5 px-7 shrink-0">
                Order on WhatsApp
            </a>
        </div>
    </div>
</x-public-layout>
