@if ($lines->isEmpty())
    <p class="text-caption cl-text-7">Ihr Warenkorb ist leer.</p>
    <a href="{{ route('shop') }}" class="tf-btn btn-green gr-2 size2 w-100 mt-16">Maschinen entdecken</a>
@else
    <ul class="list-order-product">
        @foreach ($lines as $line)
            @php($product = $line['product'])
            <li class="order-item">
                <figure class="img-product">
                    <img src="{{ asset($product->coverPath() ?? 'assets/images/logo/logo-abruzzo.png') }}" alt="{{ $product->name }}">
                </figure>
                <div class="content">
                    <div class="info">
                        <p class="name text-caption fw-medium cl-text-main">{{ $product->name }}</p>
                        @if ($product->sku)
                            <span class="variant text-extra-small fw-medium text-black_60">{{ $product->sku }}</span>
                        @endif
                        <div class="wg-quantity style-small mt-8">
                            <button type="button" class="btn-quantity" data-cart-qty data-product-id="{{ $product->id }}" data-qty="{{ $line['quantity'] - 1 }}">
                                <i class="icon icon-Minus fs-10"></i>
                            </button>
                            <input class="quantity-product" type="text" value="{{ $line['quantity'] }}" readonly>
                            <button type="button" class="btn-quantity" data-cart-qty data-product-id="{{ $product->id }}" data-qty="{{ $line['quantity'] + 1 }}">
                                <i class="icon icon-Plus fs-10"></i>
                            </button>
                        </div>
                    </div>
                    <span class="price text-caption fw-medium">{{ $line['line_cents'] === null ? 'Preis auf Anfrage' : \App\Support\Money::format($line['line_cents']) }}</span>
                </div>
            </li>
        @endforeach
    </ul>
    <div class="tf-mini-cart-total h5 mt-16">
        <span class="subtotal">Summe</span>
        <span class="total-price" data-cart-total>{{ $total ?? 'Preis auf Anfrage' }}</span>
    </div>
    @if ($unpriced && $total)
        <p class="text-caption cl-text-7 mt-8">Einige Positionen sind auf Anfrage und in der Summe nicht enthalten.</p>
    @endif
@endif
