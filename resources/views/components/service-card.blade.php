@props(['service'])

<div class="bg-white rounded-[20px] p-6 border-2 border-hds-line hover:border-hds-sky shadow-[0_4px_20px_rgba(15,42,71,0.08)] hover:shadow-[0_12px_30px_rgba(15,42,71,0.14)] transition-all duration-200 flex flex-col justify-between group hover:-translate-y-1.5">
    <div>
        <div class="flex items-start gap-4 mb-4">
            <span class="flex-none w-[52px] h-[52px] rounded-2xl bg-hds-sky2 flex items-center justify-center text-hds-red group-hover:scale-105 transition-transform">
                @if ($service->icon)
                    <span class="text-2xl">{{ $service->icon }}</span>
                @else
                    <svg class="w-7 h-7 stroke-hds-red fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9l2-5h14l2 5M4 9v11h16V9M9 20v-6h6v6"/>
                    </svg>
                @endif
            </span>
            <div class="flex-1 min-w-0">
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-hds-muted bg-hds-bg px-2.5 py-0.5 rounded-full border border-hds-line mb-1">
                    0{{ $service->sort_order }}
                </span>
                <h3 class="font-heading font-extrabold text-lg sm:text-xl text-hds-ink leading-tight group-hover:text-hds-red transition">
                    {{ $service->title }}
                </h3>
            </div>
        </div>

        <p class="text-hds-muted text-sm leading-relaxed mb-4">
            {{ $service->description }}
        </p>
    </div>

    <div class="pt-3 border-t border-hds-line">
        <a href="{{ route('home') }}#order" class="inline-flex items-center text-xs font-extrabold uppercase tracking-wider text-hds-navy hover:text-hds-red transition gap-1.5">
            <span>Book this delivery</span>
            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</div>
