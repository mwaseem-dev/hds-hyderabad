@props(['service'])

<div class="bg-white rounded-2xl p-7 border border-cream-border shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group hover:-translate-y-1">
    <div>
        <div class="flex items-center justify-between mb-5">
            <span class="w-10 h-10 rounded-xl bg-teal-accent-light text-teal-accent font-heading font-extrabold text-base flex items-center justify-center group-hover:bg-brand-yellow group-hover:text-charcoal transition-colors">
                0{{ $service->sort_order }}
            </span>
            <span class="text-xs uppercase font-bold tracking-wider text-teal-accent bg-teal-accent/10 px-2.5 py-1 rounded-full">
                Active
            </span>
        </div>

        <h3 class="font-heading font-bold text-xl text-charcoal mb-3 group-hover:text-teal-accent transition-colors">
            {{ $service->title }}
        </h3>

        <p class="text-gray-600 text-sm leading-relaxed mb-6">
            {{ $service->description }}
        </p>
    </div>

    <div class="pt-4 border-t border-cream-border">
        <a href="{{ route('home') }}#order" class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-teal-accent hover:text-brand-yellow-hover transition">
            Book this delivery
            <svg class="w-4 h-4 ml-1.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</div>

