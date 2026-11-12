<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-brand-yellow border border-transparent rounded-xl font-heading font-extrabold text-xs text-slate-900 uppercase tracking-widest hover:bg-brand-yellow-hover focus:bg-brand-yellow-hover active:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-brand-sky focus:ring-offset-2 shadow-sm transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
