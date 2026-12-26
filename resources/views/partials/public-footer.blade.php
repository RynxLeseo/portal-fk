@php
    $siteLinks = \Illuminate\Support\Facades\Schema::hasTable('site_links')
        ? \App\Models\SiteLink::query()->orderBy('sort_order')->orderBy('id')->get()
        : collect();

    $footerNavigation = [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Profil', 'url' => route('profil')],
        ['label' => 'Program Studi', 'url' => route('program-studi.index')],
        ['label' => 'Fasilitas', 'url' => route('fasilitas.index')],
        ['label' => 'Berita', 'url' => route('berita.index')],
        ['label' => 'Pengumuman', 'url' => route('pengumuman.index')],
        ['label' => 'Kalender Webinar', 'url' => route('webinar.index')],
        ['label' => auth()->check() ? 'Dashboard Admin' : 'Masuk Admin', 'url' => auth()->check() ? route('admin.dashboard') : route('login')],
    ];
@endphp

<footer class="bg-crimson text-white">
    <div class="mx-auto grid w-full max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-2">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-cream text-crimson" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7V3z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-lg font-bold leading-tight">Fakultas Kedokteran</p>
                    <p class="text-sm text-cream">Universitas Jagat Nusantara Gerhana (UJANG)</p>
                </div>
            </div>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-white/90">
                Portal resmi untuk memperoleh informasi profil fakultas, program studi, fasilitas, berita, pengumuman, dan kegiatan webinar ilmiah.
            </p>
        </div>

        <nav aria-label="Navigasi footer">
            <h2 class="text-sm font-bold uppercase tracking-wide text-cream">Navigasi</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($footerNavigation as $item)
                    <li>
                        <a href="{{ $item['url'] }}" class="text-white/90 transition-colors hover:text-white hover:underline">{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        @if ($siteLinks->isNotEmpty())
            <nav aria-label="Sistem informasi">
                <h2 class="text-sm font-bold uppercase tracking-wide text-cream">Sistem Informasi</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($siteLinks as $link)
                        <li>
                            <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="text-white/90 transition-colors hover:text-white hover:underline">{{ $link->label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </div>

    <div class="border-t border-white/20">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-4 py-5 text-sm text-white/85 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>&copy; {{ date('Y') }} Fakultas Kedokteran Universitas Jagat Nusantara Gerhana.</p>
            <p>Portal Resmi Fakultas Kedokteran UJANG</p>
        </div>
    </div>
</footer>
