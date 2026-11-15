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
                    <div class="bg-gradient-to-br from-[#ffe3ea] to-[#fff3d6] rounded-3xl p-8 border-2 border-white shadow-xl flex flex-col items-center justify-center text-center">
                        <div class="w-20 h-20 rounded-2xl bg-white shadow-sm flex items-center justify-center text-4xl mb-4">
                            🎁
                        </div>
                        <h3 class="font-heading font-extrabold text-xl text-hds-ink mb-1">
                            Carefully Handled With Care
                        </h3>
                        <p class="text-xs text-hds-muted max-w-xs">
                            Cakes, bouquets, sweets from Bombay Bakery, and customized gift wraps delivered right on time.
                        </p>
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
                    <div class="bg-gradient-to-br from-hds-sky2 to-white rounded-3xl p-8 border-2 border-white shadow-xl flex flex-col items-center justify-center text-center">
                        <div class="w-20 h-20 rounded-2xl bg-white shadow-sm flex items-center justify-center text-4xl mb-4">
                            📱
                        </div>
                        <h3 class="font-heading font-extrabold text-xl text-hds-ink mb-1">
                            Genuine Gadgets & Accessories
                        </h3>
                        <p class="text-xs text-hds-muted max-w-xs">
                            Chargers, earbuds, powerbanks, and smartphones with original shop receipts.
                        </p>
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
    <section id="shop" class="py-12 sm:py-16 bg-white border-y border-hds-line">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink mb-1.5">
                        Shop by category
                    </h2>
                    <p class="text-sm text-hds-muted max-w-xl">
                        Added and updated by the admin, so customers always see what is available.
                    </p>
                </div>
                <div>
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-1.5 font-bold text-sm text-hds-navy hover:text-hds-red transition">
                        <span>View complete shop catalog</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Colorful Category Grid (Pastel tiles per approved reference) -->
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @php
                    $pastelColors = ['bg-[#cfeefc]', 'bg-[#ffe9a8]', 'bg-[#d4f5dc]', 'bg-[#ffd9e2]'];
                @endphp
                @forelse ($categories as $index => $category)
                    <a href="{{ route('shop.category', $category) }}" class="{{ $pastelColors[$index % count($pastelColors)] }} rounded-[22px] p-6 text-center text-hds-ink transition-transform duration-200 hover:-translate-y-2 hover:-rotate-1 block shadow-xs group">
                        <span class="w-14 h-14 rounded-2xl bg-white/70 mx-auto mb-3 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            @if ($category->slug === 'mobiles' || str_contains(strtolower($category->name), 'mobile'))
                                📱
                            @elseif ($category->slug === 'accessories' || str_contains(strtolower($category->name), 'access'))
                                🔌
                            @elseif ($category->slug === 'grocery' || str_contains(strtolower($category->name), 'groc'))
                                🛍️
                            @elseif ($category->slug === 'cakes' || str_contains(strtolower($category->name), 'cake') || str_contains(strtolower($category->name), 'gift'))
                                🎂
                            @else
                                📦
                            @endif
                        </span>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink leading-tight">
                            {{ $category->name }}
                        </h3>
                        <small class="block font-sans font-bold text-xs text-hds-muted mt-1">
                            View products
                        </small>
                    </a>
                @empty
                    <!-- Fallback reference tiles if database has no active categories yet -->
                    <a href="{{ route('shop.index') }}" class="bg-[#cfeefc] rounded-[22px] p-6 text-center text-hds-ink hover:-translate-y-2 transition block">
                        <span class="text-3xl block mb-2">📱</span>
                        <h3 class="font-heading font-extrabold text-lg">Mobiles</h3>
                        <small class="block font-bold text-xs text-hds-muted mt-1">View products</small>
                    </a>
                    <a href="{{ route('shop.index') }}" class="bg-[#ffe9a8] rounded-[22px] p-6 text-center text-hds-ink hover:-translate-y-2 transition block">
                        <span class="text-3xl block mb-2">🔌</span>
                        <h3 class="font-heading font-extrabold text-lg">Accessories</h3>
                        <small class="block font-bold text-xs text-hds-muted mt-1">View products</small>
                    </a>
                    <a href="{{ route('shop.index') }}" class="bg-[#d4f5dc] rounded-[22px] p-6 text-center text-hds-ink hover:-translate-y-2 transition block">
                        <span class="text-3xl block mb-2">🛍️</span>
                        <h3 class="font-heading font-extrabold text-lg">Grocery</h3>
                        <small class="block font-bold text-xs text-hds-muted mt-1">View products</small>
                    </a>
                    <a href="{{ route('shop.index') }}" class="bg-[#ffd9e2] rounded-[22px] p-6 text-center text-hds-ink hover:-translate-y-2 transition block">
                        <span class="text-3xl block mb-2">🎂</span>
                        <h3 class="font-heading font-extrabold text-lg">Cakes & Gifts</h3>
                        <small class="block font-bold text-xs text-hds-muted mt-1">View products</small>
                    </a>
                @endforelse
            </div>
        </div>
    </section>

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

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/80 backdrop-blur-xs rounded-2xl p-6 text-center border border-pink-200/60 shadow-xs flex flex-col items-center justify-center">
                        <span class="text-4xl mb-2">💐</span>
                        <h3 class="font-heading font-bold text-base text-hds-ink">Fresh Bouquets</h3>
                        <p class="text-xs text-hds-muted mt-1">Local flower arrangements</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-xs rounded-2xl p-6 text-center border border-pink-200/60 shadow-xs flex flex-col items-center justify-center">
                        <span class="text-4xl mb-2">🎂</span>
                        <h3 class="font-heading font-bold text-base text-hds-ink">Bakeries</h3>
                        <p class="text-xs text-hds-muted mt-1">Bombay Bakery cakes & sweets</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 6: SHOPS AND BRANDS WE BUY FROM (#brands) -->
    <section id="brands" class="py-12 bg-white border-y border-hds-line overflow-hidden">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6 mb-6">
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-hds-ink mb-1.5">
                Shops and brands we buy from for you
            </h2>
            <p class="text-sm text-hds-muted max-w-xl">
                Ask for any shop or brand in Hyderabad. A few popular local stores our riders visit daily:
            </p>
        </div>

        <!-- Continuous Marquee with Real Hyderabad Brands / Shops -->
        <div class="overflow-hidden mask-[linear-gradient(90deg,transparent,#000_8%,#000_92%,transparent)] select-none">
            <div class="animate-hds-marquee py-2">
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Bombay Bakery</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Imtiaz Super Market</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Chhotu Chaiwala</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Dilpasand Sweets</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">United Bakers</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Cafe George</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Latifabad Super Store</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Saddar Electronic Market</span>
                <!-- Duplicate set for seamless continuous marquee loop -->
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Bombay Bakery</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Imtiaz Super Market</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Chhotu Chaiwala</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Dilpasand Sweets</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">United Bakers</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Cafe George</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Latifabad Super Store</span>
                <span class="bg-white border-2 border-hds-line rounded-full px-6 py-2.5 font-heading font-bold text-sm text-hds-muted whitespace-nowrap shadow-xs">Saddar Electronic Market</span>
            </div>
        </div>
    </section>

    <!-- SECTION 7: HOW IT WORKS (#how) -->
    <section id="how" class="py-16 sm:py-20">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="text-center max-w-xl mx-auto mb-12">
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink mb-2">
                    How HDS Hyderabad Works
                </h2>
                <p class="text-sm text-hds-muted">
                    Four simple steps to your doorstep.
                </p>
            </div>

            <!-- 4 Dashed Step Cards (.st) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pt-4">
                <x-step-card step="1" title="Tell us what you need" description="Message us on WhatsApp or fill out the delivery slip with your items." />
                <x-step-card step="2" title="We confirm the charge" description="You hear the fair distance-based delivery charge first before dispatch." />
                <x-step-card step="3" title="Rider buys and collects" description="Our rider heads straight to the shop you chose and picks up your order." />
                <x-step-card step="4" title="Delivered to your door" description="Fast doorstep handover with the original store receipt and cash settlement." />
            </div>
        </div>
    </section>

    <!-- SECTION 8: TRUST BAND (.trust) -->
    <section class="py-8">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-hds-navy text-white rounded-[32px] p-8 sm:p-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-center shadow-md">
                <div>
                    <b class="block font-heading font-extrabold text-3xl sm:text-4xl text-hds-sun mb-1">
                        4.4K+
                    </b>
                    <span class="text-sm text-slate-200">Followers on our Facebook page</span>
                </div>
                <div>
                    <b class="block font-heading font-extrabold text-3xl sm:text-4xl text-hds-sun mb-1">
                        4
                    </b>
                    <span class="text-sm text-slate-200">Cities & towns served: Hyderabad, Kotri, Jamshoro, Tando Jam</span>
                </div>
                <div>
                    @if (setting('show_completed_orders_stat', '0') === '1' && $completedDeliveriesCount > 0)
                        <b class="block font-heading font-extrabold text-3xl sm:text-4xl text-hds-sun mb-1">
                            {{ $completedDeliveriesCount }}+
                        </b>
                        <span class="text-sm text-slate-200">deliveries completed</span>
                    @else
                        <b class="block font-heading font-extrabold text-3xl sm:text-4xl text-hds-sun mb-1">
                            Daily
                        </b>
                        <span class="text-sm text-slate-200">On-demand orders by WhatsApp</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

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
