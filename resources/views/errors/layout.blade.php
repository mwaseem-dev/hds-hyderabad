<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name', 'HDS Hyderabad') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=baloo-2:700,800|nunito:400,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-hds-ink antialiased bg-hds-bg min-h-screen flex flex-col justify-between selection:bg-hds-sun selection:text-hds-navy">
    <div class="relative flex-grow flex items-center justify-center p-4 sm:p-6 overflow-hidden">
        <!-- Soft decorative gradients -->
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-hds-sky/40 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-[#fff0c2]/60 blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-lg bg-white rounded-[28px] border-2 border-hds-line shadow-xs p-8 sm:p-10 text-center">
            <!-- Brand Logo Mark (Single element 'HDSH') -->
            <div class="mb-5 flex justify-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 group select-none">
                    <span class="font-heading font-extrabold text-3xl sm:text-4xl italic text-hds-red tracking-tight leading-none group-hover:scale-105 transition-transform duration-150">HDSH</span>
                    <div class="text-left leading-tight">
                        <span class="block font-heading font-bold text-sm text-hds-ink">
                            {{ config('app.name', 'HDS Hyderabad') }}
                        </span>
                        <small class="block font-sans font-semibold text-[10px] text-hds-muted tracking-wide">
                            Home Delivery Services
                        </small>
                    </div>
                </a>
            </div>

            <!-- Error Code Pill -->
            <div class="mb-3">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest px-3.5 py-1 rounded-full bg-hds-sky2 text-hds-navy border border-hds-line">
                    @yield('code') Error
                </span>
            </div>

            <!-- Error Title -->
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-hds-ink mb-3">
                @yield('header')
            </h1>

            <!-- Error Message -->
            <p class="text-hds-muted text-sm sm:text-base leading-relaxed mb-8">
                @yield('message')
            </p>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @yield('actions')
            </div>

            @php
                $supportPhone = config('hds.phone', '+92 300 1234567');
            @endphp
            <div class="mt-8 pt-6 border-t border-hds-line text-xs text-hds-muted">
                Need urgent delivery support? Call
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $supportPhone) }}" class="font-bold text-hds-navy hover:underline">
                    {{ $supportPhone }}
                </a>
            </div>
        </div>
    </div>

    <footer class="py-4 text-center text-xs text-hds-muted">
        &copy; {{ date('Y') }} {{ config('app.name', 'HDS Hyderabad') }}. All rights reserved.
    </footer>
</body>
</html>
