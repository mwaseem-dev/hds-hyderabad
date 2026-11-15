<x-public-layout>
    <x-slot:title>Contact Us &amp; Operating Hours — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section -->
    <section class="relative bg-gradient-to-b from-[#7fcdf2] via-[#bfe6f9] to-hds-bg text-hds-ink py-12 sm:py-16 border-b border-hds-line overflow-hidden">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="max-w-2xl">
                <span class="inline-block bg-white text-hds-red font-extrabold text-xs px-4 py-1.5 rounded-full shadow-xs mb-3">
                    Direct Contact
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-hds-ink leading-tight mb-3">
                    Contact &amp; Operating Hours
                </h1>
                <p class="text-base sm:text-lg text-[#17385a] leading-relaxed">
                    We're always ready to coordinate your pickup and delivery. Call, WhatsApp, or submit your delivery slip directly.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Details & Map Placeholder -->
    <section class="py-12 sm:py-16 bg-hds-bg">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-12">
                <!-- Contact & Hours Details -->
                <div class="lg:col-span-7 space-y-8">
                    <!-- Operating Hours Block -->
                    <div class="bg-white rounded-[28px] p-8 border-2 border-hds-line shadow-xs">
                        <div class="flex items-center gap-3.5 mb-6">
                            <span class="w-12 h-12 rounded-2xl bg-[#fff0c2] text-hds-navy flex items-center justify-center text-2xl shadow-xs">
                                🕒
                            </span>
                            <div>
                                <h2 class="font-heading font-extrabold text-xl text-hds-ink">Business Schedule</h2>
                                <p class="text-xs text-hds-muted">Regular operating hours across Hyderabad</p>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between items-center py-3 border-b border-hds-line">
                                <span class="font-semibold text-hds-ink">Saturday — Thursday</span>
                                <span class="font-extrabold text-hds-navy">{{ setting('hours_daily', config('hds.hours.daily')) }}</span>
                            </div>
                            <div class="flex justify-between items-start py-3 border-b border-hds-line">
                                <div>
                                    <span class="font-semibold text-hds-ink block">Friday Hours</span>
                                    <span class="text-xs text-amber-700 italic block mt-0.5">{{ setting('hours_friday_note', config('hds.hours.friday_note')) }}</span>
                                </div>
                                <span class="font-extrabold text-hds-navy text-right">{{ setting('hours_friday', config('hds.hours.friday')) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Reach Block -->
                    <div class="bg-white rounded-[28px] p-8 border-2 border-hds-line shadow-xs space-y-6">
                        <h3 class="font-heading font-extrabold text-xl text-hds-ink">
                            Get In Touch With Dispatch
                        </h3>

                        <div class="space-y-4">
                            <!-- Phone -->
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone', config('hds.phone'))) }}" class="flex items-center gap-4 p-4 rounded-2xl bg-hds-bg hover:bg-[#fff0c2] border-2 border-hds-line hover:border-hds-sun transition group">
                                <span class="w-12 h-12 rounded-xl bg-hds-sun text-hds-navy flex items-center justify-center text-xl shrink-0 shadow-xs">
                                    📞
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-hds-muted font-extrabold">Call Rider Dispatch</span>
                                    <span class="font-heading font-extrabold text-lg text-hds-ink group-hover:text-hds-navy transition">{{ setting('phone', config('hds.phone')) }}</span>
                                </div>
                            </a>

                            <!-- WhatsApp -->
                            <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="flex items-center gap-4 p-4 rounded-2xl bg-emerald-50 hover:bg-emerald-100 border-2 border-emerald-200 transition group">
                                <span class="w-12 h-12 rounded-xl bg-[#14773d] text-white flex items-center justify-center text-xl shrink-0 shadow-xs">
                                    💬
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-emerald-900 font-extrabold">WhatsApp Direct Message</span>
                                    <span class="font-heading font-extrabold text-lg text-emerald-800 group-hover:underline">+{{ setting('whatsapp', config('hds.whatsapp')) }}</span>
                                </div>
                            </a>

                            <!-- Address -->
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-hds-bg border-2 border-hds-line">
                                <span class="w-12 h-12 rounded-xl bg-hds-sky2 text-hds-navy flex items-center justify-center text-xl shrink-0 shadow-xs">
                                    📍
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-hds-muted font-extrabold">Headquarters &amp; Service Area</span>
                                    <span class="font-semibold text-base text-hds-ink">{{ setting('address', config('hds.address')) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Map Container Box -->
                <div class="lg:col-span-5">
                    <div class="bg-hds-navy text-white rounded-[32px] p-8 sm:p-12 text-center relative overflow-hidden shadow-md border-2 border-hds-sun min-h-[460px] flex flex-col items-center justify-center">
                        <div class="w-20 h-20 rounded-3xl bg-white text-hds-red flex items-center justify-center text-4xl mb-6 shadow-sm">
                            📍
                        </div>
                        <h3 class="font-heading font-extrabold text-2xl text-white mb-2">
                            Hyderabad City Map
                        </h3>
                        <p class="text-slate-200 text-sm max-w-sm mb-8 leading-relaxed">
                            {{ setting('coverage_areas', 'Serving Hyderabad city areas including Saddar, Latifabad, Qasimabad, and surrounding neighborhoods.') }}
                        </p>

                        <!-- Map coming soon placeholder box -->
                        <div class="bg-white/10 backdrop-blur-xs border-2 border-dashed border-hds-sun rounded-2xl px-6 py-4 text-xs font-extrabold tracking-widest uppercase text-hds-sun shadow-inner">
                            Map Coming Soon — Serving All Hyderabad City
                        </div>

                        <p class="text-xs text-slate-300 mt-6">
                            Pickups from any store, mart, or address with direct doorstep handover.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
