@props([
    'action',
    'itemName' => 'data ini',
    'label' => 'Hapus',
])

<div x-data="{ open: false }" {{ $attributes->merge(['class' => 'inline-block']) }}>
    <x-button type="button" variant="danger" size="sm" @click="open = true" aria-haspopup="dialog">
        {{ $label }}
    </x-button>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center px-4"
        role="dialog"
        aria-modal="true"
        aria-label="Konfirmasi hapus"
    >
        <div class="absolute inset-0 bg-charcoal/60" @click="open = false" aria-hidden="true"></div>

        <div class="relative w-full max-w-md rounded-2xl bg-white p-6" @click.outside="open = false">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-crimson" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3.5v.5M10.3 3.8 2.6 17a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-charcoal">Konfirmasi Hapus</h2>
                    <p class="mt-1 text-sm leading-relaxed text-muted [overflow-wrap:anywhere]">
                        Hapus {{ $itemName }}? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ $action }}" class="mt-6 flex flex-wrap justify-end gap-2">
                @csrf
                @method('DELETE')

                <x-button type="button" variant="secondary" size="sm" @click="open = false">Batal</x-button>
                <x-button type="submit" variant="primary" size="sm">Ya, Hapus</x-button>
            </form>
        </div>
    </div>
</div>
