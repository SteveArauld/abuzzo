@php
    $image = $product->coverPath() ?? 'assets/images/logo/logo-abruzzo.png';
    $hover = $product->hoverPath() ?? $image;
    $url = route('products.show', [$product->category, $product]);
    $summary = $product->cardSummary();
    $price = $product->grossPrice() ?? __('ui.catalog.price_request');
    $categoryName = $product->category?->name ?? '';
@endphp

@if ($layout === 'slide')
    <div class="swiper-slide">
@endif
<div
    @class([
        'card-product',
        'card-s3 card-s5 wow fadeInUpBlur' => $layout === 'slide',
        'grid' => $layout === 'grid',
        'style-list product-style_list' => $layout === 'list',
    ])
    data-product-id="{{ $product->id }}"
>
    <div @class(['card-product_wrapper', 'aspect-ratio-1' => $layout === 'slide'])>
        <a href="{{ $url }}" class="product-img" tabindex="-1" aria-hidden="true">
            <img class="img-product" loading="lazy" width="331" height="389" src="{{ asset($image) }}" alt="{{ $product->name }}">
            @if ($hover !== $image)
                <img class="img-hover" loading="lazy" width="331" height="389" src="{{ asset($hover) }}" alt="{{ $product->name }}">
            @endif
        </a>
        @if ($layout !== 'list')
            <ul class="product-action_list">
                <li>
                    <button
                        type="button"
                        class="hover-tooltip box-icon"
                        data-add-cart
                        data-product-id="{{ $product->id }}"
                        aria-label="In den Warenkorb"
                    >
                        <span class="icon icon-ShoppingBag"></span>
                        <span class="tooltip">In den Warenkorb</span>
                    </button>
                </li>
                <li>
                    <button
                        type="button"
                        class="hover-tooltip box-icon"
                        data-bs-toggle="modal"
                        data-bs-target="#quickView"
                        data-quick-view
                        data-product-id="{{ $product->id }}"
                        data-product-url="{{ $url }}"
                        data-product-name="{{ $product->name }}"
                        data-product-category="{{ $categoryName }}"
                        data-product-price="{{ $price }}"
                        data-product-summary="{{ $summary }}"
                        data-product-image="{{ asset($image) }}"
                        aria-label="Schnellansicht"
                    >
                        <span class="icon icon-EyeStroke"></span>
                        <span class="tooltip">Schnellansicht</span>
                    </button>
                </li>
            </ul>
        @endif
    </div>
    <div @class(['card-product_info', 'type-center' => $layout !== 'list'])>
        @if ($product->category)
            <p class="text-caption cl-text-7 mb-0">{{ $product->category->name }}</p>
        @endif
        <a href="{{ $url }}" class="name-product fw-medium link-underline">{{ $product->name }}</a>
        @if ($layout === 'list')
            <div class="price-wrap">
                <span class="price-new h6 text-primary">{{ $price }}</span>
            </div>
        @endif
        @if ($layout !== 'grid')
            <p class="description product-summary text-caption cl-text-7 mb-0">{{ $summary }}</p>
        @endif
        @if ($layout !== 'list')
            <div class="price-wrap">
                <span class="price-new h6 text-primary">{{ $price }}</span>
            </div>
        @endif
        @if ($layout === 'list')
            <ul class="product-action_list">
                <li>
                    <button
                        type="button"
                        class="hover-tooltip tooltip-left box-icon"
                        data-add-cart
                        data-product-id="{{ $product->id }}"
                        aria-label="In den Warenkorb"
                    >
                        <span class="icon icon-ShoppingBag"></span>
                        <span class="tooltip">In den Warenkorb</span>
                    </button>
                </li>
                <li>
                    <button
                        type="button"
                        class="hover-tooltip tooltip-left box-icon"
                        data-bs-toggle="modal"
                        data-bs-target="#quickView"
                        data-quick-view
                        data-product-id="{{ $product->id }}"
                        data-product-url="{{ $url }}"
                        data-product-name="{{ $product->name }}"
                        data-product-category="{{ $categoryName }}"
                        data-product-price="{{ $price }}"
                        data-product-summary="{{ $summary }}"
                        data-product-image="{{ asset($image) }}"
                        aria-label="Schnellansicht"
                    >
                        <span class="icon icon-EyeStroke"></span>
                        <span class="tooltip">Schnellansicht</span>
                    </button>
                </li>
            </ul>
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
