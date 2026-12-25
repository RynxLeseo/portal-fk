@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center gap-2" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="inline-flex cursor-not-allowed items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-charcoal/50 ring-1 ring-crimson/15" aria-disabled="true">
                Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-crimson ring-1 ring-crimson/25 transition-colors hover:bg-cream" rel="prev">
                Sebelumnya
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex items-center rounded-lg bg-crimson px-3.5 py-2 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="inline-flex items-center rounded-lg bg-white px-3.5 py-2 text-sm font-semibold text-charcoal ring-1 ring-crimson/20 transition-colors hover:bg-cream hover:text-crimson">{{ $page }}</a>
                    @endif
                @endforeach
            @else
                <span class="px-1 text-sm font-semibold text-muted" aria-hidden="true">{{ $element }}</span>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-crimson ring-1 ring-crimson/25 transition-colors hover:bg-cream" rel="next">
                Berikutnya
            </a>
        @else
            <span class="inline-flex cursor-not-allowed items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-charcoal/50 ring-1 ring-crimson/15" aria-disabled="true">
                Berikutnya
            </span>
        @endif

        <span class="text-sm text-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
    </nav>
@endif
