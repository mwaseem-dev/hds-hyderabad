<x-public-layout>
    <x-slot:title>About Us — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section (Facebook Sky-Blue Cover Style) -->
    <section class="relative bg-gradient-to-br from-brand-sky via-brand-sky-deep to-sky-700 text-white py-16 lg:py-20 border-b-4 border-brand-yellow overflow-hidden">
        <!-- Soft Clouds & City Skyline Background -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-20 -right-12 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/4 w-72 h-72 rounded-full bg-brand-purple/20 blur-3xl"></div>
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#ffffff_1.2px,transparent_1.2px)] [background-size:20px_20px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center gap-1.5 text-xs uppercase font-extrabold tracking-widest bg-white/20 backdrop-blur-sm border border-white/30 text-white px-3.5 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                        Our Story &amp; Mission
                    </span>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-4 mb-4 drop-shadow-xs">
                        {{ setting('about_headline', 'About HDS Hyderabad') }}
                    </h1>
                    <p class="text-sky-50 text-base sm:text-lg max-w-2xl leading-relaxed">
                        {{ setting('about_subheadline', 'Connecting Hyderabad residents with any shop, bakery, supermarket, or pharmacy across the city through trusted, rapid, on-demand doorstep delivery.') }}
                    </p>
                </div>

                <!-- Friendly City Delivery Illustration Card -->
                <div class="lg:col-span-4 hidden lg:block">
                    <div class="bg-white/95 backdrop-blur-sm rounded-3xl p-5 shadow-2xl border-4 border-brand-yellow/90 text-center">
                        <svg class="w-full h-36 mx-auto" viewBox="0 0 260 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="130" cy="70" r="58" fill="#E0F2FE"/>
                            <!-- Friendly Delivery Truck -->
                            <rect x="40" y="64" width="84" height="44" rx="7" fill="#0284C7"/>
                            <path d="M124 76H148C154 76 158 80 158 86V108H124V76Z" fill="#38BDF8"/>
                            <path d="M129 81H146L151 91H129V81Z" fill="#FFFFFF"/>
                            <rect x="48" y="79" width="66" height="12" rx="4" fill="#FFC21A"/>
                            <circle cx="66" cy="110" r="11" fill="#1E293B"/>
                            <circle cx="66" cy="110" r="4.5" fill="#E2E8F0"/>
                            <circle cx="138" cy="110" r="11" fill="#1E293B"/>
                            <circle cx="138" cy="110" r="4.5" fill="#E2E8F0"/>
                            <!-- Cozy House -->
                            <rect x="174" y="62" width="54" height="48" rx="4" fill="#FFFFFF" stroke="#0EA5E9" stroke-width="2.5"/>
                            <path d="M167 65L201 38L235 65H167Z" fill="#EF4444"/>
                            <rect x="193" y="84" width="16" height="26" rx="2" fill="#FFC21A"/>
                            <rect x="24" y="120" width="212" height="5" rx="2.5" fill="#BAE6FD"/>
                        </svg>
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-brand-sky-deep mt-2">
                            Local Hyderabad Dispatch Team
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-16 bg-gradient-to-b from-brand-sky-light to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                <!-- Story Text Card -->
                <div class="bg-white rounded-3xl p-8 sm:p-10 border-2 border-sky-100 shadow-lg shadow-sky-100/50 space-y-6 text-slate-700 leading-relaxed text-base">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-brand-purple-tint text-brand-purple-deep px-3 py-1 rounded-full">
                        Who We Are
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900">
                        {{ setting('about_story_title', "Built for Hyderabad's Daily Life") }}
                    </h2>
                    <!-- TODO: Client to provide official company history and founder statement -->
                    <div class="space-y-4">
                        {!! nl2br(e(setting('about_story_body', "Home Delivery Services Hyderabad (HDS) was founded with a straightforward goal: make city living simpler and stress-free. Whether you are at work and need lunch delivered, stuck at home taking care of a family member needing medicine, or a shop owner needing to send goods across town, our local delivery team is at your command.\n\nUnlike traditional courier companies that take 24–48 hours, we focus on immediate, intra-city runs. We visit the exact shop you specify, buy or pick up your items, keep the original bill, and bring everything right to your door."))) !!}
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('home') }}#order" class="inline-flex items-center px-6 py-3.5 rounded-xl font-heading font-extrabold text-sm bg-brand-yellow text-slate-900 shadow-md hover:bg-brand-yellow-hover hover:-translate-y-0.5 transition-all">
                            ⚡ Place an Order Now
                        </a>
                    </div>
                </div>

                <!-- Values / Highlights Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @if (setting('about_promise_1_title') || setting('about_promise_1_desc'))
                        <div class="bg-white p-6 rounded-2xl border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-md transition">
                            <span class="w-12 h-12 rounded-2xl bg-brand-sky-tint text-2xl flex items-center justify-center mb-4">⏱️</span>
                            <h3 class="font-heading font-extrabold text-lg text-slate-900 mb-2">{{ setting('about_promise_1_title', 'Same-Day Speed') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_1_desc', 'Most city runs completed within 30 to 60 minutes from shop confirmation.') }}</p>
                        </div>
                    @endif

                    @if (setting('about_promise_2_title') || setting('about_promise_2_desc'))
                        <div class="bg-white p-6 rounded-2xl border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-md transition">
                            <span class="w-12 h-12 rounded-2xl bg-brand-purple-tint text-2xl flex items-center justify-center mb-4">🧾</span>
                            <h3 class="font-heading font-extrabold text-lg text-slate-900 mb-2">{{ setting('about_promise_2_title', 'Original Receipts') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_2_desc', 'Complete transparency: riders provide original shop invoices with zero hidden item markups.') }}</p>
                        </div>
                    @endif

                    @if (setting('about_promise_3_title') || setting('about_promise_3_desc'))
                        <div class="bg-white p-6 rounded-2xl border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-md transition">
                            <span class="w-12 h-12 rounded-2xl bg-brand-red-light text-2xl flex items-center justify-center mb-4">📍</span>
                            <h3 class="font-heading font-extrabold text-lg text-slate-900 mb-2">{{ setting('about_promise_3_title', 'City-Wide Coverage') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_3_desc', 'Active across Latifabad, Qasimabad, Saddar, Auto Bhan, Thandi Sarak, and surrounding areas.') }}</p>
                        </div>
                    @endif

                    @if (setting('about_promise_4_title') || setting('about_promise_4_desc'))
                        <div class="bg-white p-6 rounded-2xl border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-md transition">
                            <span class="w-12 h-12 rounded-2xl bg-brand-yellow-light text-2xl flex items-center justify-center mb-4">🤝</span>
                            <h3 class="font-heading font-extrabold text-lg text-slate-900 mb-2">{{ setting('about_promise_4_title', 'Cash on Delivery') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_4_desc', 'Pay safely upon handover once you have inspected your items.') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Call to action block -->
            <div class="relative bg-gradient-to-br from-brand-sky-deep to-sky-700 text-white rounded-3xl p-8 sm:p-12 text-center max-w-4xl mx-auto border-4 border-brand-yellow shadow-xl overflow-hidden">
                <div class="absolute -left-10 -bottom-10 w-44 h-44 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
                <div class="relative">
                    <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mb-3">
                        Need Something Picked Up Right Now?
                    </h3>
                    <p class="text-sky-50 text-sm sm:text-base max-w-xl mx-auto mb-6">
                        Our riders are on the road from {{ setting('hours_daily', '9:00 AM – 10:30 PM') }} daily. Tell us what you need and consider it done.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('home') }}#order" class="px-8 py-3.5 rounded-xl font-heading font-extrabold bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover shadow-md transition">
                            ⚡ Fill Delivery Slip
                        </a>
                        <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="px-8 py-3.5 rounded-xl font-heading font-bold bg-white text-brand-sky-deep hover:bg-sky-50 shadow-md transition">
                            💬 Chat on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
