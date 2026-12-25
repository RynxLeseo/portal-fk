@props([
    'title',
    'href' => null,
    'linkLabel' => null,
])

<div class="flex flex-wrap items-end justify-between gap-3">
    <h2 class="text-2xl font-bold text-charcoal sm:text-3xl">{{ $title }}</h2>

    @if ($href && $linkLabel)
        <a href="{{ $href }}" class="inline-flex items-center gap-1 text-sm font-semibold text-crimson hover:underline">
            {{ $linkLabel }}
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
        </a>
    @endif
</div>
