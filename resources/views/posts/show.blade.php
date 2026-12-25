@extends('layouts.public')

@section('title', $post->title)

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <a href="{{ $backRoute }}" class="font-semibold text-crimson hover:underline">{{ $heading }}</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">{{ \Illuminate\Support\Str::limit($post->title, 50) }}</span>
        </nav>

        <article class="mt-8 max-w-4xl">
            <h1 class="text-3xl font-bold leading-tight text-charcoal [overflow-wrap:anywhere] sm:text-4xl">{{ $post->title }}</h1>

            <p class="mt-4 text-sm text-muted">
                @if ($post->user)
                    Oleh <span class="font-semibold text-charcoal">{{ $post->user->name }}</span>
                    <span aria-hidden="true" class="mx-1">&bull;</span>
                @endif

                @if ($post->published_at)
                    {{ $post->published_at->locale('id')->translatedFormat('l, d F Y') }}
                @endif
            </p>

            @if (! empty($post->image))
                @php
                    $postImageUrl = str_starts_with($post->image, 'http://') || str_starts_with($post->image, 'https://')
                        ? $post->image
                        : asset('storage/'.$post->image);
                @endphp
                <img src="{{ $postImageUrl }}" alt="Gambar {{ $post->title }}" class="mt-8 h-64 w-full rounded-xl border border-crimson/10 object-cover sm:h-96">
            @endif

            <div class="content-body mt-8">
                {!! $post->body !!}
            </div>

            <div class="mt-10">
                <x-button :href="$backRoute" variant="secondary">Kembali ke Daftar {{ $heading }}</x-button>
            </div>
        </article>

        @if ($relatedPosts->isNotEmpty())
            <div class="mt-16">
                <x-section-heading :title="$heading.' Lainnya'" :href="$backRoute" link-label="Lihat Semua" />

                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPosts as $relatedPost)
                        <x-post-card
                            :post="$relatedPost"
                            :href="$post->type === \App\Models\Post::TYPE_BERITA ? route('berita.show', $relatedPost->slug) : route('pengumuman.show', $relatedPost->slug)"
                        />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
