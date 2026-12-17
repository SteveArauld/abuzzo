<footer class="tf-footer bg-main-26">
    <span class="br-line fake-class top-0"></span>
    <div class="footer-inner">
        <div class="container">
            <div class="footer-inner_wrap">
                <div class="ft-infor">
                    <a href="{{ route('home') }}" class="logo-site">
                        <img loading="lazy" width="260" height="54" src="{{ asset('assets/images/logo/logo-abruzzo-light.png?v=2') }}" alt="Abruzzo Macchine SRL">
                    </a>
                    <p class="text-caption fw-medium text-white_60">{{ __('ui.home.company_text') }}</p>
                    <ul class="list-infor-contact style-2 tf-list vertical gap-15">
                        <li class="infor-contact_item">
                            <span class="ic-w"><i class="icon icon-Phone"></i></span>
                            <a href="tel:+390850000000" class="text-caption fw-medium text-white link-underline">+39 085 000 0000</a>
                        </li>
                        <li class="infor-contact_item">
                            <span class="ic-w"><i class="icon icon-LetterEnvelope"></i></span>
                            <a href="mailto:support@abruzzomacchine.example" class="text-caption fw-medium text-white link-underline">support@abruzzomacchine.example</a>
                        </li>
                    </ul>
                </div>
                <div class="footer-col-block foot-col-link-1 ms-auto">
                    <p class="footer-heading footer-heading-mobile text-white">Maschinen</p>
                    <div class="tf-collapse-content">
                        <ul class="footer-menu-list">
                            <li>
                                <a href="{{ route('shop') }}" class="text-caption fw-medium text-white_60 link-white link-underline">Alle Maschinen</a>
                            </li>
                            @foreach ($navCategories as $category)
                                <li>
                                    <a href="{{ route('categories.show', $category) }}" class="text-caption fw-medium text-white_60 link-white link-underline">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="footer-col-block foot-col-link-2">
                    <p class="footer-heading footer-heading-mobile text-white">Unternehmen</p>
                    <div class="tf-collapse-content">
                        <ul class="footer-menu-list">
                            <li><a href="{{ route('about') }}" class="text-caption fw-medium text-white_60 link-white link-underline">Unternehmen</a></li>
                            <li><a href="{{ route('checkout') }}" class="text-caption fw-medium text-white_60 link-white link-underline">Kasse</a></li>
                            <li><a href="{{ route('pages.impressum') }}" class="text-caption fw-medium text-white_60 link-white link-underline">Impressum</a></li>
                            <li><a href="{{ route('pages.agb') }}" class="text-caption fw-medium text-white_60 link-white link-underline">{{ config('shop.pages.agb') }}</a></li>
                            <li><a href="{{ route('pages.widerruf') }}" class="text-caption fw-medium text-white_60 link-white link-underline">{{ config('shop.pages.widerruf') }}</a></li>
                            <li><a href="{{ route('pages.datenschutz') }}" class="text-caption fw-medium text-white_60 link-white link-underline">{{ config('shop.pages.datenschutz') }}</a></li>
                            <li><a href="{{ route('pages.versand') }}" class="text-caption fw-medium text-white_60 link-white link-underline">Versand</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom_wrap">
                <span class="br-line fake-class top-0 bg-white_20"></span>
                <div class="tf-list gap-15">
                    <div class="tf-languages">
                        <select class="tf-dropdown-select is-openup style-default color-white type-languages text-extra-small" aria-label="Sprache">
                            <option selected>Deutsch</option>
                        </select>
                    </div>
                </div>
                <div class="text-nocopy text-caption text-white">Copyright © {{ date('Y') }} Abruzzo Macchine SRL. Alle Rechte vorbehalten.</div>
                <ul class="method-list" aria-label="Zahlungsmethoden">
                    @foreach (['Visa', 'Mastercard', 'Maestro', 'American Express', 'PayPal', 'Apple Pay', 'Google Pay', 'Klarna', 'Girocard', 'SEPA', 'Überweisung', 'Rechnung'] as $method)
                        <li class="img-method"><span class="method-name">{{ $method }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</footer>
<style>
    .tf-footer .footer-bottom_wrap {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        align-items: center;
        column-gap: 1.5rem;
    }
    .tf-footer .footer-bottom_wrap .text-nocopy {
        width: auto;
        justify-self: center;
        text-align: center;
    }
    .tf-footer .method-list {
        width: auto;
        max-width: 100%;
        min-width: 0;
        justify-self: end;
        justify-content: flex-start;
        flex-wrap: nowrap;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, .45) transparent;
    }
    .method-list .method-name {
        display: inline-flex;
        align-items: center;
        height: 25px;
        padding: 0 8px;
        border-radius: 4px;
        background: #fff;
        color: #1c2430;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
    }
    @media (max-width: 991px) {
        .tf-footer .footer-bottom_wrap {
            grid-template-columns: minmax(0, 1fr);
            row-gap: .85rem;
            justify-items: start;
        }
        .tf-footer .footer-bottom_wrap .text-nocopy,
        .tf-footer .method-list {
            justify-self: start;
            text-align: left;
        }
    }
</style>
