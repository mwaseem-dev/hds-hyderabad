<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HDS Hyderabad') }} — Admin Login</title>
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=baloo-2:700,800|nunito:400,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-hds-ink antialiased bg-hds-bg selection:bg-hds-sun selection:text-hds-navy">
        <div class="relative min-h-screen flex flex-col sm:justify-center items-center pt-8 sm:pt-0 px-4 bg-gradient-to-b from-[#7fcdf2]/30 via-[#bfe6f9]/20 to-hds-bg overflow-hidden">
            <!-- Decorative blur accents -->
            <div class="absolute -top-20 -left-16 w-80 h-80 rounded-full bg-hds-sky/40 blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute bottom-10 -right-12 w-96 h-96 rounded-full bg-[#fff0c2]/60 blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-col items-center mb-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group select-none">
                    <span class="font-heading font-extrabold text-4xl sm:text-5xl italic text-hds-red tracking-tight leading-none group-hover:scale-105 transition-transform duration-150">HDSH</span>
                    <div class="leading-tight text-left">
                        <span class="block font-heading font-bold text-base text-hds-ink">
                            {{ config('app.name', 'HDS Hyderabad') }}
                        </span>
                        <small class="block font-sans font-semibold text-[11px] text-hds-muted tracking-wide">
                            Home Delivery Services
                        </small>
                    </div>
                </a>
            </div>

            <div class="relative z-10 w-full sm:max-w-md px-7 py-8 bg-white shadow-xs border-2 border-hds-line overflow-hidden rounded-[28px]">
                {{ $slot }}
            </div>

            <div class="relative z-10 mt-6">
                <a href="{{ route('home') }}" class="text-xs font-bold text-hds-muted hover:text-hds-navy transition">
                    &larr; Return to Public Website
                </a>
            </div>
        </div>
    </body>
</html>
