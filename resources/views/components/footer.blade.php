<footer class="bg-charcoal text-gray-300 pt-16 pb-8 border-t-4 border-brand-yellow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <!-- Brand Column -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    @if ($logoImage = setting('logo_image'))
                        <img src="{{ asset('storage/' . $logoImage) }}" alt="{{ setting('site_name', 'HDS Hyderabad') }}" class="h-10 w-auto object-contain rounded">
                    @else
                        <div class="w-10 h-10 bg-brand-yellow rounded-lg flex items-center justify-center">
                            <span class="font-heading font-extrabold text-charcoal text-lg">HDS</span>
                        </div>
                    @endif
                    <div>
                        <span class="block font-heading font-bold text-white text-lg">{{ setting('site_name', 'HDS Hyderabad') }}</span>
                        @if ($tagline = setting('site_tagline', 'Home Delivery Services'))
                            <span class="block text-xs uppercase tracking-wider text-gray-400">{{ $tagline }}</span>
                        @endif
                    </div>
                </div>

                @if ($footerAbout = setting('footer_about', "Hyderabad's trusted local delivery service. Ask for anything from any shop, mart, bakery, or pharmacy, or dispatch urgent parcels across town. Our riders deliver straight to your door."))
                    <p class="text-sm text-gray-400 leading-relaxed">
                        {{ $footerAbout }}
                    </p>
                @endif

                <!-- Facebook Page Link -->
                @if ($facebookUrl = setting('facebook_url', config('hds.facebook')))
                    <div>
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-xs font-semibold text-brand-yellow hover:underline">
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
                <h4 class="font-heading font-bold text-white text-base mb-4 tracking-wide">Quick Navigation</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-brand-yellow transition">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-brand-yellow transition">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-brand-yellow transition">Our Delivery Services</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-brand-yellow transition">Shop Catalog</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-yellow transition">Contact & Coverage</a></li>
                    <li><a href="{{ route('home') }}#order" class="text-brand-yellow hover:underline font-semibold">Place an Order Online</a></li>
                </ul>
            </div>

            <!-- Operating Hours Column -->
            @php
                $hoursDaily = setting('hours_daily', config('hds.hours.daily'));
                $hoursFriday = setting('hours_friday', config('hds.hours.friday'));
                $hoursFridayNote = setting('hours_friday_note', config('hds.hours.friday_note'));
            @endphp
            <div>
                <h4 class="font-heading font-bold text-white text-base mb-4 tracking-wide">Operating Hours</h4>
                <div class="bg-charcoal-700/60 rounded-xl p-4 border border-charcoal-700 space-y-3 text-sm">
                    @if ($hoursDaily)
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-gray-400 font-semibold">Saturday — Thursday</span>
                            <span class="block text-white font-medium">{{ $hoursDaily }}</span>
                        </div>
                    @endif
                    @if ($hoursFriday || $hoursFridayNote)
                        <div class="pt-2 border-t border-charcoal-700">
                            <span class="block text-xs uppercase tracking-wider text-brand-yellow font-semibold">Friday Hours</span>
                            @if ($hoursFriday)
                                <span class="block text-white font-medium">{{ $hoursFriday }}</span>
                            @endif
                            @if ($hoursFridayNote)
                                <span class="block text-xs text-gray-400 mt-1 italic">{{ $hoursFridayNote }}</span>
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
                <h4 class="font-heading font-bold text-white text-base tracking-wide">Get In Touch</h4>
                <div class="space-y-3 text-sm">
                    @if ($footerPhone)
                        <div class="flex items-start gap-3">
                            <span class="text-brand-yellow text-lg">📞</span>
                            <div>
                                <span class="block text-xs text-gray-400 uppercase">Call Directly</span>
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $footerPhone) }}" class="text-white hover:text-brand-yellow font-semibold">
                                    {{ $footerPhone }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($footerWhatsApp)
                        <div class="flex items-start gap-3">
                            <span class="text-emerald-400 text-lg">💬</span>
                            <div>
                                <span class="block text-xs text-gray-400 uppercase">WhatsApp Order Desk</span>
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $footerWhatsApp) }}" target="_blank" rel="noopener" class="text-emerald-400 hover:text-emerald-300 font-semibold">
                                    +{{ $footerWhatsApp }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($footerAddress)
                        <div class="flex items-start gap-3">
                            <span class="text-gray-400 text-lg">📍</span>
                            <div>
                                <span class="block text-xs text-gray-400 uppercase">Location</span>
                                <span class="text-white">{{ $footerAddress }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copyright Row -->
        <div class="pt-8 border-t border-charcoal-700 text-xs text-gray-400 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p>{{ setting_rendered('footer_copyright', '© {year} {site_name}. All rights reserved.') }}</p>
            @if ($footerTagline = setting('footer_tagline', 'Fast, local, doorstep convenience across Hyderabad, Sindh.'))
                <p class="text-gray-500">{{ $footerTagline }}</p>
            @endif
        </div>
    </div>
</footer>
