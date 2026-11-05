<nav x-data="{ open: false }" class="bg-charcoal text-white border-b-2 border-brand-yellow">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                        <div class="w-9 h-9 bg-brand-yellow text-charcoal rounded-lg flex items-center justify-center font-heading font-extrabold text-base">
                            HDS
                        </div>
                        <span class="font-heading font-bold text-white text-base hidden sm:inline">Admin Desk</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'border-brand-yellow text-brand-yellow' : 'border-transparent text-gray-300 hover:text-white hover:border-gray-400' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.orders.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('admin.orders.*') ? 'border-brand-yellow text-brand-yellow' : 'border-transparent text-gray-300 hover:text-white hover:border-gray-400' }}">
                        Orders
                    </a>
                    <a href="{{ route('admin.services.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('admin.services.*') ? 'border-brand-yellow text-brand-yellow' : 'border-transparent text-gray-300 hover:text-white hover:border-gray-400' }}">
                        Services
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('admin.categories.*') ? 'border-brand-yellow text-brand-yellow' : 'border-transparent text-gray-300 hover:text-white hover:border-gray-400' }}">
                        Categories
                    </a>
                    <a href="{{ route('admin.products.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('admin.products.*') ? 'border-brand-yellow text-brand-yellow' : 'border-transparent text-gray-300 hover:text-white hover:border-gray-400' }}">
                        Products
                    </a>
                    <a href="{{ route('admin.testimonials.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('admin.testimonials.*') ? 'border-brand-yellow text-brand-yellow' : 'border-transparent text-gray-300 hover:text-white hover:border-gray-400' }}">
                        Testimonials
                    </a>
                    <a href="{{ route('admin.settings.edit') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('admin.settings.*') ? 'border-brand-yellow text-brand-yellow' : 'border-transparent text-gray-300 hover:text-white hover:border-gray-400' }}">
                        Settings
                    </a>
                </div>
            </div>

            <!-- Right Side: View Public Site + User Info -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-brand-yellow hover:underline bg-charcoal-700 px-3 py-1.5 rounded-lg border border-charcoal-700">
                    <span>🌐 View Public Site</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-charcoal-700 text-sm leading-4 font-semibold rounded-lg text-gray-200 bg-charcoal-700 hover:text-white hover:bg-charcoal-700/80 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs text-gray-500 border-b border-gray-100">
                            Signed in as <strong class="text-gray-800">{{ Auth::user()->email }}</strong>
                        </div>

                        <!-- Authentication Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-rose-600 font-semibold hover:bg-rose-50">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-charcoal-700 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-charcoal-900 border-t border-charcoal-700 px-4 pt-2 pb-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-brand-yellow text-charcoal' : 'text-gray-300 hover:bg-charcoal-700' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('admin.orders.*') ? 'bg-brand-yellow text-charcoal' : 'text-gray-300 hover:bg-charcoal-700' }}">
            Orders
        </a>
        <a href="{{ route('admin.services.index') }}" class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('admin.services.*') ? 'bg-brand-yellow text-charcoal' : 'text-gray-300 hover:bg-charcoal-700' }}">
            Services
        </a>
        <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('admin.categories.*') ? 'bg-brand-yellow text-charcoal' : 'text-gray-300 hover:bg-charcoal-700' }}">
            Categories
        </a>
        <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('admin.products.*') ? 'bg-brand-yellow text-charcoal' : 'text-gray-300 hover:bg-charcoal-700' }}">
            Products
        </a>
        <a href="{{ route('admin.testimonials.index') }}" class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('admin.testimonials.*') ? 'bg-brand-yellow text-charcoal' : 'text-gray-300 hover:bg-charcoal-700' }}">
            Testimonials
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('admin.settings.*') ? 'bg-brand-yellow text-charcoal' : 'text-gray-300 hover:bg-charcoal-700' }}">
            Settings
        </a>
        <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2 rounded-md text-base font-semibold text-brand-yellow">
            🌐 View Public Site
        </a>

        <!-- Responsive Logout -->
        <div class="pt-4 border-t border-charcoal-700">
            <div class="px-3 mb-2 text-xs text-gray-400">
                Logged in: {{ Auth::user()->name }} ({{ Auth::user()->email }})
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-base font-semibold text-rose-400 hover:bg-charcoal-700">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>
