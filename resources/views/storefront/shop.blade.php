@extends('layouts.storefront')

@section('title', ($activeCategory->name ?? 'Maschinenkatalog').' — Abruzzo Macchine SRL')

@section('content')
    <div class="tf-page-title-3 flat-spacing-10">
        <div class="bg-img-item">
            <img loading="lazy" width="1920" height="478" src="{{ asset('assets/images/item/page-title-bg.jpg') }}" alt="">
        </div>
        <div class="container position-relative z-1">
            <div class="content">
                <ul class="breadcrumb font-bricolage text-caption fw-medium">
                    <li><a href="{{ route('home') }}" class="link-black link-underline">HOME</a></li>
                    <li class="cl-text-main">/</li>
                    <li class="cl-text-main">{{ $activeCategory->name ?? 'MASCHINEN' }}</li>
                </ul>
                <h2 class="title-page">{{ $activeCategory->name ?? 'Maschinenkatalog' }}</h2>
                <p class="desc-page text-caption">
                    {{ $activeCategory->summary ?? 'Holzspalter, Holzhäcksler, Sägespaltautomaten und Diesel Stromerzeuger für den professionellen Einsatz.' }}
                </p>
            </div>
        </div>
    </div>

    <div class="flat-spacing-mix-1">
        <div class="container">
            <div class="tf-shop-control sticky-top no-offset">
                <div class="col-left">
                    <a href="#filterShop" data-bs-toggle="offcanvas" class="tf-btn-filter">
                        <span class="text">{{ __('ui.catalog.filters') }}</span>
                        <span class="icon icon-Filter"></span>
                    </a>
                    <div class="count-text">{{ $products->count() }} {{ $products->count() === 1 ? 'Maschine' : 'Maschinen' }}</div>
                </div>
                <div class="col-right">
                    <ul class="tf-control-layout">
                        <li class="tf-view-layout-switch sw-layout-list list-layout" data-value-layout="list"><i class="icon-List"></i></li>
                        <li class="tf-view-layout-switch sw-layout-2" data-value-layout="tf-col-2"><i class="icon-Grid2Col"></i></li>
                        <li class="tf-view-layout-switch sw-layout-3 d-none d-md-flex" data-value-layout="tf-col-3"><i class="icon-Grid3Col"></i></li>
                        <li class="tf-view-layout-switch sw-layout-4 active d-none d-lg-flex" data-value-layout="tf-col-4"><i class="icon-Grid4Col"></i></li>
                    </ul>
                    <form method="get" action="{{ $activeCategory ? route('categories.show', $activeCategory) : route('shop') }}">
                        @foreach (request()->except('sort') as $key => $value)
                            @if (is_string($value) && $value !== '')
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach
                        <label class="tf-dropdown-sort" for="shop-sort">
                            <select id="shop-sort" name="sort" class="text-caption" onchange="this.form.submit()">
                                <option value="">{{ __('ui.sort.name') }}</option>
                                <option value="name_desc" @selected(($filters['sort'] ?? '') === 'name_desc')>Name, Z–A</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>{{ __('ui.sort.price_asc') }}</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>{{ __('ui.sort.price_desc') }}</option>
                            </select>
                        </label>
                    </form>
                </div>
            </div>

            <div class="wrapper-control-shop gridLayout-wrapper">
                @if ($products->isEmpty())
                    <p class="text-body-s cl-text-7 py-4">{{ __('ui.catalog.empty') }}</p>
                    <p class="text-caption"><a href="{{ route('checkout') }}" class="link-underline">{{ __('ui.catalog.empty_action') }}</a></p>
                @endif

                <div class="tf-list-layout wrapper-shop" id="listLayout" style="display: none;">
                    @foreach ($products as $product)
                        @include('partials.storefront.product-card', ['product' => $product, 'layout' => 'list'])
                    @endforeach
                </div>
                <div class="wrapper-shop tf-grid-layout tf-col-4" id="gridLayout">
                    @foreach ($products as $product)
                        @include('partials.storefront.product-card', ['product' => $product, 'layout' => 'grid'])
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @include('partials.storefront.box-icons')

    <div class="offcanvas offcanvas-start canvas-filter" id="filterShop">
        <div class="canvas-wrapper">
            <div class="canvas-header">
                <div class="wrap-header">
                    <div class="h6 title"><i class="icon icon-Filter fs-24"></i> {{ __('ui.catalog.filters') }}</div>
                    <span class="icon-Close link-rotate close-filter" data-bs-dismiss="offcanvas"></span>
                </div>
            </div>
            <div class="canvas-body">
                <form method="get" action="{{ $activeCategory ? route('categories.show', $activeCategory) : route('shop') }}" class="d-grid gap-20">
                    @if (! $activeCategory)
                        <div class="widget-facet">
                            <p class="text-uppercase fw-medium mb-12">Kategorie</p>
                            <select name="category" class="form-select">
                                <option value="">{{ __('ui.filters.all') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="widget-facet">
                        <p class="text-uppercase fw-medium mb-12">Suche</p>
                        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Name, Marke, Referenz">
                    </div>

                    @if (isset($availableFilters['brand']) && count($availableFilters['brand']) > 0)
                        <div class="widget-facet">
                            <p class="text-uppercase fw-medium mb-12">{{ __('ui.filters.brand') }}</p>
                            <select name="brand" class="form-select">
                                <option value="">{{ __('ui.filters.all') }}</option>
                                @foreach ($availableFilters['brand'] as $brand)
                                    <option value="{{ $brand }}" @selected(($filters['brand'] ?? '') === $brand)>{{ $brand }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @foreach (['power', 'motorization', 'work_capacity', 'power_supply', 'availability'] as $key)
                        @continue(! isset($availableFilters[$key]))
                        <div class="widget-facet">
                            <p class="text-uppercase fw-medium mb-12">{{ __('ui.filters.'.$key) }}</p>
                            <select name="{{ $key }}" class="form-select">
                                <option value="">{{ __('ui.filters.all') }}</option>
                                @foreach ($availableFilters[$key] as $value)
                                    <option value="{{ $value }}" @selected(request($key) === $value)>{{ $key === 'availability' ? __('ui.availability.'.$value) : $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach

                    @if (isset($availableFilters['price']))
                        <div class="widget-facet">
                            <p class="text-uppercase fw-medium mb-12">{{ __('ui.filters.price') }}</p>
                            <div class="d-grid gap-10">
                                <input type="number" min="0" step="1" name="price_min" value="{{ $filters['price_min'] }}" class="form-control" placeholder="{{ __('ui.filters.price_min') }}">
                                <input type="number" min="0" step="1" name="price_max" value="{{ $filters['price_max'] }}" class="form-control" placeholder="{{ __('ui.filters.price_max') }}">
                            </div>
                        </div>
                    @endif

                    <button type="submit" class="tf-btn btn-green gr-2 size2 w-100">{{ __('ui.catalog.apply') }}</button>
                    <a href="{{ $activeCategory ? route('categories.show', $activeCategory) : route('shop') }}" class="text-caption link-underline">{{ __('ui.catalog.reset') }}</a>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const shopGrid = document.getElementById('gridLayout');
        const shopList = document.getElementById('listLayout');
        let shopLayoutChosen = false;

        function shopLayoutForWidth() {
            if (window.innerWidth < 360) {
                return 'tf-col-1';
            }
            if (window.innerWidth < 768) {
                return 'tf-col-2';
            }
            if (window.innerWidth < 1200) {
                return 'tf-col-3';
            }

            return 'tf-col-4';
        }

        function applyShopLayout(layout) {
            document.querySelectorAll('.tf-view-layout-switch').forEach((item) => {
                item.classList.toggle('active', item.dataset.valueLayout === layout);
            });
            if (layout === 'list') {
                shopList.style.display = '';
                shopGrid.style.display = 'none';
                return;
            }
            shopList.style.display = 'none';
            shopGrid.style.display = '';
            shopGrid.className = 'wrapper-shop tf-grid-layout ' + layout;
        }

        document.querySelectorAll('.tf-view-layout-switch').forEach((button) => {
            button.addEventListener('click', () => {
                shopLayoutChosen = true;
                applyShopLayout(button.dataset.valueLayout);
            });
        });

        applyShopLayout(shopLayoutForWidth());
        window.addEventListener('resize', () => {
            if (! shopLayoutChosen && shopGrid.style.display !== 'none') {
                applyShopLayout(shopLayoutForWidth());
            }
        });
    </script>
@endpush
