@extends('layouts.storefront')

@section('title', 'Kasse — Abruzzo Macchine SRL')
@section('description', 'Bestellung ohne Konto. Geben Sie Ihre Angaben und den Lieferort an.')

@push('styles')
    <style>
        .tf-checkout-cart-main .checkout-step-body {
            display: block;
            min-width: 0;
            padding-left: 36px;
            padding-bottom: 24px;
        }

        .tf-checkout-cart-main .checkout-step-body .box-ip-checkout,
        .tf-checkout-cart-main .checkout-step-body .form-content,
        .tf-checkout-cart-main .checkout-step-body .tf-grid-layout,
        .tf-checkout-cart-main .checkout-step-body .tf-field {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .tf-checkout-cart-main .checkout-step-body .form-content {
            grid-template-columns: minmax(0, 1fr);
        }

        .tf-checkout-cart-main .checkout-step-body .tf-field {
            place-items: stretch;
        }

        .tf-checkout-cart-main .checkout-step-body .tf-field-input,
        .tf-checkout-cart-main .checkout-step-body textarea {
            width: 100%;
        }

        @media (min-width: 576px) {
            .tf-checkout-cart-main .checkout-step-body .tf-grid-layout.sm-col-2 {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }
        }

        #delivery-address {
            margin-top: 16px;
        }
    </style>
@endpush

@section('content')
    <div class="tf-page-title-2 flat-spacing-2">
        <div class="container">
            <div class="content">
                <ul class="breadcrumb h5 fs-15">
                    <li><a href="{{ route('home') }}" class="link-underline">HOME</a></li>
                    <li>/</li>
                    <li>KASSE</li>
                </ul>
                <h3 class="text-center lh_100">{{ $order ? 'Bestellung aufgenommen' : 'Kasse' }}</h3>
            </div>
        </div>
    </div>

    <div class="flat-spacing pt-0">
        <div class="container">
            @if ($order)
                <div class="box-ip-checkout mx-auto" style="max-width: 760px;">
                    <h6 class="title">Vielen Dank, {{ $order->name }}.</h6>
                    <p class="text-body-s mb-16" role="status">Ihre Bestellung {{ $order->number }} wurde aufgenommen.</p>
                    @if (session('customer_mailed'))
                        <p class="text-caption cl-text-7 mb-8">Eine Bestätigung wurde an {{ $order->email }} gesendet.</p>
                    @else
                        <p class="text-caption cl-text-7 mb-8">Bitte notieren Sie die Bestellnummer {{ $order->number }}. Die Bestätigung per E-Mail konnte nicht zugestellt werden.</p>
                    @endif
                    @if (session('admin_mailed'))
                        <p class="text-caption cl-text-7 mb-16">Der Shop hat die Bestellung ebenfalls erhalten.</p>
                    @endif
                    <ul class="list-order-product">
                        @foreach ($order->items as $item)
                            <li class="order-item">
                                <div class="content">
                                    <div class="info">
                                        <p class="name text-caption fw-medium cl-text-main">{{ $item->quantity }} × {{ $item->name }}</p>
                                        @if ($item->sku)
                                            <span class="variant text-extra-small fw-medium text-black_60">{{ $item->sku }}</span>
                                        @endif
                                    </div>
                                    <span class="price text-caption fw-medium">{{ $item->formattedLinePrice() ?? 'Preis auf Anfrage' }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-caption fw-medium mt-16">Summe: {{ $order->formattedTotal() ?? 'Preis auf Anfrage' }}</p>
                    <p class="text-caption cl-text-7 mt-12">
                        @if ($order->deliver_to_billing)
                            Lieferung an {{ $order->street }}, {{ $order->postal_code }} {{ $order->city }}, {{ $order->country }}.
                        @else
                            Lieferung an {{ $order->delivery_name }}, {{ $order->delivery_street }}, {{ $order->delivery_postal_code }} {{ $order->delivery_city }}, {{ $order->delivery_country }}.
                        @endif
                    </p>
                    <a href="{{ route('shop') }}" class="tf-btn btn-green gr-2 size2 mt-24">Weiter einkaufen</a>
                </div>
            @else
                <div class="row gy-30">
                    <div class="col-lg-7">
                        <form id="checkout-form" class="tf-checkout-cart-main @if ($summary['count'] < 1) d-none @endif" method="post" action="{{ route('orders.store') }}">
                            @csrf
                            @if ($errors->any())
                                <div class="mb-16" role="alert">
                                    <ul class="tf-list vertical gap-6">
                                        @foreach ($errors->all() as $error)
                                            <li class="text-caption text-primary">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="list-step-routine">
                                <div class="step-rountine_item active">
                                    <span class="line-step"><span class="prg-line"></span></span>
                                    <div class="step-title">
                                        <span class="number-order">1</span>
                                        <h6 class="mb-0">Angaben zur Bestellung</h6>
                                    </div>
                                    <div class="checkout-step-body">
                                        <div class="box-ip-checkout">
                                            <div class="form-content gap-15">
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="name" name="name" value="{{ old('name') }}" placeholder=" " required autocomplete="name">
                                                    <label class="tf-field-label" for="name">Name</label>
                                                </fieldset>
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder=" " required autocomplete="email">
                                                    <label class="tf-field-label" for="email">E-Mail</label>
                                                </fieldset>
                                                <div class="tf-grid-layout gap-16 sm-col-2">
                                                    <fieldset class="tf-field style-2">
                                                        <input class="tf-field-input tf-input" id="phone" name="phone" value="{{ old('phone') }}" placeholder=" " autocomplete="tel">
                                                        <label class="tf-field-label" for="phone">Telefon</label>
                                                    </fieldset>
                                                    <fieldset class="tf-field style-2">
                                                        <input class="tf-field-input tf-input" id="company" name="company" value="{{ old('company') }}" placeholder=" " autocomplete="organization">
                                                        <label class="tf-field-label" for="company">Firma</label>
                                                    </fieldset>
                                                </div>
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="street" name="street" value="{{ old('street') }}" placeholder=" " required autocomplete="street-address">
                                                    <label class="tf-field-label" for="street">Straße und Hausnummer</label>
                                                </fieldset>
                                                <div class="tf-grid-layout gap-16 sm-col-2">
                                                    <fieldset class="tf-field style-2">
                                                        <input class="tf-field-input tf-input" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" placeholder=" " required autocomplete="postal-code">
                                                        <label class="tf-field-label" for="postal_code">Postleitzahl</label>
                                                    </fieldset>
                                                    <fieldset class="tf-field style-2">
                                                        <input class="tf-field-input tf-input" id="city" name="city" value="{{ old('city') }}" placeholder=" " required autocomplete="address-level2">
                                                        <label class="tf-field-label" for="city">Ort</label>
                                                    </fieldset>
                                                </div>
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="country" name="country" value="{{ old('country', 'Deutschland') }}" placeholder=" " required autocomplete="country-name">
                                                    <label class="tf-field-label" for="country">Land</label>
                                                </fieldset>
                                                <fieldset class="tf-field style-2">
                                                    <textarea class="tf-field-input tf-input" id="message" name="message" rows="4" placeholder=" ">{{ old('message') }}</textarea>
                                                    <label class="tf-field-label" for="message">Nachricht</label>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="step-rountine_item active">
                                    <div class="step-title">
                                        <span class="number-order">2</span>
                                        <h6 class="mb-0">Lieferort</h6>
                                    </div>
                                    <div class="checkout-step-body">
                                        <div class="checkbox-wrap">
                                            <input class="tf-check" type="checkbox" id="deliver-to-billing" name="deliver_to_billing" value="1" @checked($sameAddress)>
                                            <label for="deliver-to-billing">An die oben angegebene Adresse liefern</label>
                                        </div>
                                        <div id="delivery-address" @class(['box-ip-checkout', 'd-none' => $sameAddress])>
                                            <p class="text-caption cl-text-7 mb-16">Anderer Lieferort</p>
                                            <div class="form-content gap-15">
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="delivery_name" name="delivery_name" value="{{ old('delivery_name') }}" placeholder=" " autocomplete="name">
                                                    <label class="tf-field-label" for="delivery_name">Name</label>
                                                </fieldset>
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="delivery_phone" name="delivery_phone" value="{{ old('delivery_phone') }}" placeholder=" " autocomplete="tel">
                                                    <label class="tf-field-label" for="delivery_phone">Telefon</label>
                                                </fieldset>
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="delivery_street" name="delivery_street" value="{{ old('delivery_street') }}" placeholder=" " autocomplete="street-address">
                                                    <label class="tf-field-label" for="delivery_street">Straße und Hausnummer</label>
                                                </fieldset>
                                                <div class="tf-grid-layout gap-16 sm-col-2">
                                                    <fieldset class="tf-field style-2">
                                                        <input class="tf-field-input tf-input" id="delivery_postal_code" name="delivery_postal_code" value="{{ old('delivery_postal_code') }}" placeholder=" " autocomplete="postal-code">
                                                        <label class="tf-field-label" for="delivery_postal_code">Postleitzahl</label>
                                                    </fieldset>
                                                    <fieldset class="tf-field style-2">
                                                        <input class="tf-field-input tf-input" id="delivery_city" name="delivery_city" value="{{ old('delivery_city') }}" placeholder=" " autocomplete="address-level2">
                                                        <label class="tf-field-label" for="delivery_city">Ort</label>
                                                    </fieldset>
                                                </div>
                                                <fieldset class="tf-field style-2">
                                                    <input class="tf-field-input tf-input" id="delivery_country" name="delivery_country" value="{{ old('delivery_country', 'Deutschland') }}" placeholder=" " autocomplete="country-name">
                                                    <label class="tf-field-label" for="delivery_country">Land</label>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="tf-btn animate-btn size3 rounded-6 w-100">Bestellung absenden</button>
                        </form>
                        <div id="checkout-empty" @class(['d-none' => $summary['count'] > 0])>
                            <p class="text-body-s cl-text-7">Legen Sie zuerst Maschinen in den Warenkorb. Ein Konto ist dafür nicht nötig.</p>
                            <a href="{{ route('shop') }}" class="tf-btn btn-green gr-2 size2 mt-16">Maschinen entdecken</a>
                        </div>
                        <p class="text-caption cl-text-7 mt-16">
                            <a href="{{ route('pages.agb') }}" class="link-underline">{{ config('shop.pages.agb') }}</a>,
                            <a href="{{ route('pages.widerruf') }}" class="link-underline">{{ config('shop.pages.widerruf') }}</a>,
                            <a href="{{ route('pages.datenschutz') }}" class="link-underline">{{ config('shop.pages.datenschutz') }}</a>
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="tf-page-cart-sidebar">
                            <div class="cart-box order-box">
                                <h6 class="title cl-text-main">Warenkorb</h6>
                                <div id="checkout-lines">
                                    {!! $summary['checkout'] !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
