@extends('layouts.shop', [
    'title' => __('ui.hero.title').' | '.config('shop.company.legal_name'),
    'description' => __('ui.hero.subtitle'),
    'canonical' => route('home'),
])

@section('content')
    <section class="am-hero">
        <img src="{{ asset('images/catalog/hero-forst.jpg') }}" alt="{{ __('ui.hero.kicker') }}" fetchpriority="high">
        <div class="am-hero-copy">
            <p class="am-kicker">{{ __('ui.hero.kicker') }}</p>
            <h1>{{ __('ui.hero.title') }}</h1>
            <p>{{ __('ui.hero.subtitle') }}</p>
            <div class="am-actions">
                <a class="am-button" href="{{ route('catalog') }}">{{ __('ui.hero.discover') }}</a>
                <a class="am-button am-button-ghost" href="{{ route('quote') }}">{{ __('ui.nav.quote') }}</a>
            </div>
        </div>
    </section>

    <section class="am-section">
        <header class="am-section-head">
            <h2>{{ __('ui.home.categories_title') }}</h2>
            <p>{{ __('ui.home.categories_text') }}</p>
        </header>
        <div class="am-cards">
            @foreach ($categories as $category)
                <article class="am-card">
                    <a href="{{ route('categories.show', $category) }}">
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="960" height="640" loading="lazy">
                        <div>
                            <h3>{{ $category->name }}</h3>
                            <p>{{ $category->summary }}</p>
                            <span>{{ __('ui.home.open_category') }}</span>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="am-section am-band">
        <h2>{{ __('ui.home.advantages_title') }}</h2>
        <ul class="am-advantages">
            @foreach (config('shop.advantages') as $advantage)
                @continue (! $advantage['enabled'])
                <li>
                    <h3>{{ __('ui.advantages.'.$advantage['key'].'.title') }}</h3>
                    <p>{{ __('ui.advantages.'.$advantage['key'].'.text') }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="am-section am-split">
        <div>
            <h2>{{ __('ui.home.company_title') }}</h2>
            <p>{{ __('ui.home.company_text') }}</p>
            <a class="am-text-link" href="{{ route('about') }}">{{ __('ui.nav.company') }}</a>
        </div>
        <img src="{{ asset('images/catalog/saegespaltautomat.jpg') }}" alt="{{ __('ui.nav.catalog') }}" width="960" height="640" loading="lazy">
    </section>

    <section class="am-section am-split" id="kontakt">
        <div>
            <h2>{{ __('ui.home.contact_title') }}</h2>
            <p>{{ __('ui.home.contact_text') }}</p>
            @if (filled(config('shop.company.phone')))
                <a class="am-button am-button-line" href="tel:{{ preg_replace('/\s+/', '', config('shop.company.phone')) }}">{{ config('shop.company.phone') }}</a>
            @endif
            @if (filled(config('shop.company.email')))
                <a class="am-text-link" href="mailto:{{ config('shop.company.email') }}">{{ config('shop.company.email') }}</a>
            @else
                <p>{{ __('ui.form.missing') }} E-Mail, Telefon.</p>
            @endif
            <p><a class="am-text-link" href="{{ route('quote') }}">{{ __('ui.nav.quote') }}</a></p>
        </div>
        @include('partials.inquiry-form', ['type' => 'contact', 'product' => null])
    </section>
@endsection
