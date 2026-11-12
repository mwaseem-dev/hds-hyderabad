<x-public-layout>
    <x-slot:title>{{ $product->name }} — {{ setting('site_name', 'HDS Hyderabad') }} Shop</x-slot:title>

    <!-- Breadcrumb Bar -->
    <div class="bg-white border-b border-sky-100 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center text-xs text-gray-500 flex-wrap gap-2 font-medium">
                <a href="{{ route('home') }}" class="hover:text-brand-sky-deep transition">Home</a>
                <span class="text-sky-300">/</span>
                <a href="{{ route('shop.index') }}" class="hover:text-brand-sky-deep transition">Shop</a>
                <span class="text-sky-300">/</span>
                <a href="{{ route('shop.category', $product->category) }}" class="hover:text-brand-sky-deep transition font-bold text-brand-sky-deep">
                    {{ $product->category->name }}
                </a>
                <span class="text-sky-300">/</span>
                <span class="text-slate-900 font-bold truncate max-w-xs">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="py-12 lg:py-16 bg-gradient-to-b from-brand-sky-light to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-6 sm:p-10 lg:p-12 border-2 border-sky-100 shadow-xl shadow-sky-100/50 mb-16">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start">
                    <!-- Left Column: Product Image -->
                    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-brand-sky-light via-sky-50 to-brand-purple-light border-2 border-sky-100 aspect-4/3 flex items-center justify-center">
                        @if ($product->imageUrl())
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <!-- Friendly Branded Placeholder -->
                            <div class="flex flex-col items-center justify-center p-8 text-center">
                                <div class="w-24 h-24 rounded-3xl bg-white shadow-sm border-2 border-sky-200 flex items-center justify-center text-5xl mb-3">
                                    📦
                                </div>
                                <span class="font-heading font-extrabold text-sm text-slate-900">
                                    {{ $product->name }}
                                </span>
                                <span class="text-xs text-brand-sky-deep font-bold mt-1 uppercase tracking-wider">
                                    Category: {{ $product->category->name }}
                                </span>
                            </div>
                        @endif

                        <!-- Stock Badge Overlay -->
                        <div class="absolute top-4 right-4">
                            @if ($product->in_stock)
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider bg-emerald-500 text-white shadow-sm">
                                    In Stock
                                </span>
                            @else
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider bg-brand-red-light text-brand-red border border-brand-red/30 shadow-sm">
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
                               class="inline-block text-xs uppercase font-extrabold tracking-widest text-brand-sky-deep bg-brand-sky-tint px-3.5 py-1.5 rounded-full mb-3 hover:bg-sky-200 transition">
                                {{ $product->category->name }}
                            </a>
                            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-slate-900 leading-tight">
                                {{ $product->name }}
                            </h1>
                        </div>

                        <!-- Price Tag -->
                        <div class="p-5 rounded-2xl bg-brand-sky-light border-2 border-sky-200 flex items-center justify-between">
                            <div>
                                <span class="block text-xs uppercase tracking-wider text-brand-sky-deep font-extrabold">Price</span>
                                <span class="font-heading font-extrabold text-3xl text-slate-900">
                                    {{ $product->formattedPrice() }}
                                </span>
                            </div>
                            <span class="text-xs font-extrabold text-slate-900 bg-brand-yellow px-3 py-1 rounded-full shadow-xs">
                                Cash on Delivery
                            </span>
                        </div>

                        <!-- Description -->
                        @if ($product->description)
                            <div class="space-y-2">
                                <h3 class="font-heading font-extrabold text-xs uppercase tracking-wider text-brand-sky-deep">
                                    Product Description
                                </h3>
                                <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">
                                    {{ $product->description }}
                                </p>
                            </div>
                        @endif

                        <!-- Order Action Block -->
                        <div class="pt-4 border-t border-sky-100 space-y-4">
                            @if ($product->in_stock)
                                <div>
                                    <a href="{{ $product->whatsAppUrl() }}" target="_blank" rel="noopener"
                                       class="w-full inline-flex items-center justify-center py-4 px-6 rounded-xl font-heading font-extrabold text-sm sm:text-base bg-emerald-600 hover:bg-emerald-700 text-white shadow-md hover:shadow-lg transition transform active:scale-[0.99] gap-2">
                                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.303-.058.116-.087.188-.173.289l-.26.302c-.087.101-.177.21-.077.382.101.173.449.741.965 1.2.664.592 1.224.776 1.397.863.173.086.274.072.375-.044.101-.115.433-.505.549-.679.115-.173.231-.144.39-.086s1.011.477 1.184.563.289.13.332.202c.043.073.043.42-.101.825z"/>
                                        </svg>
                                        <span>Order on WhatsApp</span>
                                    </a>
                                    <p class="text-[11px] text-gray-500 mt-2 text-center">
                                        Clicking opens a prefilled WhatsApp message to our rider coordinator to confirm stock and delivery charge.
                                    </p>
                                </div>
                            @else
                                <div class="bg-brand-red-light rounded-2xl p-5 text-center border-2 border-brand-red/20">
                                    <span class="font-heading font-extrabold text-base text-brand-red uppercase tracking-wider block mb-1">
                                        Out of stock
                                    </span>
                                    <p class="text-xs text-gray-600">
                                        This item is currently out of stock. You can message our desk to request an order as soon as fresh inventory arrives.
                                    </p>
                                </div>
                            @endif

                            <!-- Fast Delivery Assurance Notice -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-700 pt-2 font-medium">
                                <div class="flex items-center gap-2.5 p-3 rounded-xl bg-brand-sky-light border border-sky-100">
                                    <span>⏱️</span>
                                    <span>Fast delivery across Hyderabad</span>
                                </div>
                                <div class="flex items-center gap-2.5 p-3 rounded-xl bg-brand-purple-light border border-brand-purple/25">
                                    <span>🤝</span>
                                    <span>Pay rider in cash at your door</span>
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
                            <span class="text-xs uppercase font-extrabold tracking-widest text-brand-sky-deep">More in this category</span>
                            <h2 class="font-heading font-extrabold text-2xl text-slate-900">Related Products</h2>
                        </div>
                        <a href="{{ route('shop.category', $product->category) }}" class="text-xs font-extrabold text-brand-sky-deep hover:underline">
                            View all in {{ $product->category->name }} →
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
