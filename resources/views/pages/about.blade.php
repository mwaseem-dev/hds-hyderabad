<x-public-layout>
    <x-slot:title>About Us — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section -->
    <section class="relative bg-gradient-to-b from-[#7fcdf2] via-[#bfe6f9] to-hds-bg text-hds-ink py-12 sm:py-16 border-b border-hds-line overflow-hidden">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="max-w-2xl">
                <span class="inline-block bg-white text-hds-red font-extrabold text-xs px-4 py-1.5 rounded-full shadow-xs mb-3">
                    Our Story &amp; Mission
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-hds-ink leading-tight mb-3">
                    {{ setting('about_headline', 'About HDS Hyderabad') }}
                </h1>
                <p class="text-base sm:text-lg text-[#17385a] leading-relaxed">
                    {{ setting('about_subheadline', 'Connecting Hyderabad residents with any shop, bakery, supermarket, or pharmacy across the city through trusted, rapid, on-demand doorstep delivery.') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-12 sm:py-16 bg-hds-bg">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Story Text Card -->
                <div class="lg:col-span-7 bg-white rounded-[28px] p-8 sm:p-10 border-2 border-hds-line shadow-xs space-y-6 text-hds-ink leading-relaxed">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-hds-sky2 text-hds-navy px-3.5 py-1.5 rounded-full">
                        Who We Are
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-hds-ink">
                        {{ setting('about_story_title', "Built for Hyderabad's Daily Life") }}
                    </h2>
                    <!-- Client-editable company story and founder statement -->
                    <div class="space-y-4 text-sm sm:text-base text-hds-ink/85">
                        {!! nl2br(e(setting('about_story_body', "Home Delivery Services Hyderabad (HDS) was founded with a straightforward goal: make city living simpler and stress-free. Whether you are at work and need lunch delivered, stuck at home taking care of a family member needing medicine, or a shop owner needing to send goods across town, our local delivery team is at your command.\n\nUnlike traditional courier companies that take 24–48 hours, we focus on immediate, intra-city runs. We visit the exact shop you specify, buy or pick up your items, keep the original bill, and bring everything right to your door."))) !!}
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('home') }}#order" class="hds-btn hds-btn-sun">
                            ⚡ Place an Order Now
                        </a>
                    </div>
                </div>

                <!-- Values / Highlights Grid -->
                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                    @if (setting('about_promise_1_title') || setting('about_promise_1_desc'))
                        <div class="bg-white p-6 rounded-[22px] border-2 border-dashed border-hds-line shadow-xs hover:border-hds-navy transition flex items-start gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-[#d9f1fd] text-2xl flex items-center justify-center shrink-0">⏱️</span>
                            <div>
                                <h3 class="font-heading font-extrabold text-base text-hds-ink mb-1">{{ setting('about_promise_1_title', 'Same-Day Speed') }}</h3>
                                <p class="text-xs text-hds-muted leading-relaxed">{{ setting('about_promise_1_desc', 'Most city runs completed within 30 to 60 minutes from shop confirmation.') }}</p>
                            </div>
                        </div>
                    @endif

                    @if (setting('about_promise_2_title') || setting('about_promise_2_desc'))
                        <div class="bg-white p-6 rounded-[22px] border-2 border-dashed border-hds-line shadow-xs hover:border-hds-navy transition flex items-start gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-[#fde7d8] text-2xl flex items-center justify-center shrink-0">🧾</span>
                            <div>
                                <h3 class="font-heading font-extrabold text-base text-hds-ink mb-1">{{ setting('about_promise_2_title', 'Original Receipts') }}</h3>
                                <p class="text-xs text-hds-muted leading-relaxed">{{ setting('about_promise_2_desc', 'Complete transparency: riders provide original shop invoices with zero hidden item markups.') }}</p>
                            </div>
                        </div>
                    @endif

                    @if (setting('about_promise_3_title') || setting('about_promise_3_desc'))
                        <div class="bg-white p-6 rounded-[22px] border-2 border-dashed border-hds-line shadow-xs hover:border-hds-navy transition flex items-start gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-[#dcf5e7] text-2xl flex items-center justify-center shrink-0">📍</span>
                            <div>
                                <h3 class="font-heading font-extrabold text-base text-hds-ink mb-1">{{ setting('about_promise_3_title', 'City-Wide Coverage') }}</h3>
                                <p class="text-xs text-hds-muted leading-relaxed">{{ setting('about_promise_3_desc', 'Active across Latifabad, Qasimabad, Saddar, Auto Bhan, Thandi Sarak, and surrounding areas.') }}</p>
                            </div>
                        </div>
                    @endif

                    @if (setting('about_promise_4_title') || setting('about_promise_4_desc'))
                        <div class="bg-white p-6 rounded-[22px] border-2 border-dashed border-hds-line shadow-xs hover:border-hds-navy transition flex items-start gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-[#fff0c2] text-2xl flex items-center justify-center shrink-0">🤝</span>
                            <div>
                                <h3 class="font-heading font-extrabold text-base text-hds-ink mb-1">{{ setting('about_promise_4_title', 'Cash on Delivery') }}</h3>
                                <p class="text-xs text-hds-muted leading-relaxed">{{ setting('about_promise_4_desc', 'Pay safely upon handover once you have inspected your items.') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Call to action block -->
            <div class="bg-hds-navy text-white rounded-[32px] p-8 sm:p-12 text-center max-w-4xl mx-auto border-2 border-hds-sun shadow-md">
                <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white mb-2">
                    Need Something Picked Up Right Now?
                </h3>
                <p class="text-slate-200 text-sm sm:text-base max-w-xl mx-auto mb-6">
                    Our riders are on the road from {{ setting('hours_daily', '9:00 AM – 10:30 PM') }} daily. Tell us what you need and consider it done.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-3.5">
                    <a href="{{ route('home') }}#order" class="hds-btn hds-btn-sun">
                        ⚡ Fill Delivery Slip
                    </a>
                    <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa">
                        💬 Chat on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
