<x-public-layout>
    <x-slot:title>
        {{ $currentCategory ? $currentCategory->name . ' — Shop Catalog' : 'Shop Catalog — Home Delivery Services Hyderabad' }}
    </x-slot:title>

    <!-- Header Banner Section -->
    <section class="relative bg-gradient-to-b from-[#7fcdf2] via-[#bfe6f9] to-hds-bg text-hds-ink py-12 sm:py-16 border-b border-hds-line overflow-hidden">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="max-w-2xl">
                <span class="inline-block bg-white text-hds-red font-extrabold text-xs px-4 py-1.5 rounded-full shadow-xs mb-3">
                    Hyderabad Local Delivery Catalog
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-hds-ink leading-tight mb-3">
                    {{ $currentCategory ? $currentCategory->name : 'Browse Products & Essentials' }}
                </h1>
                <p class="text-base sm:text-lg text-[#17385a] leading-relaxed mb-4">
                    Browse verified goods ready for immediate doorstep delivery across Hyderabad. Direct WhatsApp checkout with cash on delivery.
                </p>
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                    <span class="inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-xs text-hds-navy px-3 py-1 rounded-full border border-white/60">
                        💵 Cash on Delivery
                    </span>
                    <span class="inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-xs text-hds-navy px-3 py-1 rounded-full border border-white/60">
                        ⚡ Fast Doorstep Dispatch
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Catalog Section -->
    <section class="py-12 sm:py-16 bg-hds-bg">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <!-- CATEGORY FILTER TABS -->
            <div class="mb-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs uppercase font-extrabold tracking-wider text-hds-muted">
                        Filter by Category
                    </span>
                    <span class="text-xs font-semibold text-hds-muted bg-white px-3 py-1 rounded-full border border-hds-line">
                        Showing {{ $products->total() }} {{ Str::plural('product', $products->total()) }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-2.5 items-center">
                    <!-- All Products Tab -->
                    <a href="{{ route('shop.index') }}"
                       class="px-5 py-2.5 rounded-full font-heading font-extrabold text-xs uppercase tracking-wider transition-all {{ is_null($currentCategory) ? 'bg-hds-sun text-hds-navy border-2 border-hds-navy shadow-sm' : 'bg-white text-hds-ink hover:border-hds-navy border-2 border-hds-line' }}">
                        All Products
                    </a>

                    <!-- Category Tabs -->
                    @foreach ($categories as $category)
                        <a href="{{ route('shop.category', $category) }}"
                           class="px-5 py-2.5 rounded-full font-heading font-extrabold text-xs uppercase tracking-wider transition-all {{ optional($currentCategory)->id === $category->id ? 'bg-hds-sun text-hds-navy border-2 border-hds-navy shadow-sm' : 'bg-white text-hds-ink hover:border-hds-navy border-2 border-hds-line' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- PRODUCT GRID -->
            @if ($products->isEmpty())
                <div class="bg-white rounded-[28px] p-12 text-center border-2 border-hds-line max-w-xl mx-auto shadow-xs my-8">
                    <div class="w-16 h-16 rounded-2xl bg-hds-sky2 text-hds-navy flex items-center justify-center text-3xl mx-auto mb-4">
                        🛍️
                    </div>
                    <h2 class="font-heading font-extrabold text-xl text-hds-ink mb-2">
                        No Products Available in this Category
                    </h2>
                    <p class="text-hds-muted text-sm leading-relaxed mb-6">
                        We are currently updating this category. You can browse other categories or submit a custom purchase slip for anything you need across Hyderabad!
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-3">
                        <a href="{{ route('shop.index') }}" class="hds-btn hds-btn-sun">
                            View All Products
                        </a>
                        <a href="{{ route('home') }}#order" class="hds-btn hds-btn-white">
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
                    <div class="bg-white rounded-2xl p-6 border-2 border-hds-line shadow-xs">
                        {{ $products->links() }}
                    </div>
                @endif
            @endif

            <!-- Custom Order Callout Banner -->
            <div class="mt-14 bg-hds-navy text-white rounded-[32px] p-8 sm:p-10 border-2 border-hds-sun flex flex-col md:flex-row items-center justify-between gap-6 shadow-md">
                <div class="space-y-2 text-center md:text-left">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-hds-sun text-hds-navy">
                        Custom Purchase Service
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">
                        Need an item not listed in our catalog?
                    </h2>
                    <p class="text-sm text-slate-200 max-w-xl">
                        Our riders can visit any specific store, bakery, or pharmacy in Hyderabad on your behalf. Fill out a custom dispatch slip or message us on WhatsApp!
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ route('home') }}#order" class="hds-btn hds-btn-sun">
                        ⚡ Fill Delivery Slip
                    </a>
                    <a href="https://wa.me/{{ setting('whatsapp', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="hds-btn hds-btn-wa">
                        💬 WhatsApp Inquiry
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
