<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    @php
        $siteSettings = \App\Models\Setting::pluck('value', 'key');
        $currentUrl = url()->current();
        $pageTitle = ($siteSettings['site_name'] ?? 'Pesantren Mahasiswa An-Nur');
    @endphp
    <title>{{ $pageTitle }} | @yield('meta_title', 'Beranda')</title>
    <meta name="robots" content="index, follow">
    <meta name="description" content="@yield('meta_description', $siteSettings['site_description'] ?? '')">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ $currentUrl }}">

    <!-- Per-page meta tags (citation, OG overrides) -->
    @stack('meta')

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }} | @yield('meta_title', 'Beranda')">
    <meta property="og:description" content="@yield('meta_description', $siteSettings['site_description'] ?? '')">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] ?? 'Pesma An-Nur' }}">
    @if(isset($siteSettings['og_default_image']) && $siteSettings['og_default_image'])
    <meta property="og:image" content="{{ asset('storage/' . $siteSettings['og_default_image']) }}">
    @elseif(isset($siteSettings['header_logo']) && $siteSettings['header_logo'])
    <meta property="og:image" content="{{ asset('storage/' . $siteSettings['header_logo']) }}">
    @endif
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }} | @yield('meta_title', 'Beranda')">
    <meta name="twitter:description" content="@yield('meta_description', $siteSettings['site_description'] ?? '')">

    <!-- JSON-LD Schema Markup -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "EducationalOrganization",
        "name": "{{ $siteSettings['site_name'] ?? 'Pesantren Mahasiswa An-Nur' }}",
        "description": "{{ $siteSettings['site_description'] ?? '' }}",
        "url": "{{ url('/') }}",
        "telephone": "{{ $siteSettings['contact_phone'] ?? '' }}",
        "email": "{{ $siteSettings['contact_email'] ?? '' }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $siteSettings['contact_address'] ?? $siteSettings['address'] ?? '' }}"
        }
    }
    </script>

    <!-- Favicon -->
    @php
        $favicon = \App\Models\Setting::getByKey('favicon');
    @endphp
    <link rel="shortcut icon" type="image/x-icon" href="{{ $favicon ? asset('storage/' . $favicon) : asset('frontend/assets/images/favicon.png') }}">

    <!-- CSS  -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/vendor/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/vendor/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/sal.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/euclid-circulara.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/swiper.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/animation.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/magnigy-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/plyr.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/jodit.min.css') }}">

    <link rel="stylesheet" href="{{ asset('frontend/assets/css/styles.css') }}">
    @stack('styles')

    <!-- Google Analytics -->
    @if(isset($siteSettings['google_analytics_id']) && $siteSettings['google_analytics_id'])
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $siteSettings['google_analytics_id'] }}');
    </script>
    @endif
</head>

