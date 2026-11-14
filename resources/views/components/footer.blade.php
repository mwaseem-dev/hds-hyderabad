<footer class="relative bg-gradient-to-b from-brand-sky-deep to-sky-900 text-sky-50 pt-16 pb-8 border-t-4 border-brand-yellow overflow-hidden">
    <!-- Subtle Sky Decorative Clouds & Delivery Horizon -->
    <div class="absolute inset-0 pointer-events-none opacity-10">
        <div class="absolute -top-10 -right-10 w-72 h-72 rounded-full bg-brand-sky blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-40 rounded-full bg-brand-purple blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <!-- Brand Column -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    @if ($logoImage = setting('logo_image'))
                        <img src="{{ asset('storage/' . $logoImage) }}" alt="{{ setting('site_name', 'HDS Hyderabad') }}" class="h-10 w-auto object-contain rounded bg-white p-0.5">
                    @else
                        <div class="w-11 h-11 bg-brand-yellow rounded-xl flex items-center justify-center shadow-md ring-2 ring-white/40">
                            <span class="font-heading font-extrabold text-slate-900 text-lg">HDS</span>
                        </div>
                    @endif
                    <div>
                        <span class="block font-heading font-extrabold text-white text-lg">{{ setting('site_name', 'HDS Hyderabad') }}</span>
                        @if ($tagline = setting('site_tagline', 'Home Delivery Services'))
                            <span class="block text-xs uppercase tracking-wider text-brand-yellow font-bold">{{ $tagline }}</span>
                        @endif
                    </div>
                </div>

                @if ($footerAbout = setting('footer_about', "Hyderabad's trusted local delivery service. Ask for anything from any shop, mart, bakery, or pharmacy, or dispatch urgent parcels across town. Our riders deliver straight to your door."))
                    <p class="text-sm text-sky-100 leading-relaxed">
                        {{ $footerAbout }}
                    </p>
                @endif

                <!-- Facebook Page Link -->
                @if ($facebookUrl = setting('facebook_url', config('hds.facebook')))
                    <div>
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 hover:bg-brand-yellow hover:text-slate-900 border border-white/25 text-xs font-bold text-white transition shadow-xs">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            Follow Us on Facebook
                        </a>
                    </div>
                @endif
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-heading font-extrabold text-brand-yellow text-base mb-4 tracking-wide uppercase text-xs">Quick Navigation</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="text-sky-100 hover:text-brand-yellow transition font-medium">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-sky-100 hover:text-brand-yellow transition font-medium">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="text-sky-100 hover:text-brand-yellow transition font-medium">Our Delivery Services</a></li>
                    <li><a href="{{ route('shop.index') }}" class="text-sky-100 hover:text-brand-yellow transition font-medium">Shop Catalog</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sky-100 hover:text-brand-yellow transition font-medium">Contact & Coverage</a></li>
                    <li><a href="{{ route('home') }}#order" class="inline-flex items-center gap-1 text-brand-yellow hover:underline font-bold">⚡ Place an Order Online</a></li>
                </ul>
            </div>

            <!-- Operating Hours Column -->
            @php
                $hoursDaily = setting('hours_daily', config('hds.hours.daily'));
                $hoursFriday = setting('hours_friday', config('hds.hours.friday'));
                $hoursFridayNote = setting('hours_friday_note', config('hds.hours.friday_note'));
            @endphp
            <div>
                <h4 class="font-heading font-extrabold text-brand-yellow text-base mb-4 tracking-wide uppercase text-xs">Operating Hours</h4>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20 space-y-3 text-sm">
                    @if ($hoursDaily)
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-sky-200 font-bold">Saturday — Thursday</span>
                            <span class="block text-white font-semibold">{{ $hoursDaily }}</span>
                        </div>
                    @endif
                    @if ($hoursFriday || $hoursFridayNote)
                        <div class="pt-2 border-t border-white/15">
                            <span class="block text-xs uppercase tracking-wider text-brand-yellow font-bold">Friday Hours</span>
                            @if ($hoursFriday)
                                <span class="block text-white font-semibold">{{ $hoursFriday }}</span>
                            @endif
                            @if ($hoursFridayNote)
                                <span class="block text-xs text-sky-100 mt-1 italic">{{ $hoursFridayNote }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Direct Contact Column -->
            @php
                $footerPhone = setting('phone', config('hds.phone'));
                $footerWhatsApp = setting('whatsapp', config('hds.whatsapp'));
                $footerAddress = setting('address', config('hds.address'));
            @endphp
            <div class="space-y-4">
                <h4 class="font-heading font-extrabold text-brand-yellow text-base tracking-wide uppercase text-xs">Get In Touch</h4>
                <div class="space-y-3 text-sm">
                    @if ($footerPhone)
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-brand-yellow text-slate-900 flex items-center justify-center text-sm shrink-0 shadow-xs">📞</span>
                            <div>
                                <span class="block text-xs text-sky-200 uppercase font-bold">Call Directly</span>
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $footerPhone) }}" class="text-white hover:text-brand-yellow font-bold">
                                    {{ $footerPhone }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($footerWhatsApp)
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-sm shrink-0 shadow-xs">💬</span>
                            <div>
                                <span class="block text-xs text-sky-200 uppercase font-bold">WhatsApp Order Desk</span>
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $footerWhatsApp) }}" target="_blank" rel="noopener" class="text-emerald-200 hover:text-white font-bold">
                                    +{{ $footerWhatsApp }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($footerAddress)
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-white/15 text-brand-red flex items-center justify-center text-sm shrink-0">📍</span>
                            <div>
                                <span class="block text-xs text-sky-200 uppercase font-bold">Location</span>
                                <span class="text-white">{{ $footerAddress }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copyright Row -->
        <div class="pt-8 border-t border-white/15 text-xs text-sky-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 text-center sm:text-left">
                <p>{{ setting_rendered('footer_copyright', '© {year} {site_name}. All rights reserved.') }}</p>
                <div class="flex items-center gap-3 text-sky-200">
                    <a href="{{ route('privacy') }}" class="hover:text-brand-yellow underline">Privacy Policy</a>
                    <span>&bull;</span>
                    <a href="{{ route('terms') }}" class="hover:text-brand-yellow underline">Terms of Service</a>
                </div>
            </div>
            @if ($footerTagline = setting('footer_tagline', 'Fast, local, doorstep convenience across Hyderabad, Sindh.'))
                <p class="text-sky-200">{{ $footerTagline }}</p>
            @endif
        </div>
    </div>
</footer>
