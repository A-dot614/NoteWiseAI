@if ($paginator->hasPages())
    @php
        $start = max(1, $paginator->currentPage() - 2);
        $end = min($paginator->lastPage(), $start + 4);
        $start = max(1, $end - 4);
    @endphp

    <div class="mt-8 flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="font-sans text-[13px] text-ink-muted">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <nav class="flex items-center gap-2" aria-label="Pagination">
            @if ($paginator->onFirstPage())
                <span class="btn btn-outline-light btn-xs pointer-events-none opacity-40">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-outline-light btn-xs">Previous</a>
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page === $paginator->currentPage())
                    <span class="flex h-10 min-w-10 items-center justify-center rounded-lg bg-primary-deep px-3 font-display text-[13px] font-bold text-white">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="flex h-10 min-w-10 items-center justify-center rounded-lg border-2 border-hairline bg-surface px-3 font-display text-[13px] font-bold text-ink transition hover:border-primary hover:text-primary">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-outline-light btn-xs">Next</a>
            @else
                <span class="btn btn-outline-light btn-xs pointer-events-none opacity-40">Next</span>
            @endif
        </nav>
    </div>
@endif
