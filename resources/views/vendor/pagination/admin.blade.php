@if ($paginator->hasPages())
    <nav class="mt-4 flex flex-wrap items-center justify-between gap-3" aria-label="Pagination">
        <p class="text-sm text-ink/70">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span
                    class="rounded-lg inline-flex min-h-11 items-center px-4 text-sm font-medium text-ink/40 ring-1 ring-black/10"
                    aria-disabled="true">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="btn-motion rounded-lg bg-white inline-flex min-h-11 items-center px-4 text-sm font-medium text-secondary ring-1 ring-black/10 hover:bg-white/60">Previous</a>
            @endif

            <span class="px-1 text-sm text-ink/70">Page {{ $paginator->currentPage() }} of
                {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="btn-motion rounded-lg bg-white inline-flex min-h-11 items-center px-4 text-sm font-medium text-secondary ring-1 ring-black/10 hover:bg-white/60">Next</a>
            @else
                <span
                    class="rounded-lg inline-flex min-h-11 items-center px-4 text-sm font-medium text-ink/40 ring-1 ring-black/10"
                    aria-disabled="true">Next</span>
            @endif
        </div>
    </nav>
@endif
