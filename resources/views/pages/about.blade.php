<x-public-layout>
    <x-slot:title>About Us — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section -->
    <section class="bg-charcoal text-white py-16 border-b-4 border-brand-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs uppercase font-extrabold tracking-widest text-brand-yellow">
                Our Story & Mission
            </span>
            <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-2 mb-4">
                {{ setting('about_headline', 'About HDS Hyderabad') }}
            </h1>
            <p class="text-gray-300 text-base sm:text-lg max-w-2xl leading-relaxed">
                {{ setting('about_subheadline', 'Connecting Hyderabad residents with any shop, bakery, supermarket, or pharmacy across the city through trusted, rapid, on-demand doorstep delivery.') }}
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-16 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                <!-- Story Text -->
                <div class="space-y-6 text-gray-700 leading-relaxed text-base">
                    <h2 class="font-heading font-bold text-2xl text-charcoal">
                        {{ setting('about_story_title', "Built for Hyderabad's Daily Life") }}
                    </h2>
                    <!-- TODO: Client to provide official company history and founder statement -->
                    <div class="space-y-4">
                        {!! nl2br(e(setting('about_story_body', "Home Delivery Services Hyderabad (HDS) was founded with a straightforward goal: make city living simpler and stress-free. Whether you are at work and need lunch delivered, stuck at home taking care of a family member needing medicine, or a shop owner needing to send goods across town, our local delivery team is at your command.\n\nUnlike traditional courier companies that take 24–48 hours, we focus on immediate, intra-city runs. We visit the exact shop you specify, buy or pick up your items, keep the original bill, and bring everything right to your door."))) !!}
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('home') }}#order" class="inline-flex items-center px-6 py-3 rounded-xl font-heading font-bold text-sm bg-brand-yellow text-charcoal shadow-sm hover:bg-brand-yellow-hover transition">
                            ⚡ Place an Order Now
                        </a>
                    </div>
                </div>

                <!-- Values / Highlights Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @if (setting('about_promise_1_title') || setting('about_promise_1_desc'))
                        <div class="bg-white p-6 rounded-2xl border border-cream-border shadow-xs">
                            <span class="text-3xl mb-3 block">⏱️</span>
                            <h3 class="font-heading font-bold text-lg text-charcoal mb-2">{{ setting('about_promise_1_title', 'Same-Day Speed') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_1_desc', 'Most city runs completed within 30 to 60 minutes from shop confirmation.') }}</p>
                        </div>
                    @endif

                    @if (setting('about_promise_2_title') || setting('about_promise_2_desc'))
                        <div class="bg-white p-6 rounded-2xl border border-cream-border shadow-xs">
                            <span class="text-3xl mb-3 block">🧾</span>
                            <h3 class="font-heading font-bold text-lg text-charcoal mb-2">{{ setting('about_promise_2_title', 'Original Receipts') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_2_desc', 'Complete transparency: riders provide original shop invoices with zero hidden item markups.') }}</p>
                        </div>
                    @endif

                    @if (setting('about_promise_3_title') || setting('about_promise_3_desc'))
                        <div class="bg-white p-6 rounded-2xl border border-cream-border shadow-xs">
                            <span class="text-3xl mb-3 block">📍</span>
                            <h3 class="font-heading font-bold text-lg text-charcoal mb-2">{{ setting('about_promise_3_title', 'City-Wide Coverage') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_3_desc', 'Active across Latifabad, Qasimabad, Saddar, Auto Bhan, Thandi Sarak, and surrounding areas.') }}</p>
                        </div>
                    @endif

                    @if (setting('about_promise_4_title') || setting('about_promise_4_desc'))
                        <div class="bg-white p-6 rounded-2xl border border-cream-border shadow-xs">
                            <span class="text-3xl mb-3 block">🤝</span>
                            <h3 class="font-heading font-bold text-lg text-charcoal mb-2">{{ setting('about_promise_4_title', 'Cash on Delivery') }}</h3>
                            <p class="text-sm text-gray-600">{{ setting('about_promise_4_desc', 'Pay safely upon handover once you have inspected your items.') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Call to action block -->
            <div class="bg-charcoal text-white rounded-3xl p-8 sm:p-12 text-center max-w-4xl mx-auto border border-charcoal-700">
                <h3 class="font-heading font-extrabold text-2xl sm:text-3xl mb-3">
                    Need Something Picked Up Right Now?
                </h3>
                <p class="text-gray-300 text-sm sm:text-base max-w-xl mx-auto mb-6">
                    Our riders are on the road from {{ setting('hours_daily', '9:00 AM – 10:30 PM') }} daily. Tell us what you need and consider it done.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('home') }}#order" class="px-8 py-3.5 rounded-xl font-heading font-bold bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover transition">
                        Fill Delivery Slip
                    </a>
                    <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="px-8 py-3.5 rounded-xl font-heading font-bold bg-charcoal-700 text-white hover:bg-charcoal-700/80 border border-charcoal-700 transition">
                        Chat on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>

