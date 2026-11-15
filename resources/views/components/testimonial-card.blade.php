@props(['testimonial'])

@php
    $isSample = str_starts_with($testimonial->name, 'Sample:');
    $cleanName = $isSample ? trim(substr($testimonial->name, 7)) : $testimonial->name;
    $rating = (int) ($testimonial->rating ?? 5);
@endphp

<div class="bg-white rounded-[22px] p-6 border-l-8 border-hds-sun border-y border-r border-hds-line shadow-[0_4px_20px_rgba(15,42,71,0.06)] hover:shadow-[0_10px_28px_rgba(15,42,71,0.1)] transition-all flex flex-col justify-between">
    <div>
        <!-- Star Rating Icons (accessible label) -->
        <div class="flex items-center gap-1 mb-3" aria-label="{{ $rating }} out of 5 stars">
            @for ($i = 0; $i < $rating; $i++)
                <svg class="w-4 h-4 text-[#e8a900] fill-current" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
            @for ($i = $rating; $i < 5; $i++)
                <svg class="w-4 h-4 text-slate-200 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
            <span class="sr-only">{{ $rating }} out of 5 stars</span>
        </div>

        <!-- Customer Message -->
        <p class="text-hds-ink text-sm sm:text-base leading-relaxed mb-4">
            “{{ $testimonial->message }}”
        </p>
    </div>

    <div class="pt-3 border-t border-hds-line flex items-center justify-between">
        <div>
            <b class="font-heading font-extrabold text-sm sm:text-base text-hds-ink block leading-tight">
                {{ $cleanName }}
            </b>
            <span class="text-xs text-hds-muted block">
                {{ $testimonial->role ?: 'Hyderabad Resident / Client' }}
            </span>
        </div>

        @if($isSample)
            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-white text-hds-red border border-hds-red/30 px-2 py-0.5 rounded-full">
                Sample
            </span>
        @endif
    </div>
</div>
