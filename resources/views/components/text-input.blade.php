@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-sky-200 focus:border-brand-sky-deep focus:ring-brand-sky/30 rounded-xl shadow-xs text-slate-900']) }}>
