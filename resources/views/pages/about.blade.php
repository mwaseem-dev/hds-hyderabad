<x-public-layout>
    <x-slot:title>About Us — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- HERO HEADER SECTION -->
    <section class="relative bg-gradient-to-b from-[#7fcdf2] via-[#bfe6f9] to-hds-bg text-hds-ink py-14 sm:py-20 border-b border-hds-line overflow-hidden">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6 relative z-10">
            <div class="max-w-3xl">
                <div class="flex flex-wrap items-center gap-2 mb-3.5">
                    <span class="inline-block bg-white text-hds-red font-extrabold text-xs px-4 py-1.5 rounded-full shadow-xs">
                        Serving Since 2017
                    </span>
                    <span class="inline-block bg-hds-navy text-white font-extrabold text-xs px-3.5 py-1.5 rounded-full shadow-xs">
                        Local &amp; Intercity Assistance
                    </span>
                </div>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-hds-ink leading-tight mb-4">
                    {{ setting('about_headline', 'About HDS Hyderabad') }}
                </h1>
                <p class="text-base sm:text-xl text-[#17385a] font-medium leading-relaxed max-w-2xl">
                    {{ setting('about_subheadline', 'Your trusted local, intercity, and everyday assistance partner in Hyderabad, Sindh.') }}
                </p>

                <!-- Quick Highlights Strip -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-6 sm:pt-8 max-w-2xl">
                    <div class="bg-white/90 backdrop-blur-xs rounded-2xl p-3.5 border border-sky-100 shadow-xs">
                        <span class="block text-xl sm:text-2xl font-heading font-extrabold text-hds-navy">2017</span>
                        <span class="text-[11px] font-bold text-hds-muted uppercase tracking-wider">Established</span>
                    </div>
                    <div class="bg-white/90 backdrop-blur-xs rounded-2xl p-3.5 border border-sky-100 shadow-xs">
                        <span class="block text-xl sm:text-2xl font-heading font-extrabold text-hds-red">24/7</span>
                        <span class="text-[11px] font-bold text-hds-muted uppercase tracking-wider">Emergency Medicine</span>
                    </div>
                    <div class="bg-white/90 backdrop-blur-xs rounded-2xl p-3.5 border border-sky-100 shadow-xs">
                        <span class="block text-xl sm:text-2xl font-heading font-extrabold text-emerald-700">Rs. 80/km</span>
                        <span class="text-[11px] font-bold text-hds-muted uppercase tracking-wider">Outstation Rate</span>
                    </div>
                    <div class="bg-white/90 backdrop-blur-xs rounded-2xl p-3.5 border border-sky-100 shadow-xs">
                        <span class="block text-xl sm:text-2xl font-heading font-extrabold text-hds-navy">100%</span>
                        <span class="text-[11px] font-bold text-hds-muted uppercase tracking-wider">Direct Handover</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="bg-hds-bg py-14 sm:py-20 space-y-16 sm:space-y-24">
        <!-- 1. WHO WE ARE & OUR CORE PROMISE -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-white rounded-[32px] p-8 sm:p-12 border-2 border-hds-line shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-3.5 py-1.5 rounded-full">
                        1. Who We Are
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink leading-tight">
                        {{ setting('about_story_title', "Built for Hyderabad's Daily Life") }}
                    </h2>
                    <p class="text-base sm:text-lg text-slate-700 leading-relaxed">
                        Welcome to <strong>HDS Hyderabad (Home Delivery Services Hyderabad)</strong>, your trusted local, intercity, and everyday assistance partner. We built this service on one simple promise: <strong>we deliver anything, from anywhere, and in any amount.</strong>
                    </p>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Whether it is daily groceries, urgent office documents, life-saving medicines late at night, or managing your family's wedding preparations, we handle every task with reliability, speed, and genuine care.
                    </p>

                    @if (setting('about_story_body'))
                        <div class="pt-3 text-sm text-slate-600 border-t border-slate-100 space-y-2 leading-relaxed">
                            {!! nl2br(e(setting('about_story_body'))) !!}
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5 bg-gradient-to-br from-[#d9f1fd] via-white to-[#ffe3ea] rounded-3xl p-6 sm:p-8 border-2 border-white shadow-md text-center space-y-4">
                    <div class="w-16 h-16 rounded-2xl bg-white shadow-xs mx-auto flex items-center justify-center text-3xl">
                        🤝
                    </div>
                    <h3 class="font-heading font-extrabold text-xl text-hds-navy">
                        Our Core Promise
                    </h3>
                    <p class="text-base text-slate-900 font-extrabold leading-snug">
                        “Anything, from anywhere, and in any amount.”
                    </p>
                    <p class="text-xs text-hds-muted leading-relaxed">
                        No errand is too small, and no task is too complex. From daily household needs to multi-city logistics, your deliveries are handled with personal responsibility.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('home') }}#order" class="hds-btn hds-btn-sun text-xs py-2.5 px-6 shadow-xs">
                            ⚡ Place an Order Now
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. OUR JOURNEY (TIMELINE) -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-3.5 py-1.5 rounded-full mb-2">
                    2. Our Journey
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink">
                    From a Solo Effort to a City-Wide Network
                </h2>
                <p class="text-sm sm:text-base text-hds-muted mt-2">
                    How HDS grew into Hyderabad's dependable personal assistance and delivery partner.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- 2017 -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-7 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-[#ffe9a8] text-amber-900">
                            Year 2017
                        </span>
                        <h3 class="font-heading font-extrabold text-xl text-hds-ink">The Humble Beginning</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Our story began in 2017 with just one person and a practical observation: people in Hyderabad lead busy lives and often struggle to find time for monthly shopping. We started small by offering once a month grocery deliveries to make life easier for local families.
                        </p>
                    </div>
                    <div class="pt-4 mt-6 border-t border-slate-100 text-xs font-bold text-hds-muted flex items-center gap-2">
                        <span>🌱</span> Monthly family grocery runs
                    </div>
                </div>

                <!-- 2019 -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-7 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-hds-sky2 text-brand-sky-deep">
                            Year 2019
                        </span>
                        <h3 class="font-heading font-extrabold text-xl text-hds-ink">COVID-19 Full-Scale Expansion</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            In 2019, as the COVID-19 pandemic reshaped how people lived and shopped, we expanded into full-scale delivery operations, stepping forward when Hyderabad residents needed doorstep food, groceries, and medicine the most.
                        </p>
                    </div>
                    <div class="pt-4 mt-6 border-t border-slate-100 text-xs font-bold text-hds-muted flex items-center gap-2">
                        <span>🛵</span> Community crisis assistance
                    </div>
                </div>

                <!-- Today -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-7 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-[#d4f5dc] text-emerald-800">
                            Today &amp; Beyond
                        </span>
                        <h3 class="font-heading font-extrabold text-xl text-hds-ink">A Dependable Everyday Network</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Since then, we have grown from a solo effort into a dependable delivery and personal assistance network trusted by households, students, and business owners alike across Hyderabad, Sindh, and now Punjab.
                        </p>
                    </div>
                    <div class="pt-4 mt-6 border-t border-slate-100 text-xs font-bold text-hds-muted flex items-center gap-2">
                        <span>🌟</span> Trusted household name
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. OUR MISSION -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-hds-navy text-white rounded-[32px] p-8 sm:p-12 border-2 border-hds-sun shadow-lg relative overflow-hidden">
                <div class="max-w-3xl mx-auto text-center space-y-4 relative z-10">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-white/15 text-hds-sun px-4 py-1.5 rounded-full">
                        3. Our Mission
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-white leading-snug">
                        Keeping Hyderabad Connected Across Every Distance
                    </h2>
                    <blockquote class="text-base sm:text-xl text-[#cfe3f3] font-medium leading-relaxed italic pt-2">
                        “Our mission is to simplify everyday life and keep loved ones connected across distances by providing fast, flexible, and trustworthy delivery and support services handled with personal responsibility.”
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- 4. WHAT WE DELIVER IN HYDERABAD -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-3.5 py-1.5 rounded-full mb-2">
                    4. What We Deliver in Hyderabad
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink">
                    Everything You Need, Delivered to Your Door
                </h2>
                <p class="text-sm sm:text-base text-hds-muted mt-2">
                    From daily household necessities to emergency late-night requests.
                </p>
            </div>

            <!-- Balanced 4-card grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Daily Essentials -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="w-12 h-12 rounded-2xl bg-emerald-50 text-2xl flex items-center justify-center">🥦</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Daily Essentials</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Groceries, food, fresh fruits, fish, meat, chicken, and door-to-door clean drinking water.
                        </p>
                    </div>
                </div>

                <!-- Shopping and Exchange -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="w-12 h-12 rounded-2xl bg-[#d9f1fd] text-2xl flex items-center justify-center">🛍️</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Shopping &amp; Exchange</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Clothing delivery, plus an item exchange service if you bought something yourself and need it exchanged.
                        </p>
                    </div>
                </div>

                <!-- Personal and Gifting -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="w-12 h-12 rounded-2xl bg-[#ffe3ea] text-2xl flex items-center justify-center">🎁</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Personal &amp; Gifting</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Surprise gifts, custom parcels, cakes, bouquets, and heartfelt deliveries for your loved ones.
                        </p>
                    </div>
                </div>

                <!-- Home and Business Logistics -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="w-12 h-12 rounded-2xl bg-[#ffe9a8] text-2xl flex items-center justify-center">🏢</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Home &amp; Business Logistics</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Home-to-home parcels, office-to-office document dispatch, and commercial runs for business owners.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Full-width 24/7 Emergency Medical Delivery Card -->
            <div class="mt-5 bg-gradient-to-r from-red-50 via-white to-red-50/50 rounded-3xl p-6 sm:p-7 border-2 border-red-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <span class="w-12 h-12 rounded-2xl bg-brand-red text-white text-2xl flex items-center justify-center shrink-0 shadow-xs">🚨</span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-red-100 text-brand-red">Critical Care Service</span>
                            <h3 class="font-heading font-extrabold text-lg text-slate-900">24/7 Emergency Medical Delivery</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed max-w-3xl">
                            Dedicated around-the-clock runs for <strong>life-saving drugs and prescription medicines only</strong>. When an emergency strikes late at night, our riders mobilize right away. <em>(Special emergency charges apply).</em>
                        </p>
                    </div>
                </div>
                <div class="shrink-0">
                    <a href="https://wa.me/923072613378?text=Hello%20HDS%2C%20I%20have%20an%20emergency%20medicine%20delivery%20request."
                       target="_blank"
                       rel="noopener"
                       class="hds-btn hds-btn-wa text-xs py-2.5 px-5 whitespace-nowrap">
                        🚨 Emergency Medicine WhatsApp
                    </a>
                </div>
            </div>
        </section>

        <!-- 5. EVERYDAY ERRANDS & MONTHLY PICK AND DROP -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-3.5 py-1.5 rounded-full mb-2">
                    5. Everyday Errands &amp; Monthly Pick and Drop
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink">
                    Personal Assistance That Saves Your Time
                </h2>
                <p class="text-sm sm:text-base text-hds-muted mt-2">
                    More than just delivery — we act as your trusted personal hands in the city.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Repairs -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-2.5">
                        <span class="w-11 h-11 rounded-2xl bg-amber-50 text-2xl flex items-center justify-center">🔧</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Household Repairs</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Convenient pickup and return coordination for home appliances, electronics, or items needing workshop repair.
                        </p>
                    </div>
                </div>

                <!-- Laundry -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-2.5">
                        <span class="w-11 h-11 rounded-2xl bg-sky-50 text-2xl flex items-center justify-center">👔</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Laundry &amp; Dry Cleaning</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Hassle-free collection from your doorstep, drop-off at your trusted dry cleaner, and delivery back fresh.
                        </p>
                    </div>
                </div>

                <!-- Student Commute -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-2.5">
                        <span class="w-11 h-11 rounded-2xl bg-emerald-50 text-2xl flex items-center justify-center">🛵</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">School &amp; College Commute</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Reliable monthly bike pick and drop service for school and college students, handled with utmost safety and punctuality.
                        </p>
                    </div>
                </div>

                <!-- Doctor Appointments -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-6 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-2.5">
                        <span class="w-11 h-11 rounded-2xl bg-purple-50 text-2xl flex items-center justify-center">🩺</span>
                        <h3 class="font-heading font-extrabold text-base text-hds-ink">Doctor Checkups</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Booking clinic tokens and doctor appointments on your behalf so you and the patient never have to wait in long hospital queues.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WEDDING & MARRIAGE EVENT SUPPORT -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-gradient-to-br from-[#ffe3ea] via-[#fff4f7] to-[#fff3d6] rounded-[32px] p-8 sm:p-12 border-2 border-pink-200/60 shadow-sm space-y-8">
                <div class="max-w-2xl">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-white text-hds-red px-3.5 py-1.5 rounded-full shadow-xs mb-2">
                        6. Wedding &amp; Marriage Event Support
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink leading-tight">
                        When Family Weddings Leave You Short on Time
                    </h2>
                    <p class="text-sm sm:text-base text-slate-700 mt-2 leading-relaxed">
                        Weddings are celebrations of love, but the logistics can be overwhelming. HDS Hyderabad steps in to manage the fine details with care so you can enjoy your family's biggest days:
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="h-full flex flex-col justify-between bg-white/95 backdrop-blur-xs rounded-2xl p-6 border border-pink-200/80 shadow-xs space-y-3">
                        <span class="text-3xl">🍽️</span>
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-hds-ink">Event &amp; Hospitality Management</h3>
                            <p class="text-xs text-slate-600 leading-relaxed mt-1">
                                Complete catering management, wedding hall food arrangements, and dedicated event support staff coordination.
                            </p>
                        </div>
                    </div>

                    <div class="h-full flex flex-col justify-between bg-white/95 backdrop-blur-xs rounded-2xl p-6 border border-pink-200/80 shadow-xs space-y-3">
                        <span class="text-3xl">🎀</span>
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-hds-ink">Decor &amp; Presentation</h3>
                            <p class="text-xs text-slate-600 leading-relaxed mt-1">
                                Dulha and Dulhan room (Sej) decor, traditional wedding suits packing, and artistic mithai tray decoration.
                            </p>
                        </div>
                    </div>

                    <div class="h-full flex flex-col justify-between bg-white/95 backdrop-blur-xs rounded-2xl p-6 border border-pink-200/80 shadow-xs space-y-3">
                        <span class="text-3xl">🤲</span>
                        <div>
                            <h3 class="font-heading font-extrabold text-base text-hds-ink">Nikkah Sunnah &amp; Traditions</h3>
                            <p class="text-xs text-slate-600 leading-relaxed mt-1">
                                Honoring the cherished Islamic tradition of distributing dates (Chuharay) after the Nikkah ceremony—from preparing elegant date packs to sharing them with loved ones, spreading joy, warmth, and barakah.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. SPECIAL MOMENTS & MIDNIGHT DELIVERY -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-hds-navy text-white rounded-[32px] p-8 sm:p-12 border-2 border-hds-sun/40 shadow-xl relative overflow-hidden">
                <div class="max-w-3xl space-y-6">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-white/10 text-hds-sun px-3.5 py-1.5 rounded-full">
                        7. Special Moments &amp; Midnight Delivery
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-white leading-tight">
                        Distance Should Never Stop You From Celebrating
                    </h2>
                    <p class="text-sm sm:text-base text-slate-200 leading-relaxed">
                        Whether you are miles away in another city or planning a surprise from across the globe, we help you create unforgettable memories for the people who matter most:
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                        <div class="h-full flex flex-col justify-between bg-white/10 backdrop-blur-xs rounded-2xl p-6 border border-white/15 space-y-2">
                            <span class="text-2xl">🌙</span>
                            <h3 class="font-heading font-extrabold text-base text-white">Midnight Surprise Delivery</h3>
                            <p class="text-xs text-slate-200 leading-relaxed">
                                Surprise someone special right at the stroke of 12:00 midnight with fresh flowers, customized cakes, and gifts. <em>(Special midnight charges apply).</em>
                            </p>
                        </div>

                        <div class="h-full flex flex-col justify-between bg-white/10 backdrop-blur-xs rounded-2xl p-6 border border-white/15 space-y-2">
                            <span class="text-2xl">🎉</span>
                            <h3 class="font-heading font-extrabold text-base text-white">Festivals &amp; Occasions</h3>
                            <p class="text-xs text-slate-200 leading-relaxed">
                                Thoughtful deliveries on Eid ul Fitr, Eid ul Azha, Mother's Day, Father's Day, Valentine's Day, Teachers' Day, Brothers' &amp; Sisters' Day, Christmas, Diwali, Holi, and more.
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/15">
                        <p class="font-heading font-extrabold text-base sm:text-lg text-hds-sun italic">
                            “Because at HDS Hyderabad, we don't just make deliveries, we deliver your emotions with care.”
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. WHERE WE DELIVER & FUTURE EXPANSION -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-3.5 py-1.5 rounded-full mb-2">
                    8. Where We Deliver &amp; Future Expansion
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink">
                    Local Streets to Provincial Highways
                </h2>
                <p class="text-sm sm:text-base text-hds-muted mt-2">
                    Connecting Hyderabad with all of Sindh, and expanding across Punjab.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Local -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-7 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="w-12 h-12 rounded-2xl bg-sky-50 text-2xl flex items-center justify-center">📍</span>
                        <div class="flex items-center gap-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-hds-sky2 text-brand-sky-deep">Local Core</span>
                        </div>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink">Hyderabad &amp; Surrounding Areas</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Comprehensive daily doorstep coverage across:
                        </p>
                        <ul class="text-xs text-slate-700 font-semibold space-y-1 pt-1">
                            <li>• Hyderabad City &amp; Saddar</li>
                            <li>• Latifabad &amp; Qasimabad</li>
                            <li>• Jamshoro &amp; Kotri</li>
                            <li>• Hosri, Hatri &amp; Matiari</li>
                        </ul>
                    </div>
                </div>

                <!-- Outstation Sindh -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-7 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="w-12 h-12 rounded-2xl bg-emerald-50 text-2xl flex items-center justify-center">🚗</span>
                        <div class="flex items-center gap-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-800">Fixed Rate</span>
                        </div>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink">All Over Sindh (Outstation)</h3>
                        <div class="inline-block px-3 py-1 bg-emerald-50 text-emerald-800 text-xs font-extrabold rounded-lg border border-emerald-200">
                            Transparent: Rs. 80 per km
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed pt-1">
                            Direct doorstep delivery from Hyderabad to all cities and towns across Sindh at a clear, transparent rate of <strong>Rs. 80 per kilometer</strong>.
                        </p>
                    </div>
                </div>

                <!-- Multan & Punjab -->
                <div class="h-full flex flex-col justify-between bg-white rounded-3xl p-7 border-2 border-sky-100 shadow-xs hover:border-brand-sky hover:shadow-md transition">
                    <div class="space-y-3">
                        <span class="w-12 h-12 rounded-2xl bg-amber-50 text-2xl flex items-center justify-center">🚀</span>
                        <div class="flex items-center gap-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-900">Expanding</span>
                        </div>
                        <h3 class="font-heading font-extrabold text-lg text-hds-ink">Multan &amp; Punjab Expansion</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Dedicated <strong>Multan to Multan local delivery is already active</strong>, and we are expanding very soon to more cities across Punjab.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 9. HYDERABAD KI FAMOUS SOGHAT -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-gradient-to-br from-[#fff3d6] via-[#fff9eb] to-white rounded-[32px] p-8 sm:p-12 border-2 border-amber-200 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 space-y-3">
                        <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-amber-100 text-amber-900 px-3.5 py-1.5 rounded-full">
                            9. Hyderabad Ki Famous Soghat
                        </span>
                        <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink leading-tight">
                            Delivered Beyond Borders
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                            Hyderabad is famous across Pakistan for its iconic culinary specialties and artisanal crafts. We dispatch Hyderabad’s beloved soghat safely via public transport vehicles to other cities:
                        </p>
                    </div>

                    <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="h-full flex flex-col justify-between bg-white rounded-2xl p-5 border border-amber-200 shadow-xs space-y-2">
                            <span class="text-3xl">🎂</span>
                            <h3 class="font-heading font-extrabold text-base text-slate-900">Food Specialties</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Bombay Bakery cakes, authentic Hyderabad Rabri, and seasonal crunchy Gajak.
                            </p>
                        </div>

                        <div class="h-full flex flex-col justify-between bg-white rounded-2xl p-5 border border-amber-200 shadow-xs space-y-2">
                            <span class="text-3xl">🧣</span>
                            <h3 class="font-heading font-extrabold text-base text-slate-900">Traditional Attire &amp; Gifts</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Authentic Sindhi Ajrak, traditional handcrafted Sindhi Topi, and vibrant Chooriyan (bangles).
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. WHY CHOOSE HDS HYDERABAD -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-3.5 py-1.5 rounded-full mb-2">
                    10. Why Choose HDS Hyderabad?
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-hds-ink">
                    Built on Real Trust &amp; Personal Responsibility
                </h2>
                <p class="text-sm sm:text-base text-hds-muted mt-2">
                    The five core values that make our clients choose us time and again.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="h-full flex flex-col justify-between bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs space-y-2">
                    <span class="text-2xl">⏳</span>
                    <h3 class="font-heading font-extrabold text-sm text-hds-ink">Trusted Since 2017</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Years of hands-on local experience and community trust.</p>
                </div>

                <div class="h-full flex flex-col justify-between bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs space-y-2">
                    <span class="text-2xl">📦</span>
                    <h3 class="font-heading font-extrabold text-sm text-hds-ink">No Order Too Small</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Anything, from anywhere, in any amount.</p>
                </div>

                <div class="h-full flex flex-col justify-between bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs space-y-2">
                    <span class="text-2xl">🏷️</span>
                    <h3 class="font-heading font-extrabold text-sm text-hds-ink">Transparent Pricing</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Clear Rs. 80 per km rate across Sindh with zero hidden markups.</p>
                </div>

                <div class="h-full flex flex-col justify-between bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs space-y-2">
                    <span class="text-2xl">🚨</span>
                    <h3 class="font-heading font-extrabold text-sm text-hds-ink">24/7 Emergency</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Dedicated life-saving medicine delivery when every minute counts.</p>
                </div>

                <div class="h-full flex flex-col justify-between bg-white rounded-2xl p-5 border-2 border-sky-100 shadow-xs space-y-2">
                    <span class="text-2xl">🤝</span>
                    <h3 class="font-heading font-extrabold text-sm text-hds-ink">Handled With Care</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Every errand, parcel, and event detail is treated like it matters.</p>
                </div>
            </div>

            <!-- Dynamic Promises Row (for existing setting test compatibility) -->
            @if (setting('about_promise_1_title') || setting('about_promise_2_title') || setting('about_promise_3_title') || setting('about_promise_4_title'))
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-6">
                    @if (setting('about_promise_1_title') || setting('about_promise_1_desc'))
                        <div class="bg-white/80 p-4 rounded-xl border border-sky-100 text-xs text-slate-600">
                            <strong class="text-slate-900 block font-heading">{{ setting('about_promise_1_title', 'Same-Day Speed') }}</strong>
                            {{ setting('about_promise_1_desc', 'Most city runs completed within 30 to 60 minutes from shop confirmation.') }}
                        </div>
                    @endif
                    @if (setting('about_promise_2_title') || setting('about_promise_2_desc'))
                        <div class="bg-white/80 p-4 rounded-xl border border-sky-100 text-xs text-slate-600">
                            <strong class="text-slate-900 block font-heading">{{ setting('about_promise_2_title', 'Original Receipts') }}</strong>
                            {{ setting('about_promise_2_desc', 'Complete transparency: riders provide original shop invoices with zero hidden item markups.') }}
                        </div>
                    @endif
                    @if (setting('about_promise_3_title') || setting('about_promise_3_desc'))
                        <div class="bg-white/80 p-4 rounded-xl border border-sky-100 text-xs text-slate-600">
                            <strong class="text-slate-900 block font-heading">{{ setting('about_promise_3_title', 'City-Wide Coverage') }}</strong>
                            {{ setting('about_promise_3_desc', 'Active across Latifabad, Qasimabad, Saddar, Auto Bhan, Thandi Sarak, and surrounding areas.') }}
                        </div>
                    @endif
                    @if (setting('about_promise_4_title') || setting('about_promise_4_desc'))
                        <div class="bg-white/80 p-4 rounded-xl border border-sky-100 text-xs text-slate-600">
                            <strong class="text-slate-900 block font-heading">{{ setting('about_promise_4_title', 'Cash on Delivery') }}</strong>
                            {{ setting('about_promise_4_desc', 'Pay safely upon handover once you have inspected your items.') }}
                        </div>
                    @endif
                </div>
            @endif
        </section>

        <!-- 11. CALL TO ACTION (CTA) -->
        <section class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-hds-navy text-white rounded-[32px] p-8 sm:p-12 text-center max-w-4xl mx-auto border-2 border-hds-sun shadow-xl space-y-6">
                <div>
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-white/10 text-hds-sun px-4 py-1.5 rounded-full mb-3">
                        11. Need Something Delivered or Managed Today?
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-white mb-2">
                        Call or WhatsApp HDS Hyderabad
                    </h2>
                    <p class="text-2xl sm:text-3xl font-heading font-extrabold text-hds-sun mb-3 tracking-wide">
                        0307 2613378
                    </p>
                    <p class="text-slate-200 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">
                        Message us directly with what you need picked up, delivered, or managed. We confirm charges in advance and handle the rest!
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-2">
                    <a href="https://wa.me/923072613378?text=Hello%20HDS%20Hyderabad%2C%20I%20need%20a%20delivery%20service."
                       target="_blank"
                       rel="noopener"
                       class="hds-btn hds-btn-wa text-base px-8 py-3.5 shadow-md">
                        💬 WhatsApp 0307 2613378
                    </a>
                    <a href="{{ route('home') }}#order"
                       class="hds-btn hds-btn-sun text-base px-8 py-3.5 shadow-md">
                        ⚡ Fill Online Delivery Slip
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-public-layout>
