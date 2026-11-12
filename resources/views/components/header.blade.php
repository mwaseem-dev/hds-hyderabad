<header x-data="{ mobileOpen: false }" class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b-2 border-brand-sky/30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if ($logoImage = setting('logo_image'))
                    <img src="{{ asset('storage/' . $logoImage) }}" alt="{{ setting('site_name', 'HDS Hyderabad') }}" class="h-12 w-auto object-contain rounded-lg">
                @else
                    <div class="w-12 h-12 bg-gradient-to-br from-brand-sky to-brand-sky-deep rounded-2xl flex items-center justify-center shadow-md ring-2 ring-brand-yellow group-hover:scale-105 transition-transform duration-200">
                        <span class="font-heading font-extrabold text-xl text-brand-yellow tracking-wider">HDS</span>
                    </div>
                @endif
                <div>
                    <span class="block font-heading font-extrabold text-lg sm:text-xl text-slate-900 leading-tight">
                        {{ setting('site_name', 'HDS Hyderabad') }}
                    </span>
                    @if ($tagline = setting('site_tagline', 'Home Delivery Services'))
                        <span class="block text-xs font-bold uppercase tracking-wider text-brand-sky-deep">
                            {{ $tagline }}
                        </span>
                    @endif
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden md:flex items-center gap-7">
                <a href="{{ route('home') }}" class="font-bold text-sm transition {{ request()->routeIs('home') ? 'text-brand-sky-deep border-b-2 border-brand-sky pb-1' : 'text-slate-700 hover:text-brand-sky-deep' }}">
                    Home
                </a>
                <a href="{{ route('about') }}" class="font-bold text-sm transition {{ request()->routeIs('about') ? 'text-brand-sky-deep border-b-2 border-brand-sky pb-1' : 'text-slate-700 hover:text-brand-sky-deep' }}">
                    About Us
                </a>
                <a href="{{ route('services') }}" class="font-bold text-sm transition {{ request()->routeIs('services') ? 'text-brand-sky-deep border-b-2 border-brand-sky pb-1' : 'text-slate-700 hover:text-brand-sky-deep' }}">
                    Services
                </a>
                <a href="{{ route('shop.index') }}" class="font-bold text-sm transition {{ request()->routeIs('shop.*') ? 'text-brand-sky-deep border-b-2 border-brand-sky pb-1' : 'text-slate-700 hover:text-brand-sky-deep' }}">
                    Shop
                </a>
                <a href="{{ route('contact') }}" class="font-bold text-sm transition {{ request()->routeIs('contact') ? 'text-brand-sky-deep border-b-2 border-brand-sky pb-1' : 'text-slate-700 hover:text-brand-sky-deep' }}">
                    Contact & Hours
                </a>
            </nav>

            <!-- Desktop Right CTA -->
            <div class="hidden md:flex items-center gap-4">
                <a href="{{ route('home') }}#order" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl font-heading font-extrabold text-sm bg-brand-yellow text-slate-900 shadow-md hover:bg-brand-yellow-hover hover:-translate-y-0.5 transition-all transform active:scale-95">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Order Now
                </a>
            </div>

            <!-- Mobile Hamburger Toggle -->
            <div class="flex md:hidden">
                <button @click="mobileOpen = !mobileOpen" type="button" class="p-2 rounded-xl text-brand-sky-deep hover:bg-brand-sky-light transition focus:outline-none" aria-label="Toggle navigation menu">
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
    <div x-show="mobileOpen" x-cloak @click.away="mobileOpen = false" class="md:hidden border-b-2 border-brand-sky/30 bg-white px-4 pt-3 pb-6 space-y-2 shadow-lg">
        <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('home') ? 'bg-brand-sky-light text-brand-sky-deep' : 'text-slate-700 hover:bg-sky-50' }}">
            Home
        </a>
        <a href="{{ route('about') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('about') ? 'bg-brand-sky-light text-brand-sky-deep' : 'text-slate-700 hover:bg-sky-50' }}">
            About Us
        </a>
        <a href="{{ route('services') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('services') ? 'bg-brand-sky-light text-brand-sky-deep' : 'text-slate-700 hover:bg-sky-50' }}">
            Services
        </a>
        <a href="{{ route('shop.index') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('shop.*') ? 'bg-brand-sky-light text-brand-sky-deep' : 'text-slate-700 hover:bg-sky-50' }}">
            Shop
        </a>
        <a href="{{ route('contact') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-base {{ request()->routeIs('contact') ? 'bg-brand-sky-light text-brand-sky-deep' : 'text-slate-700 hover:bg-sky-50' }}">
            Contact & Hours
        </a>
        <div class="pt-2">
            <a href="{{ route('home') }}#order" @click="mobileOpen = false" class="w-full flex items-center justify-center px-4 py-3 rounded-xl font-heading font-extrabold text-base bg-brand-yellow text-slate-900 shadow-sm">
                ⚡ Order Now (Delivery Slip)
            </a>
        </div>
    </div>
</header>
