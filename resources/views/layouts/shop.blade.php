<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('shop.company.legal_name') }}</title>
    @if (! empty($description))
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    <link rel="icon" href="{{ asset('assets/images/logo/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
    <script type="application/ld+json">{!! \App\Support\ShopInfo::jsonLd(\App\Support\ShopInfo::organizationSchema()) !!}</script>
    @stack('structured-data')
</head>
<body>
    <a class="am-skip" href="#inhalt">Inhalt</a>
    @include('partials.shop-header')
    <main id="inhalt">
        @yield('content')
    </main>
    @include('partials.shop-footer')
</body>
</html>
