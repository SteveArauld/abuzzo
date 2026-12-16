@if ($lines->isEmpty())
    <div class="tf-mini-cart-items">
        <div class="box-text_empty type-shop_cart">
            <div class="shop-empty_top">
                <div class="image">
                    <img loading="lazy" width="241" height="200" src="{{ asset('assets/images/item/cart-empty.png') }}" alt="">
                </div>
                <p class="text-emp h5">Ihr Warenkorb ist leer</p>
                <a href="{{ route('shop') }}" class="tf-btn rounded-6 animate-btn size2">Maschinen ansehen</a>
            </div>
        </div>
    </div>
@else
    <div class="tf-mini-cart-items">
        @foreach ($lines as $line)
            @php($product = $line['product'])
            <div class="tf-mini-cart-item">
                <a href="{{ route('products.show', [$product->category, $product]) }}" class="tf-mini-cart-image">
                    <img loading="lazy" width="100" height="116" src="{{ asset($product->coverPath() ?? 'assets/images/logo/logo-abruzzo.png') }}" alt="{{ $product->name }}">
                </a>
                <div class="tf-mini-cart-info">
                    <a href="{{ route('products.show', [$product->category, $product]) }}" class="name text-caption fw-medium link-underline text-line-clamp-1">{{ $product->name }}</a>
                    @if ($product->sku)
                        <div class="tf-prd-select text-extra-small">{{ $product->sku }}</div>
                    @endif
                    <div class="price-wrap text-caption fw-medium">
                        <div class="price-new text-primary tf-mini-card-price">
                            {{ $line['line_cents'] === null ? 'Preis auf Anfrage' : \App\Support\Money::format($line['line_cents']) }}
                        </div>
                    </div>
                    <div class="wg-quantity style-small">
                        <button type="button" class="btn-quantity" data-cart-qty data-product-id="{{ $product->id }}" data-qty="{{ $line['quantity'] - 1 }}">
                            <i class="icon icon-Minus fs-10"></i>
                        </button>
                        <input class="quantity-product" type="text" value="{{ $line['quantity'] }}" readonly>
                        <button type="button" class="btn-quantity" data-cart-qty data-product-id="{{ $product->id }}" data-qty="{{ $line['quantity'] + 1 }}">
                            <i class="icon icon-Plus fs-10"></i>
                        </button>
                    </div>
                </div>
                <button type="button" class="btn-action_remove cs-pointer link d-flex" data-cart-remove data-product-id="{{ $product->id }}" aria-label="Entfernen">
                    <i class="icon icon-Close2"></i>
                </button>
            </div>
        @endforeach
    </div>
    <div class="tf-mini-cart-bottom">
        <div class="tf-mini-cart-bottom-wrap">
            <div class="tf-mini-cart-total h5 mb-10">
                <span class="subtotal">Summe</span>
                <span class="total-price" data-cart-total>{{ $total ?? 'Preis auf Anfrage' }}</span>
            </div>
            @if ($unpriced && $total)
                <p class="text-tax text-caption mb-15">Einige Positionen sind auf Anfrage und in der Summe nicht enthalten.</p>
            @else
                <p class="text-tax text-caption mb-15">Lieferung wird bei der Bestellung angegeben. Ein Konto ist nicht nötig.</p>
            @endif
            <a href="{{ route('checkout') }}" class="tf-btn rounded-6 animate-btn size2 w-100">Zur Kasse</a>
        </div>
    </div>
@endif
