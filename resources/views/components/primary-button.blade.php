<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-hds-sun border border-transparent rounded-xl font-heading font-extrabold text-xs text-hds-navy uppercase tracking-widest hover:bg-[#e8a900] focus:bg-[#e8a900] active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-hds-sun focus:ring-offset-2 shadow-sm transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
