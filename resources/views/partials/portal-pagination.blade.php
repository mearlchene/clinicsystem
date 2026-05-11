@if ($paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $startPage = max(1, $currentPage - 2);
        $endPage = min($lastPage, $startPage + 4);
        $startPage = max(1, $endPage - 4);
    @endphp

    <div class="mt-pagination-wrap">
        <nav class="mt-pagination" aria-label="Pagination">
            @if ($paginator->onFirstPage())
                <span class="mt-page-link is-disabled">Previous</span>
            @else
                <a class="mt-page-link" href="{{ $paginator->url($currentPage - 1) }}">Previous</a>
            @endif

            @for ($page = $startPage; $page <= $endPage; $page++)
                @if ($page === $currentPage)
                    <span class="mt-page-link is-active">{{ $page }}</span>
                @else
                    <a class="mt-page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a class="mt-page-link" href="{{ $paginator->url($currentPage + 1) }}">Next</a>
            @else
                <span class="mt-page-link is-disabled">Next</span>
            @endif
        </nav>
    </div>
@endif
