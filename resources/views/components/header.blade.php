<header x-data="{ mobileOpen: false }" class="bg-white/95 backdrop-blur-sm sticky top-0 z-40 border-b border-cream-border shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if ($logoImage = setting('logo_image'))
                    <img src="{{ asset('storage/' . $logoImage) }}" alt="{{ setting('site_name', 'HDS Hyderabad') }}" class="h-12 w-auto object-contain rounded-lg">
                @else
                    <div class="w-12 h-12 bg-charcoal rounded-xl flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-200">
                        <span class="font-heading font-extrabold text-xl text-brand-yellow tracking-wider">HDS</span>
                    </div>
                @endif
                <div>
                    <span class="block font-heading font-bold text-lg sm:text-xl text-charcoal leading-tight">
                        {{ setting('site_name', 'HDS Hyderabad') }}
                    </span>
                    @if ($tagline = setting('site_tagline', 'Home Delivery Services'))
                        <span class="block text-xs font-semibold uppercase tracking-wider text-teal-accent">
                            {{ $tagline }}
                        </span>
                    @endif
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="font-semibold text-sm transition {{ request()->routeIs('home') ? 'text-teal-accent border-b-2 border-teal-accent pb-1' : 'text-charcoal hover:text-teal-accent' }}">
                    Home
                </a>
                <a href="{{ route('about') }}" class="font-semibold text-sm transition {{ request()->routeIs('about') ? 'text-teal-accent border-b-2 border-teal-accent pb-1' : 'text-charcoal hover:text-teal-accent' }}">
                    About Us
                </a>
                <a href="{{ route('services') }}" class="font-semibold text-sm transition {{ request()->routeIs('services') ? 'text-teal-accent border-b-2 border-teal-accent pb-1' : 'text-charcoal hover:text-teal-accent' }}">
                    Services
                </a>
                <a href="{{ route('shop.index') }}" class="font-semibold text-sm transition {{ request()->routeIs('shop.*') ? 'text-teal-accent border-b-2 border-teal-accent pb-1' : 'text-charcoal hover:text-teal-accent' }}">
                    Shop
                </a>
                <a href="{{ route('contact') }}" class="font-semibold text-sm transition {{ request()->routeIs('contact') ? 'text-teal-accent border-b-2 border-teal-accent pb-1' : 'text-charcoal hover:text-teal-accent' }}">
                    Contact & Hours
                </a>
            </nav>

            <!-- Desktop Right CTA -->
            <div class="hidden md:flex items-center gap-4">
                <a href="{{ route('home') }}#order" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg font-heading font-bold text-sm bg-brand-yellow text-charcoal shadow-sm hover:bg-brand-yellow-hover hover:shadow transition transform active:scale-95">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Order Now
                </a>
            </div>

            <!-- Mobile Hamburger Toggle -->
            <div class="flex md:hidden">
                <button @click="mobileOpen = !mobileOpen" type="button" class="p-2 rounded-lg text-charcoal hover:bg-gray-100 transition focus:outline-none" aria-label="Toggle navigation menu">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileOpen" x-cloak @click.away="mobileOpen = false" class="md:hidden border-b border-cream-border bg-white px-4 pt-3 pb-6 space-y-3 shadow-lg">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md font-semibold text-base {{ request()->routeIs('home') ? 'bg-cream text-teal-accent' : 'text-charcoal hover:bg-gray-50' }}">
            Home
        </a>
        <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md font-semibold text-base {{ request()->routeIs('about') ? 'bg-cream text-teal-accent' : 'text-charcoal hover:bg-gray-50' }}">
            About Us
        </a>
        <a href="{{ route('services') }}" class="block px-3 py-2 rounded-md font-semibold text-base {{ request()->routeIs('services') ? 'bg-cream text-teal-accent' : 'text-charcoal hover:bg-gray-50' }}">
            Services
        </a>
        <a href="{{ route('shop.index') }}" class="block px-3 py-2 rounded-md font-semibold text-base {{ request()->routeIs('shop.*') ? 'bg-cream text-teal-accent' : 'text-charcoal hover:bg-gray-50' }}">
            Shop
        </a>
        <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md font-semibold text-base {{ request()->routeIs('contact') ? 'bg-cream text-teal-accent' : 'text-charcoal hover:bg-gray-50' }}">
            Contact & Hours
        </a>
        <div class="pt-2">
            <a href="{{ route('home') }}#order" @click="mobileOpen = false" class="w-full flex items-center justify-center px-4 py-3 rounded-lg font-heading font-bold text-base bg-brand-yellow text-charcoal shadow-sm">
                ⚡ Order Now (Delivery Slip)
            </a>
        </div>
    </div>
</header>

