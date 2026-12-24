@php
    $curPage = $paginator->currentPage();
    $lastPage = max(1, $paginator->lastPage());
    $firstItem = $paginator->firstItem() ?? 0;
    $lastItem = $paginator->lastItem() ?? 0;
    $totalItems = $paginator->total();
    $activePerPage = isset($perPage) ? (int)$perPage : (int)request()->query('per_page', 10);
    if (!in_array($activePerPage, [10, 25, 50], true)) { $activePerPage = 10; }
@endphp
<div class="table-bottom ke-pager-bar">
    <span class="note" data-ke-count>
        @if($totalItems > 0)
            Showing <strong>{{ $firstItem }}–{{ $lastItem }}</strong> of <strong>{{ $totalItems }}</strong> records
        @else
            0 records found
        @endif
    </span>
    <div class="ke-pager-controls">
        <span class="ke-pager-label">Page Size:</span>
        <select class="ke-pagesize-select" data-ke-pagesize data-ke-dd-dir="up" aria-label="Records per page">
            @foreach([10, 25, 50] as $sz)
                <option value="{{ $sz }}" {{ $activePerPage === $sz ? 'selected' : '' }}>{{ $sz }}</option>
            @endforeach
        </select>
        <nav class="ke-pager-nav" aria-label="Pagination">
            @if($curPage > 1)
                <a class="ke-pg-btn" href="{{ $paginator->url(1) }}" title="First page" aria-label="First page">&laquo;</a>
                <a class="ke-pg-btn" href="{{ $paginator->previousPageUrl() }}" title="Previous page" aria-label="Previous page">&lsaquo;</a>
            @else
                <span class="ke-pg-btn disabled" aria-disabled="true">&laquo;</span>
                <span class="ke-pg-btn disabled" aria-disabled="true">&lsaquo;</span>
            @endif
            <span class="ke-pg-indicator">{{ $curPage }}/{{ $lastPage }}</span>
            @if($curPage < $lastPage)
                <a class="ke-pg-btn" href="{{ $paginator->nextPageUrl() }}" title="Next page" aria-label="Next page">&rsaquo;</a>
                <a class="ke-pg-btn" href="{{ $paginator->url($lastPage) }}" title="Last page" aria-label="Last page">&raquo;</a>
            @else
                <span class="ke-pg-btn disabled" aria-disabled="true">&rsaquo;</span>
                <span class="ke-pg-btn disabled" aria-disabled="true">&raquo;</span>
            @endif
        </nav>
    </div>
</div>
