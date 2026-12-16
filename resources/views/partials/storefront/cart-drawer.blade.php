@php($cartPayload = app(\App\Support\Cart::class)->payload())
<div class="offcanvas offcanvas-end popup-shopping-cart" id="shoppingCart">
    <div class="canvas-wrapper">
        <div class="popup-header">
            <div class="heading">
                <h5 class="title fw-semibold">Warenkorb</h5>
                <span class="icon-Close2 link-rotate" data-bs-dismiss="offcanvas"></span>
            </div>
        </div>
        <div class="wrap">
            <div class="tf-mini-cart-wrap">
                <div class="tf-mini-cart-main">
                    <div class="tf-mini-cart-sroll" id="cart-drawer-body" data-cart-base="{{ url('/panier') }}">
                        {!! $cartPayload['html'] !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
