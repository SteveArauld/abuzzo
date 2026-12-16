<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
<channel>
    <title>{{ config('shop.company.legal_name') }}</title>
    <link>{{ route('home') }}</link>
    <description>{{ __('ui.catalog.title') }}</description>
    @foreach ($products as $product)
        <item>
            <g:id>{{ $product->id }}</g:id>
            <g:title>{{ $product->name }}</g:title>
            <g:description>{{ $product->merchantDescription() }}</g:description>
            <g:link>{{ route('products.show', [$product->category, $product]) }}</g:link>
            <g:image_link>{{ asset($product->images->first()->path) }}</g:image_link>
            <g:availability>{{ $product->availability->googleMerchantValue() }}</g:availability>
            <g:price>{{ number_format($product->price_gross_cents / 100, 2, '.', '') }} {{ $product->currency ?: 'EUR' }}</g:price>
            @if (filled($product->brand))
                <g:brand>{{ $product->brand }}</g:brand>
            @endif
            @if (filled($product->sku))
                <g:mpn>{{ $product->sku }}</g:mpn>
                <g:identifier_exists>yes</g:identifier_exists>
            @else
                <g:identifier_exists>no</g:identifier_exists>
            @endif
        </item>
    @endforeach
</channel>
</rss>
