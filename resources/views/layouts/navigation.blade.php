<!-- Mobile Drawer Backdrop -->
<div @click="sidebarOpen = false"
     :class="sidebarOpen ? 'opacity-100 pointer-events-auto' : 'opacity-0 pointer-events-none'"
     class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs transition-opacity duration-200 lg:hidden"></div>

<!-- Admin Left Sidebar -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 flex flex-col bg-gradient-to-b from-brand-sky-deep via-sky-700 to-sky-800 text-white border-r-4 border-brand-yellow shadow-xl transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:shadow-md">

    <!-- Brand Header -->
    <div class="flex items-center justify-between px-5 h-16 border-b border-white/15 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-9 h-9 bg-brand-yellow text-slate-900 rounded-xl flex items-center justify-center font-heading font-extrabold text-sm shadow-sm ring-2 ring-white/40 group-hover:scale-105 transition-transform">
                HDS
            </div>
            <div>
                <span class="font-heading font-extrabold text-white text-base tracking-tight block leading-none">
                    Admin Desk
                </span>
                <span class="text-[10px] font-bold uppercase tracking-widest text-sky-200 block mt-1">
                    Hyderabad Delivery
                </span>
            </div>
        </a>

        <button type="button"
                @click="sidebarOpen = false"
                aria-label="Close navigation sidebar"
                class="lg:hidden p-1.5 rounded-lg text-sky-100 hover:text-white hover:bg-white/15 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Primary Vertical Navigation -->
    <nav aria-label="Admin sidebar navigation" class="flex-1 overflow-y-auto px-3.5 py-5 space-y-1.5">
        @php
            $navItems = [
                [
                    'label' => 'Dashboard',
                    'route' => 'admin.dashboard',
                    'active' => request()->routeIs('admin.dashboard'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                ],
                [
                    'label' => 'Orders',
                    'route' => 'admin.orders.index',
                    'active' => request()->routeIs('admin.orders.*'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>',
                ],
                [
                    'label' => 'Services',
                    'route' => 'admin.services.index',
                    'active' => request()->routeIs('admin.services.*'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                ],
                [
                    'label' => 'Categories',
                    'route' => 'admin.categories.index',
                    'active' => request()->routeIs('admin.categories.*'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>',
                ],
                [
                    'label' => 'Products',
                    'route' => 'admin.products.index',
                    'active' => request()->routeIs('admin.products.*'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
                ],
                [
                    'label' => 'Testimonials',
                    'route' => 'admin.testimonials.index',
                    'active' => request()->routeIs('admin.testimonials.*'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>',
                ],
                [
                    'label' => 'Settings',
                    'route' => 'admin.settings.edit',
                    'active' => request()->routeIs('admin.settings.*'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                ],
            ];
        @endphp

        <div class="px-2.5 pb-1.5">
            <span class="text-[10px] font-heading font-extrabold uppercase tracking-widest text-sky-200/80">
                Operations Menu
            </span>
        </div>

        @foreach ($navItems as $item)
            <a href="{{ route($item['route']) }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-heading font-bold transition {{ $item['active'] ? 'bg-brand-yellow text-slate-900 font-extrabold shadow-sm' : 'text-sky-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ $item['active'] ? 'text-slate-900' : 'text-sky-200' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $item['icon'] !!}
                </svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <!-- Bottom Utilities & Account -->
    <div class="mt-auto p-4 border-t border-white/15 space-y-3 bg-sky-900/35 shrink-0">
        <a href="{{ route('home') }}" target="_blank"
           class="w-full inline-flex items-center justify-center gap-2 text-xs font-heading font-extrabold text-slate-900 bg-brand-yellow hover:bg-brand-yellow-hover px-3.5 py-2.5 rounded-xl shadow-xs transition">
            <span>🌐 View Public Site</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
        </a>

        <div class="rounded-xl bg-white/10 border border-white/15 p-3">
            <div class="text-xs font-heading font-extrabold text-white truncate">
                {{ Auth::user()->name }}
            </div>
            <div class="text-[11px] text-sky-200 truncate">
                {{ Auth::user()->email }}
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-2.5">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-1.5 rounded-lg text-xs font-heading font-extrabold text-white bg-brand-red/85 hover:bg-brand-red transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>{{ __('Log Out') }}</span>
                </button>
            </form>
        </div>
    </div>
</aside>
