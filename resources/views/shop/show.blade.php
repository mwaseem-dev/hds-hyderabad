<x-public-layout>
    <x-slot:title>{{ $product->name }} — {{ setting('site_name', 'HDS Hyderabad') }} Shop</x-slot:title>

    <!-- Breadcrumb Bar -->
    <div class="bg-white border-b border-hds-line py-3.5">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <nav class="flex items-center text-xs text-hds-muted flex-wrap gap-2 font-semibold">
                <a href="{{ route('home') }}" class="hover:text-hds-red transition">Home</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('shop.index') }}" class="hover:text-hds-red transition">Shop</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('shop.category', $product->category) }}" class="hover:text-hds-red transition font-bold text-hds-ink">
                    {{ $product->category->name }}
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-hds-ink font-bold truncate max-w-xs">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="py-12 sm:py-16 bg-hds-bg">
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6">
            <div class="bg-white rounded-[28px] p-6 sm:p-10 lg:p-12 border-2 border-hds-line shadow-sm mb-14">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">
                    <!-- Left Column: Product Image in Square Frame (1:1) -->
                    <div class="relative rounded-2xl overflow-hidden bg-hds-sky2 border-2 border-hds-line aspect-square flex items-center justify-center">
                        @if ($product->imageUrl())
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <!-- Friendly Branded Square Placeholder -->
                            <div class="flex flex-col items-center justify-center p-8 text-center">
                                <div class="w-24 h-24 rounded-3xl bg-white shadow-xs border border-hds-line flex items-center justify-center text-5xl mb-3">
                                    📦
                                </div>
                                <span class="font-heading font-extrabold text-base text-hds-ink">
                                    {{ $product->name }}
                                </span>
                                <span class="text-xs text-hds-muted font-bold mt-1 uppercase tracking-wider">
                                    Category: {{ $product->category->name }}
                                </span>
                            </div>
                        @endif

                        <!-- Stock Badge Overlay -->
                        <div class="absolute top-4 right-4">
                            @if ($product->in_stock)
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider bg-hds-wa text-white shadow-xs">
                                    In Stock
                                </span>
                            @else
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider bg-white text-hds-red border border-hds-red/40 shadow-xs">
                                    Out of stock
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Right Column: Product Meta & Ordering -->
                    <div class="space-y-6">
                        <!-- Category Tag -->
                        <div>
                            <a href="{{ route('shop.category', $product->category) }}"
                               class="inline-block text-xs uppercase font-extrabold tracking-widest text-hds-navy bg-hds-sky2 px-3.5 py-1.5 rounded-full mb-3 hover:bg-hds-sky transition">
                                {{ $product->category->name }}
                            </a>
                            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-hds-ink leading-tight">
                                {{ $product->name }}
                            </h1>
                        </div>

                        <!-- Price Tag: Navy text on Yellow background (8.5:1 contrast) -->
                        <div class="p-5 rounded-2xl bg-hds-bg border-2 border-hds-line flex items-center justify-between">
                            <div>
                                <span class="block text-xs uppercase tracking-wider text-hds-muted font-extrabold">Price</span>
                                <span class="font-heading font-extrabold text-3xl text-hds-ink">
                                    {{ $product->formattedPrice() }}
                                </span>
                            </div>
                            <span class="text-xs font-extrabold text-hds-navy bg-hds-sun px-3 py-1 rounded-full shadow-xs">
                                Cash on Delivery
                            </span>
                        </div>

                        <!-- Description -->
                        @if ($product->description)
                            <div class="space-y-2">
                                <h3 class="font-heading font-extrabold text-xs uppercase tracking-wider text-hds-muted">
                                    Product Description
                                </h3>
                                <p class="text-hds-ink text-sm leading-relaxed whitespace-pre-line">
                                    {{ $product->description }}
                                </p>
                            </div>
                        @endif

                        <!-- Order Action Block -->
                        <div class="pt-4 border-t border-hds-line space-y-4">
                            @if ($product->in_stock)
                                <div>
                                    <a href="{{ $product->whatsAppUrl() }}" target="_blank" rel="noopener"
                                       class="w-full hds-btn hds-btn-wa text-base py-3.5 px-6 font-bold uppercase tracking-wider shadow-sm flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                        </svg>
                                        <span>Order on WhatsApp</span>
                                    </a>
                                    <p class="text-[11px] text-hds-muted mt-2 text-center">
                                        Clicking opens a prefilled WhatsApp message to our rider coordinator to confirm stock and delivery charge.
                                    </p>
                                </div>
                            @else
                                <div class="bg-red-50 rounded-2xl p-5 text-center border-2 border-hds-red/30">
                                    <span class="font-heading font-extrabold text-base text-hds-red uppercase tracking-wider block mb-1">
                                        Out of stock
                                    </span>
                                    <p class="text-xs text-hds-muted">
                                        This item is currently out of stock. You can message our desk to request an order as soon as fresh inventory arrives.
                                    </p>
                                </div>
                            @endif

                            <!-- Fast Delivery Assurance Notice -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-hds-ink pt-2 font-medium">
                                <div class="flex items-center gap-2.5 p-3 rounded-xl bg-hds-sky2 border border-hds-line">
                                    <span>⏱️</span>
                                    <span class="font-bold">Fast delivery across Hyderabad</span>
                                </div>
                                <div class="flex items-center gap-2.5 p-3 rounded-xl bg-[#fff0c2] border border-hds-sun/40">
                                    <span>🤝</span>
                                    <span class="font-bold text-hds-navy">Pay rider in cash at your door</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RELATED PRODUCTS SECTION -->
            @if ($relatedProducts->isNotEmpty())
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs uppercase font-extrabold tracking-widest text-hds-muted">More in this category</span>
                            <h2 class="font-heading font-extrabold text-2xl text-hds-ink">Related Products</h2>
                        </div>
                        <a href="{{ route('shop.category', $product->category) }}" class="text-xs font-extrabold text-hds-navy hover:text-hds-red transition">
                            View all in {{ $product->category->name }} &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach ($relatedProducts as $related)
                            <x-product-card :product="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
