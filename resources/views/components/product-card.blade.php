@props(['product'])

<div class="bg-white rounded-[20px] border-2 border-hds-line hover:border-hds-sky shadow-[0_4px_16px_rgba(15,42,71,0.06)] hover:shadow-[0_12px_28px_rgba(15,42,71,0.12)] transition-all duration-200 flex flex-col justify-between group overflow-hidden hover:-translate-y-1.5">
    <div>
        <!-- Product Thumbnail Image in Square Frame (1:1) -->
        <a href="{{ route('shop.show', $product) }}" class="block relative aspect-square bg-hds-sky2 overflow-hidden border-b border-hds-line">
            @if ($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200" loading="lazy">
            @else
                <!-- Friendly Branded Square Placeholder -->
                <div class="w-full h-full flex flex-col items-center justify-center p-6 bg-gradient-to-br from-hds-sky2 to-hds-bg text-hds-ink">
                    <div class="w-16 h-16 rounded-2xl bg-white shadow-xs border border-hds-line flex items-center justify-center text-3xl mb-2 group-hover:scale-110 transition-transform">
                        📦
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-hds-muted">
                        {{ $product->category->name }}
                    </span>
                </div>
            @endif

            <!-- Stock Status Overlay Pill -->
            <div class="absolute top-3 right-3">
                @if ($product->in_stock)
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-hds-wa text-white shadow-xs">
                        In Stock
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white text-hds-red border border-hds-red/40 shadow-xs">
                        Out of stock
                    </span>
                @endif
            </div>
        </a>

        <!-- Body Details -->
        <div class="p-5">
            <!-- Category Tag -->
            <a href="{{ route('shop.category', $product->category) }}" class="text-[11px] font-extrabold uppercase tracking-wider text-hds-muted hover:text-hds-red transition block mb-1">
                {{ $product->category->name }}
            </a>

            <!-- Product Title -->
            <h3 class="font-heading font-extrabold text-base text-hds-ink group-hover:text-hds-red transition line-clamp-2 mb-2.5 leading-snug">
                <a href="{{ route('shop.show', $product) }}">
                    {{ $product->name }}
                </a>
            </h3>

            <!-- Price Badge: Navy text on Yellow background (WCAG AA 8.5:1) -->
            <div class="mb-3">
                <span class="inline-block bg-hds-sun text-hds-navy px-3 py-1 rounded-full font-heading font-extrabold text-sm">
                    {{ $product->formattedPrice() }}
                </span>
                @if ($product->price !== null)
                    <span class="block text-[11px] text-hds-muted mt-1 font-semibold">Cash on Delivery</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Card Action Footer -->
    <div class="p-5 pt-0">
        @if ($product->in_stock)
            <a href="{{ $product->whatsAppUrl() }}" target="_blank" rel="noopener"
               class="w-full hds-btn hds-btn-wa text-xs py-2.5 px-4 font-bold uppercase tracking-wider shadow-sm flex items-center justify-center gap-1.5">
                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                </svg>
                <span>Order on WhatsApp</span>
            </a>
        @else
            <div class="w-full text-center py-2.5 px-4 rounded-full bg-slate-100 text-hds-muted font-heading font-bold text-xs uppercase tracking-wider cursor-not-allowed border border-hds-line">
                Out of stock
            </div>
        @endif
    </div>
</div>
