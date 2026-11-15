@props(['step', 'title', 'description', 'icon' => null])

<div class="relative bg-white rounded-[22px] p-6 pt-7 border-2 border-dashed border-hds-line hover:border-hds-sky shadow-[0_4px_16px_rgba(15,42,71,0.06)] hover:shadow-[0_10px_24px_rgba(15,42,71,0.1)] transition-all group">
    <!-- Numbered Red Circular Badge sitting on top border -->
    <div class="absolute -top-5 left-6 w-11 h-11 rounded-full bg-hds-red text-white flex items-center justify-center font-heading font-extrabold text-lg shadow-sm group-hover:scale-110 transition-transform">
        {{ $step }}
    </div>

    <div class="mt-2">
        <h3 class="font-heading font-extrabold text-lg text-hds-ink mb-1.5 group-hover:text-hds-red transition">
            {{ $title }}
        </h3>
        <p class="text-hds-muted text-sm leading-relaxed">
            {{ $description }}
        </p>
    </div>
</div>
