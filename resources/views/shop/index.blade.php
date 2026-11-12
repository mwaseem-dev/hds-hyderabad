<x-public-layout>
    <x-slot:title>
        {{ $currentCategory ? $currentCategory->name . ' — Shop Catalog' : 'Shop Catalog — Home Delivery Services Hyderabad' }}
    </x-slot:title>

    <!-- Header Banner Section (Facebook Sky-Blue Cover Style) -->
    <section class="relative bg-gradient-to-br from-brand-sky via-brand-sky-deep to-sky-700 text-white py-14 lg:py-16 border-b-4 border-brand-yellow overflow-hidden">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 w-72 h-72 rounded-full bg-brand-purple/20 blur-3xl"></div>
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#ffffff_1.2px,transparent_1.2px)] [background-size:20px_20px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 text-xs uppercase font-extrabold tracking-widest bg-white/20 backdrop-blur-sm border border-white/30 text-white px-3.5 py-1.5 rounded-full">
                            <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                            Hyderabad Local Delivery Catalog
                        </span>
                        <span class="inline-flex items-center text-[11px] uppercase font-extrabold tracking-wider bg-brand-purple-deep text-white px-3 py-1 rounded-full shadow-xs">
                            Direct WhatsApp Order
                        </span>
                    </div>
                    <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-2 mb-3 drop-shadow-xs">
                        {{ $currentCategory ? $currentCategory->name : 'Browse Products & Essentials' }}
                    </h1>
                    <p class="text-sky-50 text-sm sm:text-base max-w-2xl leading-relaxed">
                        Browse our curated selection of verified goods ready for immediate doorstep delivery across Hyderabad. Direct WhatsApp checkout with cash on delivery.
                    </p>
                </div>

                <!-- Friendly Shopping Bag & Scooter Illustration Card -->
                <div class="lg:col-span-4 hidden lg:block">
                    <div class="bg-white/95 backdrop-blur-sm rounded-3xl p-5 shadow-2xl border-4 border-brand-yellow/90 text-center">
                        <svg class="w-full h-32 mx-auto" viewBox="0 0 260 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="130" cy="65" r="54" fill="#E0F2FE"/>
                            <!-- Shopping Bag Left -->
                            <rect x="64" y="48" width="52" height="58" rx="8" fill="#FFC21A" stroke="#D97706" stroke-width="2"/>
                            <path d="M78 48V38C78 31 102 31 102 38V48" stroke="#0284C7" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="90" cy="76" r="10" fill="#FFFFFF"/>
                            <!-- Gift / Tech Parcel Right -->
                            <rect x="132" y="56" width="60" height="50" rx="8" fill="#8B5CF6" stroke="#7C3AED" stroke-width="2"/>
                            <rect x="158" y="56" width="8" height="50" fill="#FFC21A"/>
                            <rect x="132" y="77" width="60" height="8" fill="#FFC21A"/>
                            <circle cx="188" cy="40" r="7" fill="#EF4444"/>
                            <rect x="34" y="114" width="192" height="5" rx="2.5" fill="#BAE6FD"/>
                        </svg>
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-brand-sky-deep mt-2">
                            Cash on Delivery Across Hyderabad
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Catalog Section -->
    <section class="py-12 lg:py-16 bg-gradient-to-b from-brand-sky-light to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- CATEGORY FILTER TABS -->
            <div class="mb-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs uppercase font-extrabold tracking-wider text-brand-sky-deep">
                        Filter by Category
                    </span>
                    <span class="text-xs font-semibold text-gray-500 bg-white px-3 py-1 rounded-full border border-sky-100">
                        Showing {{ $products->total() }} {{ Str::plural('product', $products->total()) }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-2.5 items-center">
                    <!-- All Products Tab -->
                    <a href="{{ route('shop.index') }}"
                       class="px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider transition-all {{ is_null($currentCategory) ? 'bg-brand-yellow text-slate-900 shadow-md ring-2 ring-brand-yellow/40' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100' }}">
                        All Products
                    </a>

                    <!-- Category Tabs -->
                    @foreach ($categories as $category)
                        <a href="{{ route('shop.category', $category) }}"
                           class="px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider transition-all {{ optional($currentCategory)->id === $category->id ? 'bg-brand-yellow text-slate-900 shadow-md ring-2 ring-brand-yellow/40' : 'bg-white text-slate-700 hover:border-brand-sky border-2 border-sky-100' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- PRODUCT GRID -->
            @if ($products->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center border-2 border-sky-100 max-w-xl mx-auto shadow-lg shadow-sky-100/50 my-8">
                    <div class="w-16 h-16 rounded-2xl bg-brand-yellow-light text-brand-yellow-hover flex items-center justify-center text-3xl mx-auto mb-4">
                        🛍️
                    </div>
                    <h3 class="font-heading font-extrabold text-xl text-slate-900 mb-2">
                        No Products Available in this Category
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        We are currently updating this category. You can browse other categories or submit a custom purchase slip for anything you need across Hyderabad!
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-3">
                        <a href="{{ route('shop.index') }}" class="px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-sky-deep text-white hover:bg-sky-700 transition">
                            View All Products
                        </a>
                        <a href="{{ route('home') }}#order" class="px-5 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover transition">
                            Submit Custom Order Slip
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-12">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <!-- PAGINATION LINKS -->
                @if ($products->hasPages())
                    <div class="bg-white rounded-2xl p-6 border-2 border-sky-100 shadow-xs">
                        {{ $products->links() }}
                    </div>
                @endif
            @endif

            <!-- Custom Order Callout Banner -->
            <div class="mt-14 bg-gradient-to-r from-brand-sky-deep via-sky-600 to-sky-700 rounded-3xl p-8 sm:p-10 border-4 border-brand-yellow text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
                <div class="space-y-2 text-center md:text-left">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-brand-yellow text-slate-900">
                        Custom Purchase Service
                    </span>
                    <h3 class="font-heading font-extrabold text-2xl text-white">
                        Need an item not listed in our catalog?
                    </h3>
                    <p class="text-sm text-sky-50 max-w-xl">
                        Our riders can visit any specific store, bakery, or pharmacy in Hyderabad on your behalf. Fill out a custom dispatch slip or message us on WhatsApp!
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ route('home') }}#order" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-brand-yellow text-slate-900 hover:bg-brand-yellow-hover transition shadow-md">
                        ⚡ Fill Delivery Slip
                    </a>
                    <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-md">
                        💬 WhatsApp Inquiry
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
