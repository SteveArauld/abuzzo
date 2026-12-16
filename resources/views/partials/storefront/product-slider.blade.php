@if ($products->isEmpty())
    <p class="text-caption cl-text-7">{{ __('ui.catalog.empty') }}</p>
@else
    <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1" data-space="15" data-pagination="1" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
        <div class="swiper-wrapper">
            @foreach ($products as $product)
                @include('partials.storefront.product-card', ['product' => $product, 'layout' => 'slide'])
            @endforeach
        </div>
        <div class="sw-line-default tf-sw-pagination"></div>
    </div>
@endif
