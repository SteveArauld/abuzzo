<div class="tf-topbar bg-main-26 sm-d-none">
    <span class="br-line fake-class bottom-0 bg-white_10"></span>
    <div class="container-full">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="tf-btn-swiper-main">
                    <div class="text-white fs-18 nav-prev-swiper">
                        <i class="icon icon-ArrowCaretLeft"></i>
                    </div>
                    <div dir="ltr" class="swiper tf-swiper swiper-topbar" data-touch="false" data-auto="true" data-loop="true" data-speed="1500">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="text-adver text-white text-caption">
                                    Professionelle Maschinen für Forstwirtschaft und Industrie
                                    <span class="br-line bg-white"></span>
                                    <a href="{{ route('shop') }}" class="fw-semibold link-underline">Maschinen entdecken</a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="text-adver text-white text-caption">
                                    Bestellung ohne Konto, direkt aus dem Warenkorb.
                                    <span class="br-line bg-white"></span>
                                    <a href="{{ route('checkout') }}" class="fw-semibold link-underline">Zur Kasse</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-white fs-18 nav-next-swiper">
                        <i class="icon icon-ArrowCaretRight"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="tf-list justify-content-end">
                    <div class="tf-languages">
                        <select class="tf-dropdown-select style-default color-white type-languages text-caption" aria-label="Sprache">
                            <option selected>Deutsch</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .tf-topbar .tf-btn-swiper-main {
        width: 100%;
        max-width: none;
        margin: 0;
    }
    .tf-topbar .swiper-topbar .text-adver {
        justify-content: flex-start;
        text-align: left;
    }
</style>

<header class="tf-header header-v3">
    <div class="header-inner bg-main-26">
        <div class="container">
            <div class="header-inner_wrap">
                <div class="header-left d-flex">
                    <div class="box-btn-open-menu d-flex d-xl-none">
                        <a href="#mobileMenu" data-bs-toggle="offcanvas" class="d-xl-none text-white">
                            <i class="icon icon-OpenMenu fs-24"></i>
                        </a>
                    </div>
                    <a href="{{ route('home') }}" class="logo-site xl-d-none">
                        <img width="260" height="54" src="{{ asset('assets/images/logo/logo-abruzzo-light.png?v=2') }}" alt="Abruzzo Macchine SRL">
                    </a>
                </div>
                <div class="header-center">
                    <a href="{{ route('home') }}" class="logo-site d-xl-none">
                        <img width="260" height="54" src="{{ asset('assets/images/logo/logo-abruzzo-light.png?v=2') }}" alt="Abruzzo Macchine SRL">
                    </a>
                    <form action="{{ route('shop') }}" method="get" class="form-category-search d-none d-xl-flex">
                        <div class="form-content">
                            <input type="search" name="q" value="{{ request('q') }}" class="text-caption" placeholder="Maschinen suchen">
                            <button type="submit" class="btn-action_submit link">
                                <i class="icon icon-Search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="header-right">
                    <ul class="nav-icon-list tf-list justify-content-end">
                        <li class="d-xl-none">
                            <a href="{{ route('shop') }}" class="nav-icon-item text-white link">
                                <i class="icon icon-Search"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#shoppingCart" data-bs-toggle="offcanvas" class="nav-icon-item text-white link has-number">
                                <i class="icon icon-ShoppingBag"></i>
                                <span class="number-order" data-cart-count @if ($cartCount < 1) hidden @endif>{{ $cartCount }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="header-bottom d-none d-xl-block position-relative">
        <span class="br-line fake-class bottom-0"></span>
        <div class="container">
            <div class="header-bottom_wrap">
                <div class="header-left">
                    <div class="nav-category-wrap xl-d-none main-action-active">
                        <div class="btn-nav-drop style-2 btn-active">
                            <i class="icon icon-Browse"></i>
                            <span class="fw-medium">KATEGORIEN</span>
                        </div>
                        <ul class="box-nav-category active-item">
                            <li>
                                <a href="{{ route('shop') }}" class="nav-category_link">Alle Maschinen</a>
                            </li>
                            @foreach ($navCategories as $category)
                                <li>
                                    <a href="{{ route('categories.show', $category) }}" class="nav-category_link">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <nav class="box-navigation">
                        <ul class="box-nav-menu">
                            <li class="menu-item">
                                <a href="{{ route('home') }}" class="item-link">
                                    <span class="text">Start</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('shop') }}" class="item-link">
                                    <span class="text">Maschinen</span>
                                    <i class="icon icon-ArrowCaretDown"></i>
                                </a>
                                <div class="sub-menu">
                                    <ul class="sub-menu_list">
                                        <li>
                                            <a href="{{ route('shop') }}" class="sub-menu_link text-caption">
                                                <span class="text">Alle Maschinen</span>
                                            </a>
                                        </li>
                                        @foreach ($navCategories as $category)
                                            <li>
                                                <a href="{{ route('categories.show', $category) }}" class="sub-menu_link text-caption">
                                                    <span class="text">{{ $category->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('about') }}" class="item-link">
                                    <span class="text">Unternehmen</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('checkout') }}" class="item-link">
                                    <span class="text">Kasse</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
