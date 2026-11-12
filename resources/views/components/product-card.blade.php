@props(['product'])

<div class="bg-white rounded-2xl border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-xl shadow-sky-100/40 transition-all duration-300 flex flex-col justify-between group overflow-hidden hover:-translate-y-1">
    <div>
        <!-- Product Thumbnail Image -->
        <a href="{{ route('shop.show', $product) }}" class="block relative aspect-4/3 bg-brand-sky-light overflow-hidden border-b border-sky-100">
            @if ($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
                <!-- Friendly Branded Placeholder (No external asset dependency) -->
                <div class="w-full h-full flex flex-col items-center justify-center p-6 bg-gradient-to-br from-brand-sky-light via-sky-50 to-brand-purple-light text-slate-800">
                    <div class="w-14 h-14 rounded-2xl bg-white shadow-sm border-2 border-sky-200 flex items-center justify-center text-2xl mb-2 group-hover:scale-110 transition-transform">
                        📦
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-brand-sky-deep">
                        {{ $product->category->name }}
                    </span>
                </div>
            @endif

            <!-- Stock Status Overlay Pill -->
            <div class="absolute top-3 right-3">
                @if ($product->in_stock)
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500 text-white shadow-xs">
                        In Stock
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-brand-red-light text-brand-red border border-brand-red/30 shadow-xs">
                        Out of stock
                    </span>
                @endif
            </div>
        </a>

        <!-- Body Details -->
        <div class="p-5">
            <!-- Category Tag -->
            <a href="{{ route('shop.category', $product->category) }}" class="text-[11px] font-extrabold uppercase tracking-widest text-brand-sky-deep hover:underline block mb-1">
                {{ $product->category->name }}
            </a>

            <!-- Product Title -->
            <h3 class="font-heading font-extrabold text-base text-slate-900 group-hover:text-brand-sky-deep transition line-clamp-2 mb-2 leading-snug">
                <a href="{{ route('shop.show', $product) }}">
                    {{ $product->name }}
                </a>
            </h3>

            <!-- Price -->
            <div class="mb-4">
                <span class="font-heading font-extrabold text-lg text-slate-900 block">
                    {{ $product->formattedPrice() }}
                </span>
                @if ($product->price !== null)
                    <span class="text-[10px] text-gray-500 uppercase font-semibold">Cash on Delivery Available</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Card Action Footer -->
    <div class="p-5 pt-0">
        @if ($product->in_stock)
            <a href="{{ $product->whatsAppUrl() }}" target="_blank" rel="noopener"
               class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-heading font-extrabold text-xs uppercase tracking-wider bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm hover:shadow transition transform active:scale-95">
                <svg class="w-4 h-4 mr-1.5 fill-current" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.303-.058.116-.087.188-.173.289l-.26.302c-.087.101-.177.21-.077.382.101.173.449.741.965 1.2.664.592 1.224.776 1.397.863.173.086.274.072.375-.044.101-.115.433-.505.549-.679.115-.173.231-.144.39-.086s1.011.477 1.184.563.289.13.332.202c.043.073.043.42-.101.825z"/>
                </svg>
                Order on WhatsApp
            </a>
        @else
            <div class="w-full text-center py-2.5 px-4 rounded-xl bg-gray-100 text-gray-500 font-heading font-bold text-xs uppercase tracking-wider cursor-not-allowed border border-gray-200">
                Out of stock
            </div>
        @endif
    </div>
</div>
