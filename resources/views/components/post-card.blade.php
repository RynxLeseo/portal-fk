@props([
    'post',
    'href',
])

@php
    $imageUrl = null;
    if (! empty($post->image)) {
        $imageUrl = str_starts_with($post->image, 'http://') || str_starts_with($post->image, 'https://')
            ? $post->image
            : asset('storage/'.$post->image);
    }

    $excerpt = \Illuminate\Support\Str::limit(strip_tags($post->body), 140);
@endphp

<x-card {{ $attributes->merge(['class' => 'flex h-full min-w-0 flex-col']) }}>
    @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="Gambar {{ $post->title }}" class="h-44 w-full border-b border-crimson/10 object-cover">
    @else
        <div class="flex h-44 w-full items-center justify-center border-b border-crimson/10 bg-cream px-6 text-center" aria-hidden="true">
            <div>
                <svg class="mx-auto h-10 w-10 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4"/>
                </svg>
                <p class="mt-2 text-sm font-semibold text-crimson">{{ \App\Models\Post::TYPES[$post->type] ?? $post->type }}</p>
            </div>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-5">
        @if ($post->published_at)
            <p class="text-xs font-semibold uppercase tracking-wide text-crimson">
                {{ $post->published_at->locale('id')->translatedFormat('d F Y') }}
            </p>
        @endif

        <h3 class="mt-2 text-lg font-bold leading-snug text-charcoal [overflow-wrap:anywhere]">
            <a href="{{ $href }}" class="transition-colors hover:text-crimson">{{ $post->title }}</a>
        </h3>

        <p class="mt-2 text-sm leading-relaxed text-muted [overflow-wrap:anywhere]">{{ $excerpt }}</p>

        <div class="mt-auto pt-4">
            <x-button href="{{ $href }}" variant="secondary" size="sm">Baca Selengkapnya</x-button>
        </div>
    </div>
</x-card>
