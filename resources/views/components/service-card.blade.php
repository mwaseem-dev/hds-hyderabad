@props(['service'])

<div class="bg-white rounded-2xl p-7 border-2 border-sky-100 hover:border-brand-sky shadow-sm hover:shadow-xl shadow-sky-100/40 transition-all duration-300 flex flex-col justify-between group hover:-translate-y-1">
    <div>
        <div class="flex items-center justify-between mb-5">
            <span class="w-11 h-11 rounded-xl bg-brand-sky-tint text-brand-sky-deep font-heading font-extrabold text-base flex items-center justify-center group-hover:bg-brand-yellow group-hover:text-slate-900 transition-colors shadow-xs">
                0{{ $service->sort_order }}
            </span>
            <span class="text-xs uppercase font-extrabold tracking-wider text-brand-purple-deep bg-brand-purple-tint border border-brand-purple/30 px-3 py-1 rounded-full">
                Active
            </span>
        </div>

        <h3 class="font-heading font-extrabold text-xl text-slate-900 mb-3 group-hover:text-brand-sky-deep transition-colors">
            {{ $service->title }}
        </h3>

        <p class="text-gray-600 text-sm leading-relaxed mb-6">
            {{ $service->description }}
        </p>
    </div>

    <div class="pt-4 border-t border-sky-100">
        <a href="{{ route('home') }}#order" class="inline-flex items-center text-xs font-extrabold uppercase tracking-wider text-brand-sky-deep hover:text-brand-yellow-hover transition">
            Book this delivery
            <svg class="w-4 h-4 ml-1.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</div>
