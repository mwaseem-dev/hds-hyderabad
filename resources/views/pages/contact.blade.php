<x-public-layout>
    <x-slot:title>Contact Us & Operating Hours — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section -->
    <section class="bg-charcoal text-white py-16 border-b-4 border-brand-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs uppercase font-extrabold tracking-widest text-brand-yellow">
                Direct Contact
            </span>
            <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-2 mb-4">
                Contact & Operating Hours
            </h1>
            <p class="text-gray-300 text-base sm:text-lg max-w-2xl leading-relaxed">
                We're always ready to coordinate your pickup and delivery. Call, WhatsApp, or submit your delivery slip directly.
            </p>
        </div>
    </section>

    <!-- Contact Details & Map Placeholder -->
    <section class="py-16 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start mb-16">
                <!-- Contact & Hours Details -->
                <div class="space-y-8">
                    <!-- Operating Hours Block -->
                    <div class="bg-white rounded-3xl p-8 border border-cream-border shadow-xs">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-12 h-12 rounded-xl bg-brand-yellow-light text-brand-yellow-hover flex items-center justify-center text-2xl">
                                🕒
                            </span>
                            <div>
                                <h2 class="font-heading font-bold text-xl text-charcoal">Business Schedule</h2>
                                <p class="text-xs text-gray-500">Regular operating hours across Hyderabad</p>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                <span class="font-semibold text-gray-700">Saturday — Thursday</span>
                                <span class="font-bold text-teal-accent">{{ setting('hours_daily', config('hds.hours.daily')) }}</span>
                            </div>
                            <div class="flex justify-between items-start py-3 border-b border-gray-100">
                                <div>
                                    <span class="font-semibold text-gray-700 block">Friday Hours</span>
                                    <!-- TODO: Client to confirm exact Friday midday prayer break hours -->
                                    <span class="text-xs text-amber-700 italic block mt-0.5">{{ setting('hours_friday_note', config('hds.hours.friday_note')) }}</span>
                                </div>
                                <span class="font-bold text-teal-accent text-right">{{ setting('hours_friday', config('hds.hours.friday')) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Reach Block -->
                    <div class="bg-white rounded-3xl p-8 border border-cream-border shadow-xs space-y-6">
                        <h3 class="font-heading font-bold text-xl text-charcoal">
                            Get In Touch With Dispatch
                        </h3>

                        <div class="space-y-4">
                            <!-- Phone -->
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone', config('hds.phone'))) }}" class="flex items-center gap-4 p-4 rounded-2xl bg-cream hover:bg-brand-yellow-light border border-cream-border transition group">
                                <span class="w-12 h-12 rounded-xl bg-brand-yellow text-charcoal flex items-center justify-center text-xl shrink-0">
                                    📞
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-gray-500 font-bold">Call Rider Dispatch</span>
                                    <span class="font-heading font-bold text-lg text-charcoal group-hover:text-teal-accent transition">{{ setting('phone', config('hds.phone')) }}</span>
                                </div>
                            </a>

                            <!-- WhatsApp -->
                            <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="flex items-center gap-4 p-4 rounded-2xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition group">
                                <span class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xl shrink-0">
                                    💬
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-emerald-800 font-bold">WhatsApp Direct Message</span>
                                    <span class="font-heading font-bold text-lg text-emerald-700 group-hover:underline">+{{ setting('whatsapp', config('hds.whatsapp')) }}</span>
                                </div>
                            </a>

                            <!-- Address -->
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-cream border border-cream-border">
                                <span class="w-12 h-12 rounded-xl bg-teal-accent text-white flex items-center justify-center text-xl shrink-0">
                                    📍
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-gray-500 font-bold">Headquarters & Service Area</span>
                                    <!-- TODO: Update with exact street address once client confirms official dispatch office -->
                                    <span class="font-medium text-base text-charcoal">{{ setting('address', config('hds.address')) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Map Placeholder Box per User Instruction -->
                <div>
                    <!-- TODO: Replace placeholder with interactive Google Maps embed when verified address coordinates are provided -->
                    <div class="bg-charcoal rounded-3xl p-8 sm:p-14 text-center text-white relative overflow-hidden shadow-xl border border-charcoal-700 min-h-[460px] flex flex-col items-center justify-center">
                        <div class="w-20 h-20 rounded-3xl bg-charcoal-700 text-brand-yellow flex items-center justify-center text-4xl mb-6 shadow-inner">
                            📍
                        </div>
                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white mb-3">
                            Hyderabad City Map
                        </h3>
                        <p class="text-gray-300 text-sm max-w-sm mb-8 leading-relaxed">
                            {{ setting('coverage_areas', 'Serving Hyderabad city areas including Saddar, Latifabad, Qasimabad, and surrounding neighborhoods.') }}
                        </p>

                        <!-- Map coming soon placeholder box -->
                        <div class="bg-charcoal-700/80 border-2 border-dashed border-gray-500 rounded-2xl px-8 py-5 text-xs font-bold tracking-widest uppercase text-brand-yellow shadow-inner">
                            Map Coming Soon — Serving All Hyderabad City
                        </div>

                        <p class="text-xs text-gray-400 mt-6">
                            Base: {{ setting('address', config('hds.address')) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>

