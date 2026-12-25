@extends('layouts.public')

@section('title', 'Pratinjau Tata Letak')

@section('content')
    {{-- Halaman pratinjau sementara untuk memeriksa layout pada tahap fondasi. Diganti beranda asli pada tahap berikutnya. --}}
    <section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <p class="text-sm font-bold uppercase tracking-wide text-crimson">Pratinjau tahap fondasi</p>
        <h1 class="mt-2 text-3xl font-bold text-charcoal">Tata Letak Publik dan Komponen</h1>
        <p class="mt-3 max-w-3xl text-muted">
            Halaman ini hanya digunakan untuk memeriksa navbar, menu hamburger, footer dari tabel site_links, tombol, kartu, dan label status pada lebar 360px dan 1366px.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <x-button href="/webinar">Daftar Webinar</x-button>
            <x-button href="/berita" variant="secondary">Berita</x-button>
            <x-button variant="outline" disabled>Contoh Nonaktif</x-button>
        </div>

        <div class="mt-6 flex flex-wrap gap-2" aria-label="Contoh label status">
            <x-status-label status="dibuka" />
            <x-status-label status="penuh" />
            <x-status-label status="ditutup" />
            <x-status-label status="selesai" />
            <x-status-label status="draf" />
            <x-status-label status="terdaftar" />
            <x-status-label status="dibatalkan" />
        </div>

        <h2 class="mt-12 text-2xl font-bold text-charcoal">Contoh Kartu Webinar</h2>

        @if (! empty($webinar))
            <div class="mt-4 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <x-webinar-card :webinar="$webinar" :registered-count="$registeredCount" />
            </div>
        @else
            <p class="mt-4 rounded-xl border border-crimson/15 bg-cream p-5 text-charcoal">
                Belum ada webinar terbit di database. Jalankan <code class="font-semibold">php artisan db:seed</code>, lalu muat ulang halaman.
            </p>
        @endif
    </section>
@endsection
