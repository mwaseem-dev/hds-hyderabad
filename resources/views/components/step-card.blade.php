@props(['step', 'title', 'description', 'icon' => 'chat'])

<div class="relative bg-white rounded-2xl p-7 border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-lg shadow-sky-100/40 transition text-center sm:text-left flex flex-col sm:flex-row items-center sm:items-start gap-5 group">
    <div class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-sky to-brand-sky-deep text-white ring-4 ring-brand-yellow/40 flex items-center justify-center font-heading font-extrabold text-xl shadow-md group-hover:scale-105 transition-transform">
        0{{ $step }}
    </div>
    <div class="flex-grow">
        <div class="flex items-center justify-center sm:justify-start gap-2 mb-1.5">
            <span class="text-sm">
                @if ($icon === 'bike')
                    🏍️
                @elseif ($icon === 'check')
                    📦
                @else
                    💬
                @endif
            </span>
            <h3 class="font-heading font-extrabold text-lg text-slate-900 group-hover:text-brand-sky-deep transition-colors">
                {{ $title }}
            </h3>
        </div>
        <p class="text-gray-600 text-sm leading-relaxed">
            {{ $description }}
        </p>
    </div>
</div>
