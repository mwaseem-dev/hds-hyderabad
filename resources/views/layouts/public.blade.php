<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth overflow-x-hidden">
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
    <link href="https://fonts.bunny.net/css?family=baloo-2:600,700,800|nunito:400,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-hds-bg font-sans text-hds-ink antialiased flex flex-col min-h-screen selection:bg-hds-sun selection:text-hds-navy overflow-x-hidden w-full max-w-full">
    <!-- Top Navy Announcement / Contact Bar (.bar) -->
    @php
        $announcement = setting('announcement_text');
        $dailyHours = setting('hours_daily', config('hds.hours.daily'));
        $sitePhone = setting('phone', config('hds.phone'));
        $siteWhatsApp = setting('whatsapp', config('hds.whatsapp'));
        $coverageAreas = setting('coverage_areas', 'Serving Hyderabad, Kotri, Jamshoro and Tando Jam');
    @endphp
    <div class="bg-hds-navy text-white text-xs py-2 px-3 sm:px-4 border-b border-hds-navy">
        <div class="max-w-[1180px] mx-auto flex flex-col sm:flex-row justify-between items-center gap-1.5 sm:gap-2">
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 text-center sm:text-left font-semibold text-slate-200">
                <span>{{ $announcement ?: 'Serving Hyderabad, Kotri, Jamshoro and Tando Jam' }}</span>
                @if ($dailyHours)
                    <span class="hidden md:inline text-slate-400">|</span>
                    <span class="hidden md:inline text-slate-300">🕒 {{ $dailyHours }}</span>
                @endif
            </div>
            <div class="flex flex-wrap items-center justify-center gap-x-2.5 gap-y-1 text-xs font-bold text-center">
                @if ($sitePhone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $sitePhone) }}" class="text-white hover:text-hds-sun transition">
                        <span>📞</span> <span>{{ $sitePhone }}</span>
                    </a>
                @endif
                @if ($siteWhatsApp)
                    <span class="text-slate-400">|</span>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteWhatsApp) }}" target="_blank" rel="noopener" class="text-white hover:text-hds-sun transition">
                        <span>💬</span> <span>WhatsApp</span>
                    </a>
                @endif
                @auth
                    <span class="text-slate-400">|</span>
                    <a href="{{ route('admin.dashboard') }}" class="text-hds-sun font-extrabold hover:underline">Admin</a>
                @else
                    <span class="text-slate-400">|</span>
                    <a href="{{ route('login') }}" class="text-slate-300 hover:text-white transition">Staff</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Header Navigation Component -->
    <x-header />

    <!-- Main Page Content -->
    <main class="flex-grow overflow-x-hidden w-full max-w-full">
        {{ $slot }}
    </main>

    <!-- Footer Component -->
    <x-footer />

    <!-- Floating WhatsApp Action Button (.fab) -->
    @if ($siteWhatsApp)
        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteWhatsApp) }}?text={{ rawurlencode('Hello HDS Hyderabad, I would like to place an order.') }}" target="_blank" rel="noopener" class="hds-fab" aria-label="WhatsApp us">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
            <span>WhatsApp us</span>
        </a>
    @endif
</body>
</html>

