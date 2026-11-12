<x-public-layout>
    <x-slot:title>Contact Us &amp; Operating Hours — {{ setting('site_name', 'HDS Hyderabad') }}</x-slot:title>

    <!-- Header Section (Facebook Sky-Blue Cover Style) -->
    <section class="relative bg-gradient-to-br from-brand-sky via-brand-sky-deep to-sky-700 text-white py-16 lg:py-20 border-b-4 border-brand-yellow overflow-hidden">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 w-72 h-72 rounded-full bg-brand-purple/20 blur-3xl"></div>
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#ffffff_1.2px,transparent_1.2px)] [background-size:20px_20px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center gap-1.5 text-xs uppercase font-extrabold tracking-widest bg-white/20 backdrop-blur-sm border border-white/30 text-white px-3.5 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                        Direct Contact
                    </span>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-4 mb-4 drop-shadow-xs">
                        Contact & Operating Hours
                    </h1>
                    <p class="text-sky-50 text-base sm:text-lg max-w-2xl leading-relaxed">
                        We're always ready to coordinate your pickup and delivery. Call, WhatsApp, or submit your delivery slip directly.
                    </p>
                </div>

                <!-- Friendly Dispatch & Support Illustration Card -->
                <div class="lg:col-span-4 hidden lg:block">
                    <div class="bg-white/95 backdrop-blur-sm rounded-3xl p-5 shadow-2xl border-4 border-brand-yellow/90 text-center">
                        <svg class="w-full h-36 mx-auto" viewBox="0 0 260 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="130" cy="70" r="58" fill="#E0F2FE"/>
                            <!-- Map Route Line -->
                            <path d="M52 100C85 100 95 52 130 52C165 52 175 96 208 96" stroke="#0284C7" stroke-width="4" stroke-dasharray="6 5" stroke-linecap="round"/>
                            <!-- Pickup Pin -->
                            <circle cx="52" cy="100" r="10" fill="#FFC21A" stroke="#D97706" stroke-width="2"/>
                            <!-- Center Dispatch Hub -->
                            <rect x="108" y="34" width="44" height="36" rx="8" fill="#0EA5E9"/>
                            <path d="M122 46H138M122 54H132" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                            <!-- Dropoff Pin -->
                            <path d="M208 68C201 68 196 73.5 196 80.5C196 90 208 102 208 102C208 102 220 90 220 80.5C220 73.5 215 68 208 68Z" fill="#EF4444"/>
                            <circle cx="208" cy="80" r="4.5" fill="#FFFFFF"/>
                        </svg>
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-brand-sky-deep mt-2">
                            Hyderabad Rider Dispatch Desk
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Details & Map Placeholder -->
    <section class="py-16 bg-gradient-to-b from-brand-sky-light to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start mb-16">
                <!-- Contact & Hours Details -->
                <div class="space-y-8">
                    <!-- Operating Hours Block -->
                    <div class="bg-white rounded-3xl p-8 border-2 border-sky-100 shadow-lg shadow-sky-100/40">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-12 h-12 rounded-2xl bg-brand-yellow text-slate-900 flex items-center justify-center text-2xl shadow-xs">
                                🕒
                            </span>
                            <div>
                                <h2 class="font-heading font-extrabold text-xl text-slate-900">Business Schedule</h2>
                                <p class="text-xs text-gray-500">Regular operating hours across Hyderabad</p>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between items-center py-3 border-b border-sky-50">
                                <span class="font-semibold text-gray-700">Saturday — Thursday</span>
                                <span class="font-extrabold text-brand-sky-deep">{{ setting('hours_daily', config('hds.hours.daily')) }}</span>
                            </div>
                            <div class="flex justify-between items-start py-3 border-b border-sky-50">
                                <div>
                                    <span class="font-semibold text-gray-700 block">Friday Hours</span>
                                    <!-- TODO: Client to confirm exact Friday midday prayer break hours -->
                                    <span class="text-xs text-amber-700 italic block mt-0.5">{{ setting('hours_friday_note', config('hds.hours.friday_note')) }}</span>
                                </div>
                                <span class="font-extrabold text-brand-sky-deep text-right">{{ setting('hours_friday', config('hds.hours.friday')) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Reach Block -->
                    <div class="bg-white rounded-3xl p-8 border-2 border-sky-100 shadow-lg shadow-sky-100/40 space-y-6">
                        <h3 class="font-heading font-extrabold text-xl text-slate-900">
                            Get In Touch With Dispatch
                        </h3>

                        <div class="space-y-4">
                            <!-- Phone -->
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone', config('hds.phone'))) }}" class="flex items-center gap-4 p-4 rounded-2xl bg-brand-sky-light hover:bg-brand-yellow-light border-2 border-sky-100 hover:border-brand-yellow transition group">
                                <span class="w-12 h-12 rounded-xl bg-brand-yellow text-slate-900 flex items-center justify-center text-xl shrink-0 shadow-xs">
                                    📞
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-extrabold">Call Rider Dispatch</span>
                                    <span class="font-heading font-extrabold text-lg text-slate-900 group-hover:text-brand-sky-deep transition">{{ setting('phone', config('hds.phone')) }}</span>
                                </div>
                            </a>

                            <!-- WhatsApp -->
                            <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="flex items-center gap-4 p-4 rounded-2xl bg-emerald-50 hover:bg-emerald-100 border-2 border-emerald-200 transition group">
                                <span class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xl shrink-0 shadow-xs">
                                    💬
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-emerald-800 font-extrabold">WhatsApp Direct Message</span>
                                    <span class="font-heading font-extrabold text-lg text-emerald-700 group-hover:underline">+{{ setting('whatsapp', config('hds.whatsapp')) }}</span>
                                </div>
                            </a>

                            <!-- Address -->
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-brand-purple-light border-2 border-brand-purple/25">
                                <span class="w-12 h-12 rounded-xl bg-brand-purple-deep text-white flex items-center justify-center text-xl shrink-0 shadow-xs">
                                    📍
                                </span>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-brand-purple-deep font-extrabold">Headquarters &amp; Service Area</span>
                                    <!-- TODO: Update with exact street address once client confirms official dispatch office -->
                                    <span class="font-semibold text-base text-slate-900">{{ setting('address', config('hds.address')) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Sky-Blue Map Placeholder Box -->
                <div>
                    <!-- TODO: Replace placeholder with interactive Google Maps embed when verified address coordinates are provided -->
                    <div class="bg-gradient-to-br from-brand-sky-deep via-sky-600 to-sky-800 rounded-3xl p-8 sm:p-14 text-center text-white relative overflow-hidden shadow-2xl border-4 border-brand-yellow min-h-[460px] flex flex-col items-center justify-center">
                        <div class="absolute -left-16 -top-16 w-64 h-64 rounded-full bg-white/15 blur-3xl pointer-events-none"></div>
                        <div class="w-20 h-20 rounded-3xl bg-white text-brand-red flex items-center justify-center text-4xl mb-6 shadow-lg">
                            📍
                        </div>
                        <h3 class="font-heading font-extrabold text-2xl sm:text-3xl text-white mb-3">
                            Hyderabad City Map
                        </h3>
                        <p class="text-sky-50 text-sm max-w-sm mb-8 leading-relaxed">
                            {{ setting('coverage_areas', 'Serving Hyderabad city areas including Saddar, Latifabad, Qasimabad, and surrounding neighborhoods.') }}
                        </p>

                        <!-- Map coming soon placeholder box -->
                        <div class="bg-white/20 backdrop-blur-sm border-2 border-dashed border-brand-yellow rounded-2xl px-8 py-5 text-xs font-extrabold tracking-widest uppercase text-brand-yellow shadow-inner">
                            Map Coming Soon — Serving All Hyderabad City
                        </div>

                        <p class="text-xs text-sky-100 mt-6">
                            Base: {{ setting('address', config('hds.address')) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
