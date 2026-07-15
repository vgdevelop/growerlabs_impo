@if ($paginator->hasPages())
<nav class="shop-pagination" role="navigation" aria-label="Paginación del catálogo">
    <p class="pagination-summary">
        Mostrando <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        de <strong>{{ $paginator->total() }}</strong> artículos
    </p>
    <div class="pagination-controls">
        @if ($paginator->onFirstPage())
            <span class="page-button disabled" aria-disabled="true">← Anterior</span>
        @else
            <a class="page-button page-direction" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Anterior</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-ellipsis" aria-hidden="true">…</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-button active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-button" href="{{ $url }}" aria-label="Ir a la página {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-button page-direction" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente →</a>
        @else
            <span class="page-button disabled" aria-disabled="true">Siguiente →</span>
        @endif
    </div>
</nav>
@endif
