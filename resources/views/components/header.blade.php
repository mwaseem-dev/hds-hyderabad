@php
    $siteWhatsApp = setting('whatsapp', config('hds.whatsapp'));
    $waUrl = $siteWhatsApp
        ? 'https://wa.me/' . preg_replace('/\D+/', '', $siteWhatsApp) . '?text=' . rawurlencode('Hello HDS Hyderabad, I would like to place an order.')
        : route('home') . '#order';
@endphp

<header x-data="{ mobileOpen: false }" class="bg-white sticky top-0 z-30 border-b border-hds-line shadow-xs">
    <div class="max-w-[1180px] mx-auto px-3 sm:px-6">
        <div class="flex items-center justify-between h-16 sm:h-20 gap-2">
            <!-- Brand Logo Mark (Single element 'HDSH' per specification) -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group select-none shrink-0">
                @if ($logoImage = setting('logo_image'))
                    <img src="{{ asset('storage/' . $logoImage) }}" alt="{{ setting('site_name', 'HDS Hyderabad') }}" class="h-9 sm:h-10 w-auto object-contain rounded">
                @else
                    <span class="font-heading font-extrabold text-2xl sm:text-4xl italic text-hds-red tracking-tight leading-none group-hover:scale-105 transition-transform duration-150">HDSH</span>
                @endif
                <div class="leading-tight">
                    <span class="block font-heading font-bold text-xs sm:text-base text-hds-ink">
                        {{ setting('site_name', 'HDS Hyderabad') }}
                    </span>
                    <small class="block font-sans font-semibold text-[9px] sm:text-[11px] text-hds-muted tracking-wide">
                        {{ setting('site_tagline', 'Home Delivery Services') }}
                    </small>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-6 font-bold text-sm text-hds-ink">
                <a href="{{ route('shop.index') }}" class="transition hover:text-hds-red {{ request()->routeIs('shop.*') ? 'text-hds-red' : '' }}">
                    Shop
                </a>
                <a href="{{ route('home') }}#gifts" class="transition hover:text-hds-red">
                    Surprise gifts
                </a>
                <a href="{{ route('home') }}#brands" class="transition hover:text-hds-red">
                    Brands
                </a>
                <a href="{{ route('home') }}#how" class="transition hover:text-hds-red">
                    How it works
                </a>
                <a href="{{ route('services') }}" class="transition hover:text-hds-red {{ request()->routeIs('services') ? 'text-hds-red' : '' }}">
                    Services
                </a>
                <a href="{{ route('about') }}" class="transition hover:text-hds-red {{ request()->routeIs('about') ? 'text-hds-red' : '' }}">
                    About
                </a>
                <a href="{{ route('contact') }}" class="transition hover:text-hds-red {{ request()->routeIs('contact') ? 'text-hds-red' : '' }}">
                    Contact
                </a>
            </nav>

            <!-- Desktop Right CTA Button -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa text-sm py-2.5 px-5">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>WhatsApp Order</span>
                </a>
            </div>

            <!-- Mobile Hamburger Toggle -->
            <div class="flex lg:hidden shrink-0">
                <button @click="mobileOpen = !mobileOpen" type="button" class="p-2 rounded-xl text-hds-ink hover:bg-hds-sky2 transition focus:outline-none focus:ring-2 focus:ring-hds-red" aria-label="Toggle navigation menu">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileOpen" x-cloak @click.away="mobileOpen = false" class="lg:hidden border-b border-hds-line bg-white px-4 pt-3 pb-6 space-y-2 shadow-lg">
        <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('home') ? 'bg-hds-sky2 text-hds-navy' : 'text-hds-ink hover:bg-slate-50' }}">
            Home
        </a>
        <a href="{{ route('shop.index') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('shop.*') ? 'bg-hds-sky2 text-hds-navy' : 'text-hds-ink hover:bg-slate-50' }}">
            Shop
        </a>
        <a href="{{ route('home') }}#gifts" @click="mobileOpen = false" class="block px-3.5 py-2.5 rounded-xl font-bold text-base text-hds-ink hover:bg-slate-50">
            Surprise gifts
        </a>
        <a href="{{ route('home') }}#brands" @click="mobileOpen = false" class="block px-3.5 py-2.5 rounded-xl font-bold text-base text-hds-ink hover:bg-slate-50">
            Brands
        </a>
        <a href="{{ route('home') }}#how" @click="mobileOpen = false" class="block px-3.5 py-2.5 rounded-xl font-bold text-base text-hds-ink hover:bg-slate-50">
            How it works
        </a>
        <a href="{{ route('services') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('services') ? 'bg-hds-sky2 text-hds-navy' : 'text-hds-ink hover:bg-slate-50' }}">
            Services
        </a>
        <a href="{{ route('about') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('about') ? 'bg-hds-sky2 text-hds-navy' : 'text-hds-ink hover:bg-slate-50' }}">
            About
        </a>
        <a href="{{ route('contact') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('contact') ? 'bg-hds-sky2 text-hds-navy' : 'text-hds-ink hover:bg-slate-50' }}">
            Contact & Hours
        </a>
        <div class="pt-2">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="w-full hds-btn hds-btn-wa text-base py-3">
                WhatsApp Order
            </a>
        </div>
    </div>
</header>
