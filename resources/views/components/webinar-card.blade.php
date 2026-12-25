@props([
    'webinar',
    'registeredCount' => null,
])

@php
    $posterUrl = null;
    if (! empty($webinar->poster)) {
        $posterUrl = str_starts_with($webinar->poster, 'http://') || str_starts_with($webinar->poster, 'https://')
            ? $webinar->poster
            : asset('storage/'.$webinar->poster);
    }

    $statusKey = $webinar->statusKey($registeredCount);
    $remaining = $webinar->quota === null
        ? null
        : $webinar->remainingQuota($registeredCount);
@endphp

<x-card {{ $attributes->merge(['class' => 'flex h-full flex-col']) }}>
    @if ($posterUrl)
        <img src="{{ $posterUrl }}" alt="Poster webinar {{ $webinar->title }}" class="h-44 w-full border-b border-crimson/10 object-cover">
    @else
        <div class="flex h-44 w-full items-center justify-center border-b border-crimson/10 bg-cream px-6 text-center" aria-hidden="true">
            <div>
                <svg class="mx-auto h-10 w-10 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4"/>
                </svg>
                <p class="mt-2 text-sm font-semibold text-crimson">Poster Webinar</p>
            </div>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-2">
            <x-status-label :status="$statusKey" />
            @if ($remaining === null && $webinar->quota === null && $statusKey === 'dibuka')
                <span class="text-xs font-semibold text-charcoal/70">Kuota tidak terbatas</span>
            @elseif ($statusKey === 'dibuka' && $remaining !== null)
                <span class="text-xs font-semibold text-charcoal/70">Sisa kuota {{ $remaining }}</span>
            @endif
        </div>

        <h3 class="mt-3 text-lg font-bold leading-snug text-charcoal">{{ $webinar->title }}</h3>

        <dl class="mt-3 space-y-1.5 text-sm text-muted">
            <div class="flex gap-2">
                <dt class="font-semibold text-charcoal">Pembicara:</dt>
                <dd>{{ $webinar->speaker }}</dd>
            </div>
            <div class="flex gap-2">
                <dt class="font-semibold text-charcoal">Waktu:</dt>
                <dd>
                    {{ $webinar->starts_at?->locale('id')->translatedFormat('l, d F Y') }}
                    @if ($webinar->starts_at)
                        <span class="whitespace-nowrap">{{ $webinar->starts_at->format('H.i') }} WIB</span>
                    @endif
                </dd>
            </div>
            <div class="flex gap-2">
                <dt class="font-semibold text-charcoal">Lokasi:</dt>
                <dd>{{ $webinar->location }}</dd>
            </div>
        </dl>

        <div class="mt-auto pt-5">
            @if ($webinar->is_published)
                <x-button :href="route('webinar.show', $webinar->slug)" variant="primary" size="sm" class="w-full sm:w-auto">
                    Lihat Detail
                </x-button>
            @else
                <x-button variant="secondary" size="sm" disabled class="w-full sm:w-auto">Belum Terbit</x-button>
            @endif
        </div>
    </div>
</x-card>
