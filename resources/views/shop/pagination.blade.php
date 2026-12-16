@if ($paginator->hasPages())
    <nav class="am-pages" aria-label="Seiten">
        @if ($paginator->onFirstPage())
            <span>Zurück</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">Zurück</a>
        @endif
        <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Weiter</a>
        @else
            <span>Weiter</span>
        @endif
    </nav>
@endif
