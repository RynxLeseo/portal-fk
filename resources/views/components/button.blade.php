@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'disabled' => false,
])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'bg-cream text-charcoal ring-1 ring-crimson/20 hover:bg-crimson/10',
        'outline' => 'bg-white text-crimson ring-1 ring-crimson hover:bg-cream',
        'danger' => 'bg-charcoal text-white hover:bg-charcoal/90',
        default => 'bg-crimson text-white hover:bg-crimson/90',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-4 py-2 text-sm',
        default => 'px-5 py-2.5 text-sm sm:text-base',
    };

    $classes = trim(
        'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition-colors duration-150 '
        .$variantClasses.' '.$sizeClasses
        .($disabled ? ' cursor-not-allowed opacity-50' : '')
    );
@endphp

@if ($href && ! $disabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@elseif ($href && $disabled)
    <span aria-disabled="true" {{ $attributes->merge(['class' => $classes.' pointer-events-none']) }}>
        {{ $slot }}
    </span>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
