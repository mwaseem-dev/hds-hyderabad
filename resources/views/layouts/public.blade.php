<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' . setting('site_name', config('app.name', 'HDS Hyderabad')) : setting('meta_title', 'HDS Hyderabad — Home Delivery Services Hyderabad') }}</title>
    <!-- TODO: Client to provide official brand logo favicon. Currently using temporary HDS monogram SVG/ICO -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <meta name="description" content="{{ setting('meta_description', 'Anything from any shop, mart, or bakery delivered to your doorstep in Hyderabad. Fast, reliable parcels, groceries, food and emergency supplies delivery.') }}">

    <!-- Fonts via Bunny Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=archivo:500,600,700,800|mulish:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-900 antialiased flex flex-col min-h-screen selection:bg-brand-yellow selection:text-slate-900">
    <!-- Top Announcement / Quick Contact Bar -->
    @php
        $announcement = setting('announcement_text');
        $dailyHours = setting('hours_daily', config('hds.hours.daily'));
        $sitePhone = setting('phone', config('hds.phone'));
        $siteWhatsApp = setting('whatsapp', config('hds.whatsapp'));
    @endphp
    <div class="bg-brand-sky-deep text-white text-xs py-2 px-4 border-b border-brand-sky/40">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4 text-center sm:text-left font-medium">
                @if ($announcement)
                    <span>{{ $announcement }}</span>
                @endif
                @if ($announcement && $dailyHours)
                    <span class="hidden md:inline text-sky-200">|</span>
                @endif
                @if ($dailyHours)
                    <span class="hidden md:inline text-sky-50">🕒 Hours: {{ $dailyHours }}</span>
                @endif
            </div>
            <div class="flex items-center gap-4">
                @if ($sitePhone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $sitePhone) }}" class="text-white hover:text-brand-yellow transition flex items-center gap-1 font-bold">
                        📞 {{ $sitePhone }}
                    </a>
                @endif
                @if ($siteWhatsApp)
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteWhatsApp) }}" target="_blank" rel="noopener" class="bg-white/15 hover:bg-brand-yellow hover:text-slate-900 text-white px-2.5 py-0.5 rounded-full transition font-bold">
                        💬 WhatsApp Direct
                    </a>
                @endif
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-brand-yellow font-bold hover:underline ml-2">Admin Panel</a>
                @else
                    <a href="{{ route('login') }}" class="text-sky-100 hover:text-brand-yellow ml-2 transition">Staff Login</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Header Navigation Component -->
    <x-header />

    <!-- Main Page Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer Component -->
    <x-footer />
</body>
</html>

