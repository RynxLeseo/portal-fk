@php
    $adminUser = auth()->user();

    $menuItems = [
        [
            'label' => 'Dashboard',
            'url' => route('admin.dashboard'),
            'path' => '/admin',
            'gate' => 'access-admin',
            'icon' => 'M3 11.5 12 4l9 7.5M5 10v10h5v-6h4v6h5V10',
        ],
        [
            'label' => 'Berita',
            'url' => route('admin.berita.index'),
            'path' => '/admin/berita',
            'gate' => 'manage-posts',
            'icon' => 'M4 5h16v14H4zM8 9h8M8 13h8M8 17h5',
        ],
        [
            'label' => 'Pengumuman',
            'url' => route('admin.pengumuman.index'),
            'path' => '/admin/pengumuman',
            'gate' => 'manage-posts',
            'icon' => 'M6 16v-5a6 6 0 1 1 12 0v5l1.5 3h-15L6 16zM10 21a2.2 2.2 0 0 0 4 0',
        ],
        [
            'label' => 'Hero Slider',
            'url' => route('admin.hero-slides.index'),
            'path' => '/admin/hero-slider',
            'gate' => 'manage-content',
            'icon' => 'M4 5h16v14H4zM4 16l5-5 3 3 3-4 5 6M9 10h.01',
        ],
        [
            'label' => 'Sambutan Dekan',
            'url' => route('admin.pages.sambutan.edit'),
            'path' => '/admin/halaman/sambutan',
            'gate' => 'manage-content',
            'icon' => 'M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5',
        ],
        [
            'label' => 'Visi & Misi',
            'url' => route('admin.pages.visi-misi.edit'),
            'path' => '/admin/halaman/visi-misi',
            'gate' => 'manage-content',
            'icon' => 'M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
        ],
        [
            'label' => 'Program Studi',
            'url' => route('admin.study-programs.index'),
            'path' => '/admin/program-studi',
            'gate' => 'manage-content',
            'icon' => 'M2 9l10-5 10 5-10 5L2 9zM6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5M22 9v5',
        ],
        [
            'label' => 'Fasilitas',
            'url' => route('admin.facilities.index'),
            'path' => '/admin/fasilitas',
            'gate' => 'manage-content',
            'icon' => 'M4 21V5h8v16M12 21V9h8v12M2 21h20M7 8h2M7 12h2M7 16h2M16 12h2M16 16h2',
        ],
        [
            'label' => 'Webinar',
            'url' => route('admin.webinars.index'),
            'path' => '/admin/webinar',
            'gate' => 'manage-webinars',
            'icon' => 'M3 5h18v16H3zM3 10h18M8 3v4M16 3v4',
        ],
        [
            'label' => 'Pendaftar Webinar',
            'url' => route('admin.registrations.index'),
            'path' => '/admin/pendaftar',
            'gate' => 'manage-registrations',
            'icon' => 'M16 11a4 4 0 1 0-8 0 4 4 0 0 0 8 0zM2 21c2-3.5 5-5 10-5s8 1.5 10 5M17 11a4 4 0 1 0-1.5-7.1M22 21c-.7-2-1.9-3.5-3.7-4.5',
        ],
        [
            'label' => 'Tautan Sistem Informasi',
            'url' => route('admin.site-links.index'),
            'path' => '/admin/tautan',
            'gate' => 'manage-content',
            'icon' => 'M10 14a4 4 0 0 0 6 0l3-3a4 4 0 1 0-6-6l-1.5 1.5M14 10a4 4 0 0 0-6 0l-3 3a4 4 0 1 0 6 6L12.5 17.5',
        ],
        [
            'label' => 'Pengguna',
            'url' => route('admin.users.index'),
            'path' => '/admin/pengguna',
            'gate' => 'manage-users',
            'icon' => 'M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5M18.5 18.5l2 2m0-2-2 2',
        ],
    ];

    $currentAdminPath = '/'.trim(request()->path(), '/');
    $isAdminPathActive = function (string $path) use ($currentAdminPath): bool {
        if ($path === '/admin') {
            return $currentAdminPath === '/admin';
        }

        return $currentAdminPath === $path || str_starts_with($currentAdminPath, $path.'/');
    };
@endphp

<div class="flex h-full flex-col overflow-y-auto">
    <div class="flex items-center gap-3 px-5 py-5">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-cream text-crimson" aria-hidden="true">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7V3z"/>
            </svg>
        </span>
        <div class="min-w-0">
            <p class="truncate font-bold leading-tight text-white">FK UJANG</p>
            <p class="truncate text-xs font-semibold uppercase tracking-wide text-cream/90">Panel Admin</p>
        </div>

        @if (($showClose ?? false) && ($adminUser !== null))
            <button
                type="button"
                class="ml-auto inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md text-white transition-colors hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-cream lg:hidden"
                aria-label="Tutup menu sidebar"
                @click="sidebarOpen = false"
            >
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        @endif
    </div>

    <nav class="flex-1 space-y-1 px-3 pb-4" aria-label="Navigasi panel admin">
        <p class="px-2 pb-2 pt-1 text-xs font-bold uppercase tracking-wide text-cream/80">Menu Utama</p>

        @foreach ($menuItems as $item)
            @if ($adminUser !== null && $adminUser->can($item['gate']))
                @php $active = $isAdminPathActive($item['path']); @endphp
                <a
                    href="{{ $item['url'] }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-semibold transition-colors',
                        'bg-cream text-crimson' => $active,
                        'text-white/90 hover:bg-white/10 hover:text-white' => ! $active,
                    ])
                    @if($active) aria-current="page" @endif
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="min-w-0 truncate">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    @if ($adminUser !== null)
        <div class="border-t border-white/20 px-5 py-4">
            <p class="truncate text-sm font-semibold text-white">{{ $adminUser->name }}</p>
            <p class="mt-0.5 text-xs font-semibold uppercase tracking-wide text-cream/90">
                {{ $adminUser->isAdmin() ? 'Administrator' : 'Editor' }}
            </p>
        </div>
    @endif
</div>
