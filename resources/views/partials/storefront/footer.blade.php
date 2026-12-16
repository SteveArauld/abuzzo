@php($company = config('shop.company'))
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
                        @if (filled($company['email'] ?? null))
                            <li class="infor-contact_item">
                                <span class="ic-w"><i class="icon icon-LetterEnvelope"></i></span>
                                <a href="mailto:{{ $company['email'] }}" class="text-caption fw-medium text-white link-underline">{{ $company['email'] }}</a>
                            </li>
                        @endif
                        @if (filled($company['phone'] ?? null))
                            <li class="infor-contact_item">
                                <span class="ic-w"><i class="icon icon-Phone"></i></span>
                                <a href="tel:{{ preg_replace('/\s+/', '', $company['phone']) }}" class="text-caption fw-medium text-white link-underline">{{ $company['phone'] }}</a>
                            </li>
                        @endif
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
                            <li><a href="{{ route('pages.datenschutz') }}" class="text-caption fw-medium text-white_60 link-white link-underline">Datenschutz</a></li>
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
                <div class="text-nocopy text-caption text-white">© {{ date('Y') }} Abruzzo Macchine SRL</div>
            </div>
        </div>
    </div>
</footer>
