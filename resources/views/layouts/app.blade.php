<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HDS Hyderabad') }} — Admin Desk</title>
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=baloo-2:700,800|nunito:400,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-hds-ink bg-hds-bg selection:bg-hds-sun selection:text-hds-navy">
        <div x-data="{ sidebarOpen: false }"
             @keydown.escape.window="sidebarOpen = false"
             class="min-h-screen lg:flex bg-hds-bg">
            @include('layouts.navigation')

            <!-- Main Content Column -->
            <div class="flex-1 min-w-0 flex flex-col lg:pl-64">
                <!-- Mobile Top Bar -->
                <div class="lg:hidden sticky top-0 z-30 flex items-center justify-between px-4 h-14 bg-hds-navy text-white border-b border-hds-navy shadow-xs">
                    <div class="flex items-center gap-3">
                        <button type="button"
                                @click="sidebarOpen = true"
                                aria-label="Open navigation sidebar"
                                class="inline-flex items-center justify-center p-2 rounded-xl text-slate-200 hover:text-white hover:bg-white/15 focus:outline-none transition">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 select-none">
                            <span class="font-heading font-extrabold text-2xl italic text-hds-red tracking-tight leading-none">
                                HDSH
                            </span>
                            <span class="font-heading font-extrabold text-sm tracking-tight text-white">
                                Admin Desk
                            </span>
                        </a>
                    </div>

                    <a href="{{ route('home') }}" target="_blank"
                       class="text-xs font-extrabold text-hds-navy bg-hds-sun hover:bg-[#e8a900] px-3 py-1.5 rounded-lg shadow-xs transition">
                        🌐 Public Site
                    </a>
                </div>

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white border-b border-hds-line shadow-2xs">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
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
