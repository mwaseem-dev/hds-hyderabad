<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name', 'HDS Hyderabad') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=archivo:600,700,800|mulish:400,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-900 antialiased bg-slate-50 min-h-screen flex flex-col justify-between">
    <div class="relative flex-grow flex items-center justify-center p-4 sm:p-6 overflow-hidden">
        <!-- Background accents -->
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-brand-sky-tint/60 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-brand-yellow-light/70 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-lg bg-white rounded-3xl border-2 border-sky-100 shadow-xl p-8 sm:p-10 text-center">
            <!-- Brand Badge -->
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-brand-yellow text-slate-900 font-heading font-extrabold text-2xl shadow-md ring-4 ring-sky-50 mb-6">
                HDS
            </div>

            <!-- Error Code Pill -->
            <div>
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest px-3 py-1 rounded-full bg-brand-sky-tint text-brand-sky-deep mb-3">
                    @yield('code') Error
                </span>
            </div>

            <!-- Error Title -->
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 mb-3">
                @yield('header')
            </h1>

            <!-- Error Message -->
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-8">
                @yield('message')
            </p>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @yield('actions')
            </div>

            @php
                $supportPhone = config('hds.phone', '+92 300 1234567');
            @endphp
            <div class="mt-8 pt-6 border-t border-sky-100 text-xs text-slate-500">
                Need urgent delivery support? Call
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $supportPhone) }}" class="font-bold text-brand-sky-deep hover:underline">
                    {{ $supportPhone }}
                </a>
            </div>
        </div>
    </div>

    <footer class="py-4 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} {{ config('app.name', 'HDS Hyderabad') }}. All rights reserved.
    </footer>
</body>
</html>

