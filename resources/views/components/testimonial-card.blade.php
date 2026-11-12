@props(['testimonial'])

@php
    $isSample = str_starts_with($testimonial->name, 'Sample:');
    $cleanName = $isSample ? trim(substr($testimonial->name, 7)) : $testimonial->name;
    $rating = (int) ($testimonial->rating ?? 5);
@endphp

<div class="bg-white rounded-2xl p-6 border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-md shadow-sky-100/40 transition flex flex-col justify-between">
    <div>
        <!-- Star Rating -->
        <div class="flex items-center gap-1 text-brand-yellow mb-4" aria-label="{{ $rating }} out of 5 stars">
            @for ($i = 0; $i < $rating; $i++)
                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
            @for ($i = $rating; $i < 5; $i++)
                <svg class="w-4 h-4 fill-sky-100" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
        </div>

        <!-- Customer Message -->
        <p class="text-slate-700 text-sm leading-relaxed italic mb-6">
            “{{ $testimonial->message }}”
        </p>
    </div>

    <div class="pt-4 border-t border-sky-100 flex items-center justify-between">
        <div>
            <h4 class="font-heading font-extrabold text-sm text-slate-900">
                {{ $cleanName }}
            </h4>
            <span class="text-xs text-brand-sky-deep font-semibold">
                {{ $testimonial->role ?: 'Hyderabad Resident / Client' }}
            </span>
        </div>

        @if($isSample)
            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-brand-red-light text-brand-red border border-brand-red/30 px-2 py-0.5 rounded-full">
                <!-- TODO: Replace sample testimonial with verified client review -->
                Sample
            </span>
        @endif
    </div>
</div>
