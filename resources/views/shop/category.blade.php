@extends('layouts.shop', [
    'title' => $category->seo_title ?: $category->name,
    'description' => $category->seo_description,
    'canonical' => route('categories.show', $category),
])

@section('content')
    <section class="am-banner">
        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="1600" height="700">
        <div>
            <p class="am-kicker">{{ __('ui.nav.catalog') }}</p>
            <h1>{{ $category->name }}</h1>
            <p>{{ $category->introduction }}</p>
        </div>
    </section>

    <section class="am-section am-catalog">
        @if ($filters !== [])
            <form class="am-filters" method="get" action="{{ route('categories.show', $category) }}">
                <h2>{{ __('ui.catalog.filters') }}</h2>
                @if (isset($filters['price']))
                    <fieldset>
                        <legend>{{ __('ui.filters.price') }}</legend>
                        <label>{{ __('ui.filters.price_min') }}
                            <input type="number" name="price_min" min="0" step="1" value="{{ request('price_min') }}">
                        </label>
                        <label>{{ __('ui.filters.price_max') }}
                            <input type="number" name="price_max" min="0" step="1" value="{{ request('price_max') }}">
                        </label>
                    </fieldset>
                @endif
                @foreach (['brand', 'power', 'motorization', 'work_capacity', 'power_supply', 'availability'] as $key)
                    @continue (! isset($filters[$key]))
                    <label>{{ __('ui.filters.'.$key) }}
                        <select name="{{ $key }}">
                            <option value="">{{ __('ui.filters.all') }}</option>
                            @foreach ($filters[$key] as $value)
                                <option value="{{ $value }}" @selected(request($key) === $value)>
                                    {{ $key === 'availability' ? __('ui.availability.'.$value) : $value }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                @endforeach
                <label>{{ __('ui.catalog.sort') }}
                    <select name="sort">
                        <option value="name" @selected(request('sort', 'name') === 'name')>{{ __('ui.sort.name') }}</option>
                        @if (in_array('price', $category->filter_keys ?? [], true))
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('ui.sort.price_asc') }}</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('ui.sort.price_desc') }}</option>
                        @endif
                        @if (in_array('power', $category->filter_keys ?? [], true))
                            <option value="power" @selected(request('sort') === 'power')>{{ __('ui.sort.power') }}</option>
                        @endif
                    </select>
                </label>
                <button class="am-button" type="submit">{{ __('ui.catalog.apply') }}</button>
                <a href="{{ route('categories.show', $category) }}">{{ __('ui.catalog.reset') }}</a>
            </form>
        @endif

        <div>
            @if ($products->total() === 0)
                <div class="am-empty">
                    <p>{{ __('ui.catalog.empty') }}</p>
                    <p>{{ __('ui.catalog.empty_action') }}</p>
                    <a class="am-button" href="{{ route('quote') }}">{{ __('ui.nav.quote') }}</a>
                </div>
            @else
                <p class="am-count">{{ trans_choice('ui.catalog.count', $products->total(), ['count' => $products->total()]) }}</p>
                <div class="am-grid">
                    @foreach ($products as $product)
                        <article class="am-product">
                            <a href="{{ route('products.show', [$category, $product]) }}">
                                @if ($image = $product->images->first())
                                    <img src="{{ asset($image->path) }}" alt="{{ $image->alt ?: $product->name }}" loading="lazy">
                                @else
                                    <p class="am-photo-missing">{{ __('ui.product.no_image') }}</p>
                                @endif
                                @if ($product->brand)
                                    <p class="am-kicker">{{ $product->brand }}</p>
                                @endif
                                <h2>{{ $product->name }}</h2>
                                <p class="am-price">
                                    @if ($product->grossPrice())
                                        {{ $product->grossPrice() }}
                                    @else
                                        {{ __('ui.catalog.price_request') }}
                                    @endif
                                </p>
                            </a>
                        </article>
                    @endforeach
                </div>
                {{ $products->links('shop.pagination') }}
            @endif
        </div>
    </section>

    <section class="am-section">
        <h2>{{ __('ui.catalog.specs_title') }}</h2>
        <p>{{ __('ui.catalog.specs_text') }}</p>
        <ul class="am-spec-list">
            @foreach ($category->filter_keys ?? [] as $key)
                @continue (in_array($key, ['price', 'availability'], true))
                <li>{{ __('ui.filters.'.$key) }}</li>
            @endforeach
        </ul>
    </section>
@endsection
