<header class="am-header">
    <a class="am-brand" href="{{ route('home') }}">
        <span>Abruzzo</span>
        <small>Macchine SRL</small>
    </a>
    <nav class="am-nav" aria-label="Hauptnavigation">
        <a href="{{ route('catalog') }}">{{ __('ui.nav.catalog') }}</a>
        <a href="{{ route('about') }}">{{ __('ui.nav.company') }}</a>
        <a href="{{ route('contact') }}">{{ __('ui.nav.contact') }}</a>
    </nav>
    <details class="am-menu">
        <summary>{{ __('ui.nav.menu') }}</summary>
        <nav aria-label="Mobilnavigation">
            <a href="{{ route('catalog') }}">{{ __('ui.nav.catalog') }}</a>
            @foreach ($navCategories as $navCategory)
                <a href="{{ route('categories.show', $navCategory) }}">{{ $navCategory->name }}</a>
            @endforeach
            <a href="{{ route('about') }}">{{ __('ui.nav.company') }}</a>
            <a href="{{ route('contact') }}">{{ __('ui.nav.contact') }}</a>
        </nav>
    </details>
    <a class="am-button" href="{{ route('quote') }}">{{ __('ui.nav.quote') }}</a>
</header>
