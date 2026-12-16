<footer class="am-footer">
    <div>
        <strong>{{ config('shop.company.legal_name') }}</strong>
        <p>{{ config('shop.company.country') }} · {{ config('shop.company.market') }}</p>
        @if (filled(config('shop.company.phone')))
            <a href="tel:{{ preg_replace('/\s+/', '', config('shop.company.phone')) }}">{{ config('shop.company.phone') }}</a>
        @endif
        @if (filled(config('shop.company.email')))
            <a href="mailto:{{ config('shop.company.email') }}">{{ config('shop.company.email') }}</a>
        @endif
    </div>
    <nav aria-label="{{ __('ui.footer.legal') }}">
        <a href="{{ route('about') }}">{{ __('ui.nav.company') }}</a>
        @foreach (config('shop.pages') as $slug => $label)
            <a href="{{ route('pages.'.$slug) }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('contact') }}">{{ __('ui.nav.contact') }}</a>
    </nav>
    <p class="am-footnote">{{ __('ui.footer.note') }}</p>
</footer>
