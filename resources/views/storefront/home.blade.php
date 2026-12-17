@extends('layouts.storefront')

@section('content')
    @php
        $splitter = $categories->firstWhere('slug', 'holzspalter');
        $chipper = $categories->firstWhere('slug', 'holzhacksler');
        $processor = $categories->firstWhere('slug', 'saegespaltautomaten');
        $generator = $categories->firstWhere('slug', 'diesel-stromerzeuger');
        $featuredCategories = collect([$splitter, $chipper, $processor])->filter()->values();
        $featuredProducts = $categories
            ->flatMap(fn ($category) => $category->products)
            ->unique('id')
            ->sortBy('name')
            ->values();
    @endphp

    <div class="flat-spacing-2 pb-0">
        <div class="container">
            <div class="grid-cls-layout grid-cls-v4">
                <div class="item1 collection-v09 style-v9 has-overlay hover-img">
                    <div class="cls-image img-style">
                        <div class="wow fadeZoomOut h-100">
                            <img loading="eager" width="792" height="613" src="{{ asset('images/hero-showroom.jpg') }}?v=6" alt="Maschinen von Abruzzo Macchine SRL">
                        </div>
                    </div>
                    <div class="cls-content pst-bot center wow fadeInUpBlur">
                        <a href="{{ route('shop') }}" class="tf-btn btn-green gr-2 size2 px-large">Maschinen entdecken</a>
                    </div>
                </div>
                <div class="item2 collection-v09 style-v9 has-overlay hover-img">
                    <div class="cls-image img-style">
                        <div class="wow fadeZoomOut h-100">
                            <img loading="lazy" width="563" height="300" src="{{ asset($splitter?->coverPath() ?? 'images/catalog/holzspalter.jpg') }}" alt="Holzspalter">
                        </div>
                    </div>
                    <div class="cls-content pst-left y-center wow fadeInUpBlur">
                        <div class="content_head">
                            <p class="mini-title text-caption fw-medium">HOLZSPALTER</p>
                            <h3 class="title">Professionelle Spalter</h3>
                            <p class="desc">Vertikal, horizontal und hydraulisch.</p>
                        </div>
                        <a href="{{ $splitter ? route('categories.show', $splitter) : route('shop') }}" class="tf-btn btn-green gr-2 size2 px-large">Kategorie öffnen</a>
                    </div>
                </div>
                <div class="item3 collection-v09 style-v9 has-overlay hover-img">
                    <div class="cls-image img-style">
                        <div class="wow fadeZoomOut h-100">
                            <img loading="lazy" width="563" height="300" src="{{ asset($generator?->coverPath() ?? 'images/catalog/diesel-stromerzeuger.jpg') }}" alt="Stromerzeuger">
                        </div>
                    </div>
                    <div class="cls-content pst-left y-center wow fadeInUpBlur">
                        <div class="content_head">
                            <p class="mini-title text-caption fw-medium">STROMERZEUGER</p>
                            <h3 class="title">Diesel Stromerzeuger</h3>
                            <p class="desc">Aggregate für Betrieb und Notstrom.</p>
                        </div>
                        <a href="{{ $generator ? route('categories.show', $generator) : route('checkout') }}" class="tf-btn btn-green gr-2 size2 px-large">Angebot anfordern</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flat-spacing">
        <div class="container">
            <div class="sect-heading center spacing-bottom-2 wow fadeInUpBlur">
                <h3 class="s-title mb-24">Maschinenprogramm</h3>
                <p class="s-desc">Vier Fachbereiche für Forst, Holzaufbereitung und Energieversorgung.</p>
            </div>
            @if ($categories->isEmpty())
                @include('partials.storefront.catalog-empty', ['message' => __('ui.home.empty_categories')])
            @else
                <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="4" data-mobile-sm="3" data-mobile="2" data-space="16" data-pagination="2" data-pagination-sm="3" data-pagination-md="4" data-pagination-lg="4">
                    <div class="swiper-wrapper">
                        @foreach ($categories as $category)
                            <div class="swiper-slide">
                                <a href="{{ route('categories.show', $category) }}" class="category-v02 style-2 hover-img wow fadeInUpBlur">
                                    <div class="cate-image img-style">
                                        <img loading="lazy" width="180" height="180" src="{{ asset($category->coverPath()) }}" alt="{{ $category->name }}">
                                    </div>
                                    <div class="cate-content">
                                        <p class="cate-name cl-text-main h6 link-underline">{{ $category->name }}</p>
                                        <p class="cate-count text-caption letter-space--1">{{ $category->products->count() }} {{ $category->products->count() === 1 ? 'Maschine' : 'Maschinen' }}</p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="sw-line-default tf-sw-pagination"></div>
                </div>
            @endif
        </div>
    </div>

    <div class="flat-animate-tab">
        <div class="container">
            <div class="sect-heading style-2 spacing-bottom-2 wow fadeInUpBlur">
                <h3>Ausgewählte Maschinen</h3>
                @if ($featuredProducts->isNotEmpty())
                    <div class="col-right overflow-auto text-nowrap">
                        <ul class="list-tab-btn-v4 style-2" role="tablist">
                            @foreach ($featuredCategories as $category)
                                <li class="nav-tab-item" role="presentation">
                                    <a href="#tab-{{ $category->slug }}" data-bs-toggle="tab" @class(['tf-btn-tab fw-medium', 'active' => $loop->first]) role="tab">{{ $category->name }}</a>
                                </li>
                            @endforeach
                            <li class="nav-tab-item" role="presentation">
                                <a href="#tab-all" data-bs-toggle="tab" @class(['tf-btn-tab fw-medium', 'active' => $featuredCategories->isEmpty()]) role="tab">Alle Maschinen</a>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
            @if ($featuredProducts->isEmpty())
                @include('partials.storefront.catalog-empty', ['message' => __('ui.home.empty_products')])
            @else
                <div class="tab-content">
                    @foreach ($featuredCategories as $category)
                        <div @class(['tab-pane', 'active show' => $loop->first]) id="tab-{{ $category->slug }}" role="tabpanel">
                            @include('partials.storefront.product-slider', ['products' => $category->products])
                        </div>
                    @endforeach
                    <div @class(['tab-pane', 'active show' => $featuredCategories->isEmpty()]) id="tab-all" role="tabpanel">
                        @include('partials.storefront.product-slider', ['products' => $featuredProducts])
                    </div>
                </div>
            @endif
        </div>
    </div>

    @include('partials.storefront.box-icons')
@endsection
