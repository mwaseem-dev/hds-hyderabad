<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HDS Hyderabad') }} — Admin Desk</title>
        <!-- TODO: Client to provide official brand logo favicon. Currently using temporary HDS monogram SVG/ICO -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=archivo:500,600,700,800|mulish:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900">
        <div x-data="{ sidebarOpen: false }"
             @keydown.escape.window="sidebarOpen = false"
             class="min-h-screen lg:flex bg-brand-sky-light/50">
            @include('layouts.navigation')

            <!-- Main Content Column -->
            <div class="flex-1 min-w-0 flex flex-col">
                <!-- Mobile Top Bar -->
                <div class="lg:hidden sticky top-0 z-30 flex items-center justify-between px-4 h-14 bg-gradient-to-r from-brand-sky-deep to-sky-700 text-white border-b-4 border-brand-yellow shadow-sm">
                    <div class="flex items-center gap-3">
                        <button type="button"
                                @click="sidebarOpen = true"
                                aria-label="Open navigation sidebar"
                                class="inline-flex items-center justify-center p-2 rounded-xl text-sky-100 hover:text-white hover:bg-white/15 focus:outline-none transition">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                            <span class="w-8 h-8 bg-brand-yellow text-slate-900 rounded-lg flex items-center justify-center font-heading font-extrabold text-xs shadow-xs">
                                HDS
                            </span>
                            <span class="font-heading font-extrabold text-sm tracking-tight text-white">
                                Admin Desk
                            </span>
                        </a>
                    </div>

                    <a href="{{ route('home') }}" target="_blank"
                       class="text-xs font-extrabold text-slate-900 bg-brand-yellow hover:bg-brand-yellow-hover px-3 py-1.5 rounded-lg shadow-xs transition">
                        🌐 Public Site
                    </a>
                </div>

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white border-b-2 border-sky-100 shadow-xs">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
