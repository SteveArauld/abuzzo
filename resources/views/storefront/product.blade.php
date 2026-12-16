@extends('layouts.storefront')

@section('title', $product->name.' — Abruzzo Macchine SRL')
@section('description', $product->merchantDescription() ?: $product->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/drift-basic.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/photoswipe.css') }}">
@endpush

@section('content')
    <script type="application/ld+json">{!! \App\Support\ShopInfo::jsonLd($product->structuredData()) !!}</script>

    <div class="tf-page-title single">
        <div class="container">
            <div class="content">
                <ul class="breadcrumb text-extra-small fw-medium">
                    <li><a href="{{ route('home') }}" class="link-black link-underline">Start</a></li>
                    <li class="br-dot"></li>
                    <li><a href="{{ route('shop') }}" class="link-black link-underline">Maschinen</a></li>
                    <li class="br-dot"></li>
                    <li><a href="{{ route('categories.show', $product->category) }}" class="link-black link-underline">{{ $product->category->name }}</a></li>
                    <li class="br-dot"></li>
                    <li class="cl-text-main">{{ $product->name }}</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="section-product-single tf-main-product section-image-zoom">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="tf-product-media-wrap sticky-top">
                        <div class="product-thumbs-slider style-row row_left">
                            <div class="flat-wrap-media-product">
                                <div dir="ltr" class="swiper tf-product-media-main" id="gallery-swiper-started" data-spacing="0">
                                    <div class="swiper-wrapper">
                                        @forelse ($product->images as $image)
                                            <div class="swiper-slide">
                                                <a href="{{ asset($image->path) }}" target="_blank" class="item" data-pswp-width="1076px" data-pswp-height="1340px">
                                                    <img loading="{{ $loop->first ? 'eager' : 'lazy' }}" width="538" height="670" src="{{ asset($image->path) }}" data-zoom="{{ asset($image->path) }}" alt="{{ $image->alt ?: $product->name }}">
                                                </a>
                                            </div>
                                        @empty
                                            <div class="swiper-slide">
                                                <div class="item">
                                                    <img width="538" height="670" src="{{ asset('assets/images/logo/logo-abruzzo.png') }}" alt="{{ $product->name }}">
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            @if ($product->images->count() > 1)
                                <div dir="ltr" class="swiper tf-product-media-thumbs other-image-zoom" data-direction="vertical" data-preview="5">
                                    <div class="swiper-wrapper stagger-wrap">
                                        @foreach ($product->images as $image)
                                            <div class="swiper-slide stagger-item">
                                                <div class="item">
                                                    <img loading="lazy" width="105" height="130" src="{{ asset($image->path) }}" alt="{{ $image->alt ?: $product->name }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="tf-product-info-wrap position-relative mt-md-0">
                        <div class="tf-zoom-main sticky-top"></div>
                        <div class="tf-product-info-list other-image-zoom">
                            <div class="tf-product-info-heading">
                                <p class="product-infor-badge text-caption cl-text-main fw-medium">
                                    {{ collect([$product->brand, $product->sku])->filter()->implode(' · ') }}
                                </p>
                                <h1 class="product-infor-name h3">{{ $product->name }}</h1>
                                <div class="product-infor-price">
                                    <span class="price-on-sale h4 text-primary">{{ $product->grossPrice() ?? __('ui.catalog.price_request') }}</span>
                                    @if ($product->netPrice())
                                        <span class="text-caption cl-text-7">{{ __('ui.product.net') }} {{ $product->netPrice() }}</span>
                                    @endif
                                </div>
                                <p class="text-caption cl-text-7">{{ __('ui.availability.'.$product->availability->value) }}</p>
                                @if ($product->merchantDescription())
                                    <div class="tf-product-description cl-text-7 letter-space--2">
                                        {!! nl2br(e($product->description)) !!}
                                    </div>
                                @endif
                            </div>
                            <div class="tf-product-total-quantity mb-24">
                                <button type="button" class="tf-btn btn-green gr-2 size2 px-large w-100" data-add-cart data-product-id="{{ $product->id }}">
                                    In den Warenkorb
                                </button>
                            </div>
                            <div class="tf-product-accordion" id="prdDes">
                                <div class="widget-accordion">
                                    <div class="accordion-title current" data-bs-target="#specs" data-bs-toggle="collapse" aria-expanded="true" aria-controls="specs" role="button">
                                        <span>{{ __('ui.product.specs') }}</span>
                                        <span class="icon icon-ArrowCaretDown"></span>
                                    </div>
                                    <div id="specs" class="collapse show" data-bs-parent="#prdDes">
                                        <div class="accordion-body">
                                            <ul class="tf-list vertical gap-8">
                                                @foreach ($product->specs ?? [] as $label => $value)
                                                    <li class="d-flex justify-content-between gap-16">
                                                        <span class="fw-medium">{{ $label }}</span>
                                                        <span class="cl-text-7 text-end">{{ $value }}</span>
                                                    </li>
                                                @endforeach
                                                @foreach ([
                                                    'power' => $product->power,
                                                    'dimensions' => $product->dimensions,
                                                    'weight' => $product->weight,
                                                    'capacity' => $product->work_capacity,
                                                    'motorization' => $product->motorization,
                                                    'supply' => $product->power_supply,
                                                ] as $label => $value)
                                                    @if (filled($value) && ($product->specs ?? []) === [])
                                                        <li class="d-flex justify-content-between gap-16">
                                                            <span class="fw-medium">{{ __('ui.product.'.$label) }}</span>
                                                            <span class="cl-text-7 text-end">{{ $value }}</span>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <div class="flat-spacing pt-0">
            <div class="container">
                <div class="sect-heading center spacing-bottom-2">
                    <h3 class="s-title">Weitere Maschinen</h3>
                </div>
                @include('partials.storefront.product-slider', ['products' => $related])
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/plugin/drift.min.js') }}"></script>
    <script src="{{ asset('assets/js/zoom.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/photoswipe-lightbox.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/photoswipe.umd.min.js') }}"></script>
@endpush
