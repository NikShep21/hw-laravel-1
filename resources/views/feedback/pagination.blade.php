@if ($paginator->hasPages())
    <nav class="actions" aria-label="Страницы обращений">
        @unless ($paginator->onFirstPage())
            <a class="button button-secondary" href="{{ $paginator->previousPageUrl() }}" rel="prev">Назад</a>
        @endunless
        <span>Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="button button-secondary" href="{{ $paginator->nextPageUrl() }}" rel="next">Вперёд</a>
        @endif
    </nav>
@endif
