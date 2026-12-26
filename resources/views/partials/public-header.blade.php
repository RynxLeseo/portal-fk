@php
    $navigation = [
        ['label' => 'Beranda', 'url' => route('home'), 'path' => '/'],
        ['label' => 'Profil', 'url' => route('profil'), 'path' => '/profil'],
        ['label' => 'Program Studi', 'url' => route('program-studi.index'), 'path' => '/program-studi'],
        ['label' => 'Fasilitas', 'url' => route('fasilitas.index'), 'path' => '/fasilitas'],
        ['label' => 'Berita', 'url' => route('berita.index'), 'path' => '/berita'],
        ['label' => 'Pengumuman', 'url' => route('pengumuman.index'), 'path' => '/pengumuman'],
        ['label' => 'Kalender Webinar', 'url' => route('webinar.index'), 'path' => '/webinar'],
    ];

    $adminEntryUrl = auth()->check() ? route('admin.dashboard') : route('login');
    $adminEntryLabel = auth()->check() ? 'Dashboard Admin' : 'Masuk Admin';

    $currentPath = '/'.trim(request()->path(), '/');
    if ($currentPath === '//') {
        $currentPath = '/';
    }

    $isActive = function (string $path) use ($currentPath): bool {
        if ($path === '/') {
            return $currentPath === '/';
        }

        return $currentPath === $path || str_starts_with($currentPath, $path.'/');
    };
@endphp

<header class="sticky top-0 z-40 border-b border-crimson/15 bg-white">
    <div class="h-1 bg-crimson" aria-hidden="true"></div>

    <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8" x-data="{ open: false }" @click.outside="open = false">
        <a href="/" class="flex min-w-0 items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-crimson text-white" aria-hidden="true">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7V3z"/>
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-base font-bold leading-tight text-charcoal sm:text-lg">Fakultas Kedokteran</span>
                <span class="block truncate text-xs font-semibold uppercase tracking-wide text-crimson">Universitas Jagat Nusantara Gerhana</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($navigation as $item)
                <a
                    href="{{ $item['url'] }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-cream text-crimson' => $isActive($item['path']),
                        'text-charcoal hover:bg-cream hover:text-crimson' => ! $isActive($item['path']),
                    ])
                    @if($isActive($item['path'])) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach

            <a href="{{ $adminEntryUrl }}" class="ml-1 inline-flex items-center gap-1.5 rounded-md px-3 py-2 text-sm font-semibold text-crimson transition-colors hover:bg-cream">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5"/>
                    <path stroke-linecap="round" d="M5 20c1.2-3.2 3.8-5 7-5s5.8 1.8 7 5"/>
                </svg>
                {{ $adminEntryLabel }}
            </a>

            <x-button :href="route('webinar.index')" variant="primary" size="sm" class="ml-2">Daftar Webinar</x-button>
        </nav>

        <div class="flex items-center gap-2 lg:hidden">
            <x-button :href="route('webinar.index')" variant="primary" size="sm" class="hidden sm:inline-flex">Daftar Webinar</x-button>

            <button
                type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-crimson/20 text-crimson transition-colors hover:bg-cream focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson"
                aria-controls="menu-mobile"
                :aria-expanded="open.toString()"
                aria-label="Buka menu navigasi"
                @click="open = !open"
                @keydown.escape="open = false"
            >
                <svg x-show="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>

        <div
            id="menu-mobile"
            x-show="open"
            x-cloak
            x-transition.opacity.duration.120ms
            class="absolute inset-x-0 top-full border-b border-crimson/15 bg-white lg:hidden"
        >
            <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6" aria-label="Navigasi mobile">
                @foreach ($navigation as $item)
                    <a
                        href="{{ $item['url'] }}"
                        @click="open = false"
                        @class([
                            'block rounded-md px-4 py-3 text-base font-semibold',
                            'bg-cream text-crimson' => $isActive($item['path']),
                            'text-charcoal hover:bg-cream hover:text-crimson' => ! $isActive($item['path']),
                        ])
                        @if($isActive($item['path'])) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                @endforeach

                <a
                    href="{{ $adminEntryUrl }}"
                    @click="open = false"
                    class="flex items-center gap-2 rounded-md px-4 py-3 text-base font-semibold text-crimson hover:bg-cream"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.5"/>
                        <path stroke-linecap="round" d="M5 20c1.2-3.2 3.8-5 7-5s5.8 1.8 7 5"/>
                    </svg>
                    {{ $adminEntryLabel }}
                </a>

                <div class="pt-2 sm:hidden">
                    <x-button :href="route('webinar.index')" variant="primary" class="w-full" onclick="open = false">Daftar Webinar</x-button>
                </div>
            </nav>
        </div>
    </div>
</header>
