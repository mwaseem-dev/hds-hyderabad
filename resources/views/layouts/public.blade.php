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
    @php
        $defaultMetaDescription = 'Doorstep delivery service in Hyderabad for items from local shops, marts, and bakeries.';
        $metaDescription = setting('meta_description', $defaultMetaDescription) ?: $defaultMetaDescription;

        $baseUrl = rtrim((string) config('app.url'), '/');
        $canonicalPath = request()->getPathInfo();
        $canonicalUrl = $baseUrl . ($canonicalPath === '/' ? '' : $canonicalPath);

        $siteName = setting('site_name', config('app.name', 'HDS Hyderabad'));
        $rawPhone = (string) setting('phone', config('hds.phone', ''));
        $rawAddress = (string) setting('address', config('hds.address', ''));

        // Identify placeholder strings (HDS Hyderabad is the real business name, not a placeholder)
        $placeholderPhones = ['923001234567', '+92 300 1234567', '+923001234567', '03001234567', '0300-1234567'];
        $placeholderAddresses = ['hyderabad, sindh, pakistan', 'hyderabad, pakistan', 'hyderabad'];
        $placeholderNames = ['laravel'];

        $isPlaceholderAddress = in_array(mb_strtolower(trim($rawAddress)), $placeholderAddresses, true) || empty(trim($rawAddress));
        $isPlaceholderName = in_array(mb_strtolower(trim($siteName)), $placeholderNames, true) || empty(trim($siteName));

        // Plausible phone normalization (+92, 0092, leading 0 for mobile 03xx and landlines 022xxxxxxx)
        $cleanedPhone = preg_replace('/[\s\-\(\)\.]/', '', trim($rawPhone));
        $formattedTelephone = null;
        $isPlaceholderPhone = false;

        if (empty($cleanedPhone) || in_array(trim($rawPhone), $placeholderPhones, true)) {
            $isPlaceholderPhone = true;
        } else {
            // Strip leading international prefix
            $standardized = null;
            if (str_starts_with($cleanedPhone, '+92')) {
                $standardized = substr($cleanedPhone, 3);
            } elseif (str_starts_with($cleanedPhone, '0092')) {
                $standardized = substr($cleanedPhone, 4);
            } elseif (str_starts_with($cleanedPhone, '92')) {
                $standardized = substr($cleanedPhone, 2);
            } elseif (str_starts_with($cleanedPhone, '0')) {
                $standardized = substr($cleanedPhone, 1);
            }

            // Plausible Pakistani number length without country code: 9 or 10 digits
            // Mobile (e.g. 3001234567 = 10 digits), Landline (e.g. 222781234 = 9 digits)
            if ($standardized !== null && ctype_digit($standardized) && strlen($standardized) >= 9 && strlen($standardized) <= 10) {
                if ($standardized === '3001234567') {
                    $isPlaceholderPhone = true;
                } else {
                    $formattedTelephone = '+92' . $standardized;
                }
            } else {
                $isPlaceholderPhone = true;
            }
        }

        $appUrlScheme = parse_url($baseUrl, PHP_URL_SCHEME);
        $appUrlHost = parse_url($baseUrl, PHP_URL_HOST);
        $isProductionHttpsAppUrl = $appUrlScheme === 'https' && ! empty($appUrlHost) && ! in_array(strtolower($appUrlHost), ['localhost', '127.0.0.1'], true);

        $publishBusinessDetails = setting('publish_business_details', '0') === '1';
        $canPublishBusinessDetails = $publishBusinessDetails && $isProductionHttpsAppUrl && ! $isPlaceholderPhone && ! $isPlaceholderAddress && ! $isPlaceholderName;

        // Local raster image for og:image and JSON-LD image (1200x630 JPG or PNG)
        $ogImage = null;
        $rasterCandidates = ['images/og-banner.jpg', 'images/og-banner.png', 'images/hds-cover.jpg', 'images/hds-cover.png'];
        foreach ($rasterCandidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                $ogImage = $baseUrl . '/' . $candidate;
                break;
            }
        }

        $pageTitle = isset($title) ? $title . ' — ' . $siteName : setting('meta_title', 'HDS Hyderabad — Home Delivery Services Hyderabad');
        $priceRange = setting('price_range');
    @endphp
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Open Graph & Social Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($canPublishBusinessDetails)
        <meta property="og:site_name" content="{{ $siteName }}">
    @endif
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if ($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif

    @if ($canPublishBusinessDetails)
        <!-- LocalBusiness Structured Data (JSON-LD) -->
        @php
            $schema = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                'name' => $siteName,
                'description' => $metaDescription,
                'url' => $baseUrl,
                'telephone' => $formattedTelephone,
                'address' => ! $isPlaceholderAddress ? [
                    '@type' => 'PostalAddress',
                    'streetAddress' => trim($rawAddress),
                    'addressLocality' => 'Hyderabad',
                    'addressRegion' => 'Sindh',
                    'addressCountry' => 'PK',
                ] : null,
                'image' => $ogImage,
                'priceRange' => ! empty(trim((string) $priceRange)) ? trim((string) $priceRange) : null,
            ]);
        @endphp
        <script type="application/ld+json">
{!! json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif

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

