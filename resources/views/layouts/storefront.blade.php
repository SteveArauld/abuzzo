<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Abruzzo Macchine SRL')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Professionelle Maschinen für Forstwirtschaft, Holzverarbeitung und Industrie.')">
    <meta property="og:title" content="@yield('title', 'Abruzzo Macchine SRL')">
    <meta property="og:description" content="Entdecken Sie leistungsstarke Maschinen und professionelle Ausrüstung für Ihre Anforderungen.">
    <meta property="og:image" content="{{ asset('assets/images/logo/logo-abruzzo-og.png?v=2') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Abruzzo Macchine SRL">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Abruzzo Macchine SRL')">
    <meta name="twitter:description" content="Entdecken Sie leistungsstarke Maschinen und professionelle Ausrüstung für Ihre Anforderungen.">
    <meta name="twitter:image" content="{{ asset('assets/images/logo/logo-abruzzo-og.png?v=2') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icon/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/storefront-responsive.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/logo/favicon.png?v=2') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('assets/images/logo/favicon.png?v=2') }}">
</head>
<body>
    <button id="goTop" type="button">
        <span class="border-progress"></span>
        <span class="ic-wrap">
            <span class="icon icon-ArrowCaretUp"></span>
        </span>
    </button>

    <div class="preload preload-container" id="preload">
        <div class="preload-logo">
            <div class="spinner"></div>
        </div>
    </div>

    <main id="wrapper">
        @include('partials.storefront.header')
        @yield('content')
        @include('partials.storefront.footer')
    </main>

    @include('partials.storefront.mobile-menu')
    @include('partials.storefront.cart-drawer')
    @include('partials.storefront.quick-view')
    @include('partials.storefront.scripts')
    @include('partials.storefront.cart-script')
    @stack('scripts')
</body>
</html>
