<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HDS Hyderabad') }} — Admin Login</title>
        <!-- TODO: Client to provide official brand logo favicon. Currently using temporary HDS monogram SVG/ICO -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=archivo:500,600,700,800|mulish:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="relative min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4 bg-gradient-to-br from-brand-sky via-brand-sky-deep to-sky-700 overflow-hidden">
            <!-- Soft Cloud Atmosphere -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute -top-20 -left-16 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
                <div class="absolute bottom-10 -right-12 w-96 h-96 rounded-full bg-brand-purple/20 blur-3xl"></div>
                <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#ffffff_1.2px,transparent_1.2px)] [background-size:20px_20px]"></div>
            </div>

            <div class="relative z-10 flex flex-col items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-16 h-16 bg-brand-yellow rounded-2xl flex items-center justify-center shadow-xl ring-4 ring-white/40 group-hover:scale-105 transition-transform">
                        <span class="font-heading font-extrabold text-2xl text-slate-900 tracking-wider">HDS</span>
                    </div>
                </a>
                <span class="mt-3 text-xs font-extrabold uppercase tracking-widest text-white/90">
                    Home Delivery Services Hyderabad
                </span>
            </div>

            <div class="relative z-10 w-full sm:max-w-md mt-6 px-7 py-8 bg-white shadow-2xl border-4 border-brand-yellow overflow-hidden rounded-3xl">
                {{ $slot }}
            </div>

            <div class="relative z-10 mt-6">
                <a href="{{ route('home') }}" class="text-xs font-bold text-sky-100 hover:text-brand-yellow transition">
                    ← Return to Public Website
                </a>
            </div>
        </div>
    </body>
</html>
