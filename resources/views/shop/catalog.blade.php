@extends('layouts.shop', [
    'title' => __('ui.catalog.title').' | '.config('shop.company.legal_name'),
    'description' => __('ui.catalog.intro'),
    'canonical' => route('catalog'),
])

@section('content')
    <section class="am-page-intro">
        <p class="am-kicker">{{ config('shop.company.legal_name') }}</p>
        <h1>{{ __('ui.catalog.title') }}</h1>
        <p>{{ __('ui.catalog.intro') }}</p>
    </section>
    <section class="am-section">
        <div class="am-cards">
            @foreach ($categories as $category)
                <article class="am-card">
                    <a href="{{ route('categories.show', $category) }}">
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="960" height="640" loading="lazy">
                        <div>
                            <h2>{{ $category->name }}</h2>
                            <p>{{ $category->summary }}</p>
                            <span>{{ __('ui.home.open_category') }}</span>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
