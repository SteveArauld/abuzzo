@extends('layouts.shop', [
    'title' => ($product->seo_title ?: $product->name).' | '.$category->name,
    'description' => $product->seo_description ?: $product->merchantDescription(),
    'canonical' => route('products.show', [$category, $product]),
])

@push('structured-data')
    <script type="application/ld+json">{!! \App\Support\ShopInfo::jsonLd($product->structuredData()) !!}</script>
@endpush

@section('content')
    <article class="am-sheet">
        <p class="am-kicker"><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></p>
        <div class="am-sheet-grid">
            <div class="am-gallery">
                @forelse ($product->images as $image)
                    <figure>
                        <img src="{{ asset($image->path) }}" alt="{{ $image->alt ?: $product->name }}" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    </figure>
                @empty
                    <p class="am-photo-missing">{{ __('ui.product.no_image') }}</p>
                @endforelse
            </div>
            <div>
                <h1>{{ $product->name }}</h1>
                @if ($product->brand)
                    <p>{{ __('ui.product.brand') }}: {{ $product->brand }}</p>
                @endif
                @if ($product->sku)
                    <p>{{ __('ui.product.sku') }}: {{ $product->sku }}</p>
                @endif
                @if ($product->grossPrice())
                    <p class="am-price">{{ $product->grossPrice() }} <span>{{ __('ui.product.gross') }}</span></p>
                @endif
                @if ($product->netPrice())
                    <p>{{ $product->netPrice() }} <span>{{ __('ui.product.net') }}</span></p>
                @endif
                @if ($product->tax_rate !== null)
                    <p>{{ __('ui.product.tax') }}: {{ number_format((float) $product->tax_rate, 2, ',', '.') }} %</p>
                @endif
                @if (! $product->grossPrice())
                    <p class="am-price">{{ __('ui.catalog.price_request') }}</p>
                @endif
                <p>{{ __('ui.availability.'.$product->availability->value) }}</p>
                <div class="am-actions">
                    @if ($product->canBePurchasedOnline())
                        <a class="am-button" href="{{ route('quote', ['product' => $product->id, 'intent' => 'order']) }}">{{ __('ui.product.buy') }}</a>
                    @endif
                    <a class="am-button am-button-line" href="{{ route('quote', ['product' => $product->id, 'intent' => 'quote']) }}">{{ __('ui.product.quote') }}</a>
                    @if (filled(config('shop.company.phone')))
                        <a class="am-button am-button-line" href="tel:{{ preg_replace('/\s+/', '', config('shop.company.phone')) }}">{{ __('ui.product.call') }}</a>
                    @endif
                </div>
            </div>
        </div>

        @if ($product->description)
            <section>
                <h2>{{ __('ui.product.specs') }}</h2>
                <div class="am-prose">{!! nl2br(e($product->description)) !!}</div>
            </section>
        @endif

        <section>
            <h2>{{ __('ui.catalog.specs_title') }}</h2>
            <dl class="am-facts">
                @foreach ([
                    'power' => __('ui.product.power'),
                    'dimensions' => __('ui.product.dimensions'),
                    'weight' => __('ui.product.weight'),
                    'work_capacity' => __('ui.product.capacity'),
                    'motorization' => __('ui.product.motorization'),
                    'power_supply' => __('ui.product.supply'),
                    'warranty' => __('ui.product.warranty'),
                ] as $field => $label)
                    @if (filled($product->{$field}))
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $product->{$field} }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
            @if ($product->technical_notes)
                <p>{{ $product->technical_notes }}</p>
            @endif
            @if ($product->delivery_note)
                <h3>{{ __('ui.product.delivery') }}</h3>
                <p>{{ $product->delivery_note }}</p>
            @endif
            @if ($product->documentation_path)
                <p><a class="am-text-link" href="{{ asset($product->documentation_path) }}">{{ __('ui.product.download') }}</a></p>
            @endif
        </section>
    </article>
@endsection
