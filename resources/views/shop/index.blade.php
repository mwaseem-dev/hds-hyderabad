<x-public-layout>
    <x-slot:title>
        {{ $currentCategory ? $currentCategory->name . ' — Shop Catalog' : 'Shop Catalog — Home Delivery Services Hyderabad' }}
    </x-slot:title>

    <!-- Header Banner Section -->
    <section class="bg-charcoal text-white py-14 lg:py-16 border-b-4 border-brand-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs uppercase font-extrabold tracking-widest text-brand-yellow">
                Hyderabad Local Delivery Catalog
            </span>
            <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white mt-2 mb-3">
                {{ $currentCategory ? $currentCategory->name : 'Browse Products & Essentials' }}
            </h1>
            <p class="text-gray-300 text-sm sm:text-base max-w-2xl leading-relaxed">
                Browse our curated selection of verified goods ready for immediate doorstep delivery across Hyderabad. Direct WhatsApp checkout with cash on delivery.
            </p>
        </div>
    </section>

    <!-- Main Catalog Section -->
    <section class="py-12 lg:py-16 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- CATEGORY FILTER TABS -->
            <div class="mb-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs uppercase font-bold tracking-wider text-gray-500">
                        Filter by Category
                    </span>
                    <span class="text-xs text-gray-400">
                        Showing {{ $products->total() }} {{ Str::plural('product', $products->total()) }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-2.5 items-center">
                    <!-- All Products Tab -->
                    <a href="{{ route('shop.index') }}"
                       class="px-5 py-2.5 rounded-xl font-heading font-bold text-xs uppercase tracking-wider transition-all {{ is_null($currentCategory) ? 'bg-brand-yellow text-charcoal shadow-sm' : 'bg-white text-gray-700 hover:bg-white/80 border border-cream-border' }}">
                        All Products
                    </a>

                    <!-- Category Tabs -->
                    @foreach ($categories as $category)
                        <a href="{{ route('shop.category', $category) }}"
                           class="px-5 py-2.5 rounded-xl font-heading font-bold text-xs uppercase tracking-wider transition-all {{ optional($currentCategory)->id === $category->id ? 'bg-brand-yellow text-charcoal shadow-sm' : 'bg-white text-gray-700 hover:bg-white/80 border border-cream-border' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- PRODUCT GRID -->
            @if ($products->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center border border-cream-border max-w-xl mx-auto shadow-xs my-8">
                    <div class="w-16 h-16 rounded-2xl bg-amber-50 text-brand-yellow flex items-center justify-center text-3xl mx-auto mb-4">
                        🛍️
                    </div>
                    <h3 class="font-heading font-bold text-xl text-charcoal mb-2">
                        No Products Available in this Category
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        We are currently updating this category. You can browse other categories or submit a custom purchase slip for anything you need across Hyderabad!
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-3">
                        <a href="{{ route('shop.index') }}" class="px-5 py-2.5 rounded-xl font-heading font-bold text-xs uppercase tracking-wider bg-charcoal text-white hover:bg-charcoal-700 transition">
                            View All Products
                        </a>
                        <a href="{{ route('home') }}#order" class="px-5 py-2.5 rounded-xl font-heading font-bold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover transition">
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
                    <div class="bg-white rounded-2xl p-6 border border-cream-border shadow-xs">
                        {{ $products->links() }}
                    </div>
                @endif
            @endif

            <!-- Custom Order Callout Banner -->
            <div class="mt-14 bg-charcoal rounded-3xl p-8 sm:p-10 border border-charcoal-700 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-md">
                <div class="space-y-2 text-center md:text-left">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-brand-yellow text-charcoal">
                        Custom Purchase Service
                    </span>
                    <h3 class="font-heading font-bold text-2xl text-white">
                        Need an item not listed in our catalog?
                    </h3>
                    <p class="text-sm text-gray-300 max-w-xl">
                        Our riders can visit any specific store, bakery, or pharmacy in Hyderabad on your behalf. Fill out a custom dispatch slip or message us on WhatsApp!
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ route('home') }}#order" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-heading font-bold text-xs uppercase tracking-wider bg-brand-yellow text-charcoal hover:bg-brand-yellow-hover transition shadow-sm">
                        ⚡ Fill Delivery Slip
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('hds.whatsapp')) }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-heading font-bold text-xs uppercase tracking-wider bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-sm">
                        💬 WhatsApp Inquiry
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>

