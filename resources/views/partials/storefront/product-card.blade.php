@php
    $image = $product->coverPath() ?? 'assets/images/logo/logo-abruzzo.png';
    $hover = $product->hoverPath() ?? $image;
    $url = route('products.show', [$product->category, $product]);
@endphp

@if ($layout === 'slide')
    <div class="swiper-slide">
@endif
<div @class([
    'card-product',
    'card-s3 card-s5 wow fadeInUpBlur' => $layout === 'slide',
    'grid' => $layout === 'grid',
    'product-style_list' => $layout === 'list',
])>
    <div @class(['card-product_wrapper', 'aspect-ratio-1' => $layout === 'slide'])>
        <a href="{{ $url }}" class="product-img">
            <img class="img-product" loading="lazy" width="331" height="389" src="{{ asset($image) }}" alt="{{ $product->name }}">
            @if ($hover !== $image)
                <img class="img-hover" loading="lazy" width="331" height="389" src="{{ asset($hover) }}" alt="{{ $product->name }}">
            @endif
        </a>
        <ul class="product-action_list">
            <li>
                <a href="{{ $url }}" class="hover-tooltip box-icon">
                    <span class="icon icon-EyeStroke"></span>
                    <span class="tooltip">Details</span>
                </a>
            </li>
        </ul>
    </div>
    <div @class(['card-product_info', 'type-center' => $layout !== 'list'])>
        @if ($product->category)
            <p class="text-caption cl-text-7 mb-4">{{ $product->category->name }}</p>
        @endif
        <a href="{{ $url }}" class="name-product fw-medium link-underline">{{ $product->name }}</a>
        @if ($layout !== 'grid')
            <p class="product-summary">{{ $product->cardSummary() }}</p>
        @endif
        <div class="price-wrap">
            <span class="price-new h6 text-primary">{{ $product->grossPrice() ?? __('ui.catalog.price_request') }}</span>
        </div>
        @if ($layout === 'list')
            <button type="button" class="tf-btn style-stroke-5 size3 mt-12" data-add-cart data-product-id="{{ $product->id }}">In den Warenkorb</button>
        @endif
    </div>
    @if ($layout !== 'list')
        <div class="card-product_action">
            <button type="button" class="tf-btn w-100 style-stroke-5 size3" data-add-cart data-product-id="{{ $product->id }}">In den Warenkorb</button>
        </div>
    @endif
</div>
@if ($layout === 'slide')
    </div>
@endif
