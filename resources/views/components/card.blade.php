@props([
    'href' => null,
])

@php
    $classes = 'block overflow-hidden rounded-xl border border-crimson/15 bg-white';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes.' transition-colors hover:border-crimson/40']) }}>
        {{ $slot }}
    </a>
@else
    <article {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </article>
@endif
