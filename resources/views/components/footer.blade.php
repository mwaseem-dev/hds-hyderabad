@php
    $footerPhone = setting('phone', config('hds.phone'));
    $footerWhatsApp = setting('whatsapp', config('hds.whatsapp'));
    $footerEmail = setting('email', config('hds.email'));
    $footerAddress = setting('address', config('hds.address'));
    $facebookUrl = setting('facebook_url', config('hds.facebook'));
    $coverageAreas = setting('coverage_areas', 'Serving Hyderabad, Kotri, Jamshoro and Tando Jam');
    $hoursDaily = setting('hours_daily', config('hds.hours.daily'));
    $hoursFriday = setting('hours_friday', config('hds.hours.friday'));
@endphp

<footer class="bg-hds-navy text-[#cfe3f3] pt-14 pb-8 border-t-4 border-hds-sun">
    <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <!-- Brand Column -->
            <div class="space-y-3">
                <div class="flex items-center gap-2 select-none">
                    @if ($logoImage = setting('logo_image'))
                        <img src="{{ asset('storage/' . $logoImage) }}" alt="{{ setting('site_name', 'HDS Hyderabad') }}" class="h-10 w-auto object-contain rounded bg-white p-0.5">
                    @else
                        <span class="font-heading font-extrabold text-3xl sm:text-4xl italic text-[#ff6b73] tracking-tight leading-none">HDSH</span>
                    @endif
                    <div>
                        <span class="block font-heading font-bold text-white text-base">
                            {{ setting('site_name', 'HDS Hyderabad') }}
                        </span>
                        <small class="block font-sans text-xs text-slate-300">
                            {{ setting('site_tagline', 'Home Delivery Services') }}
                        </small>
                    </div>
                </div>

                @if ($footerAbout = setting('footer_about', "Any shop, any amount, to your door. Our local riders purchase, pick up, and deliver across Hyderabad within minutes."))
                    <p class="text-sm text-[#cfe3f3] leading-relaxed">
                        {{ $footerAbout }}
                    </p>
                @endif

                @if ($facebookUrl)
                    <div class="pt-1">
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-hds-sun hover:text-hds-navy text-xs font-bold text-white transition">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            <span>Follow us on Facebook</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Contact Column -->
            <div class="space-y-2.5">
                <h3 class="font-heading font-bold text-white text-lg tracking-wide">Contact</h3>
                <div class="space-y-2 text-sm text-[#cfe3f3]">
                    @if ($footerPhone)
                        <div>
                            <span class="block text-xs uppercase font-bold text-slate-400">Phone Helpline</span>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $footerPhone) }}" class="text-white hover:text-hds-sun font-semibold transition">
                                {{ $footerPhone }}
                            </a>
                        </div>
                    @endif
                    @if ($footerWhatsApp)
                        <div>
                            <span class="block text-xs uppercase font-bold text-slate-400">WhatsApp Desk</span>
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $footerWhatsApp) }}" target="_blank" rel="noopener" class="text-white hover:text-hds-sun font-semibold transition">
                                {{ $footerWhatsApp }} (WhatsApp)
                            </a>
                        </div>
                    @endif
                    @if ($footerEmail)
                        <div>
                            <span class="block text-xs uppercase font-bold text-slate-400">Email</span>
                            <a href="mailto:{{ $footerEmail }}" class="text-white hover:text-hds-sun transition">
                                {{ $footerEmail }}
                            </a>
                        </div>
                    @endif
                    @if ($footerAddress)
                        <div>
                            <span class="block text-xs uppercase font-bold text-slate-400">Base Location</span>
                            <span>{{ $footerAddress }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Operating Hours & Follow Us -->
            <div class="space-y-2.5">
                <h3 class="font-heading font-bold text-white text-lg tracking-wide">Operating Hours</h3>
                <div class="space-y-2 text-sm text-[#cfe3f3]">
                    @if ($hoursDaily)
                        <div>
                            <span class="block text-xs uppercase font-bold text-slate-400">Daily Service</span>
                            <span class="text-white font-semibold">{{ $hoursDaily }}</span>
                        </div>
                    @endif
                    @if ($hoursFriday)
                        <div>
                            <span class="block text-xs uppercase font-bold text-slate-400">Friday Hours</span>
                            <span class="text-white">{{ $hoursFriday }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Areas & Navigation -->
            <div class="space-y-2.5">
                <h3 class="font-heading font-bold text-white text-lg tracking-wide">Coverage Areas</h3>
                <p class="text-sm text-[#cfe3f3] leading-relaxed">
                    {{ $coverageAreas }}
                </p>
                <div class="pt-2">
                    <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider text-xs mb-2">Quick Navigation</h4>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="text-[#cfe3f3] hover:text-hds-sun transition">Shop Catalog</a></li>
                        <li><a href="{{ route('services') }}" class="text-[#cfe3f3] hover:text-hds-sun transition">Delivery Services</a></li>
                        <li><a href="{{ route('about') }}" class="text-[#cfe3f3] hover:text-hds-sun transition">About Our Fleet</a></li>
                        <li><a href="{{ route('contact') }}" class="text-[#cfe3f3] hover:text-hds-sun transition">Hours & Contact Details</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Copyright & Legal Links -->
        <div class="pt-6 border-t border-white/10 text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
                <p>{{ setting_rendered('footer_copyright', '© {year} {site_name}. All rights reserved.') }}</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('privacy') }}" class="hover:text-white underline">Privacy Policy</a>
                <span>&bull;</span>
                <a href="{{ route('terms') }}" class="hover:text-white underline">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
