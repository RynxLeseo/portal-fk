@extends('layouts.public')

@section('title', $heading)

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">{{ $heading }}</span>
        </nav>

        <h1 class="mt-6 text-3xl font-bold text-charcoal sm:text-4xl">{{ $heading }}</h1>

        @if ($type === \App\Models\Post::TYPE_BERITA)
            <form method="GET" action="{{ route('berita.index') }}" class="mt-6 flex max-w-2xl flex-col gap-3 sm:flex-row" role="search">
                <label class="sr-only" for="q">Cari berita berdasarkan judul</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari berdasarkan judul berita..."
                    class="w-full min-w-0 flex-1 rounded-lg border border-crimson/20 bg-white px-4 py-2.5 text-base text-charcoal placeholder:text-muted focus:border-crimson focus:outline-none focus:ring-2 focus:ring-crimson/20"
                >
                <x-button type="submit" variant="primary" class="shrink-0">Cari</x-button>

                @if ($search !== '')
                    <x-button :href="route('berita.index')" variant="secondary" class="shrink-0">Hapus Pencarian</x-button>
                @endif
            </form>
        @endif

        @if ($posts->isEmpty())
            <p class="mt-8 max-w-2xl rounded-xl border border-crimson/15 bg-cream p-5 text-charcoal">
                @if ($type === \App\Models\Post::TYPE_BERITA && $search !== '')
                    Hasil untuk &ldquo;{{ $search }}&rdquo; tidak ditemukan. Coba kata kunci lain.
                @elseif ($type === \App\Models\Post::TYPE_BERITA)
                    Belum ada berita yang terbit.
                @else
                    Belum ada pengumuman yang terbit.
                @endif
            </p>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card
                        :post="$post"
                        :href="$type === \App\Models\Post::TYPE_BERITA ? route('berita.show', $post->slug) : route('pengumuman.show', $post->slug)"
                    />
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="mt-10">
                    {{ $posts->links('pagination.public') }}
                </div>
            @endif
        @endif
    </section>
@endsection
