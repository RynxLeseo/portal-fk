@props([
    'status' => null,
    'label' => null,
])

@php
    $key = strtolower((string) ($status ?? $label ?? ''));

    $variants = [
        'dibuka' => [
            'label' => 'Dibuka',
            'classes' => 'bg-cream text-crimson ring-1 ring-crimson/25',
            'icon' => 'check',
        ],
        'terdaftar' => [
            'label' => 'Terdaftar',
            'classes' => 'bg-cream text-crimson ring-1 ring-crimson/25',
            'icon' => 'check',
        ],
        'terbit' => [
            'label' => 'Terbit',
            'classes' => 'bg-cream text-crimson ring-1 ring-crimson/25',
            'icon' => 'check',
        ],
        'aktif' => [
            'label' => 'Aktif',
            'classes' => 'bg-cream text-crimson ring-1 ring-crimson/25',
            'icon' => 'check',
        ],
        'penuh' => [
            'label' => 'Penuh',
            'classes' => 'bg-charcoal text-white ring-1 ring-charcoal',
            'icon' => 'x',
        ],
        'ditutup' => [
            'label' => 'Ditutup',
            'classes' => 'bg-charcoal text-white ring-1 ring-charcoal',
            'icon' => 'x',
        ],
        'dibatalkan' => [
            'label' => 'Dibatalkan',
            'classes' => 'bg-charcoal text-white ring-1 ring-charcoal',
            'icon' => 'x',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'classes' => 'bg-white text-charcoal ring-1 ring-charcoal/30',
            'icon' => 'clock',
        ],
        'draf' => [
            'label' => 'Draf',
            'classes' => 'bg-white text-charcoal ring-1 ring-charcoal/30',
            'icon' => 'document',
        ],
        'draft' => [
            'label' => 'Draf',
            'classes' => 'bg-white text-charcoal ring-1 ring-charcoal/30',
            'icon' => 'document',
        ],
    ];

    $variant = $variants[$key] ?? [
        'label' => $label ?? $status ?? '',
        'classes' => 'bg-cream text-charcoal ring-1 ring-crimson/20',
        'icon' => 'document',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold '.$variant['classes']]) }}>
    @if ($variant['icon'] === 'check')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
    @elseif ($variant['icon'] === 'x')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
        </svg>
    @elseif ($variant['icon'] === 'clock')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path stroke-linecap="round" d="M12 7v5l3 2"/>
        </svg>
    @else
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7V3zm7 0v6h6"/>
        </svg>
    @endif

    <span>{{ $label ?? $variant['label'] }}</span>
</span>
