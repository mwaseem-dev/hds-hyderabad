@props(['step', 'title', 'description', 'icon'])

<div class="relative bg-white rounded-2xl p-7 border border-cream-border shadow-xs hover:shadow-md transition text-center sm:text-left flex flex-col sm:flex-row items-center sm:items-start gap-5">
    <div class="shrink-0 w-14 h-14 rounded-2xl bg-charcoal text-brand-yellow flex items-center justify-center font-heading font-extrabold text-xl shadow-md">
        0{{ $step }}
    </div>
    <div class="flex-grow">
        <h3 class="font-heading font-bold text-lg text-charcoal mb-2">
            {{ $title }}
        </h3>
        <p class="text-gray-600 text-sm leading-relaxed">
            {{ $description }}
        </p>
    </div>
</div>

