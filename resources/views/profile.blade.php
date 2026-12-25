@extends('layouts.public')

@section('title', 'Profil')

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">Profil</span>
        </nav>

        <p class="mt-8 text-sm font-bold uppercase tracking-wide text-crimson">Profil Fakultas</p>
        <h1 class="mt-2 text-3xl font-bold text-charcoal sm:text-4xl">{{ $page?->title ?? 'Visi dan Misi' }}</h1>

        @if ($page)
            @if (! empty($page->image))
                @php
                    $pageImageUrl = str_starts_with($page->image, 'http://') || str_starts_with($page->image, 'https://')
                        ? $page->image
                        : asset('storage/'.$page->image);
                @endphp
                <img src="{{ $pageImageUrl }}" alt="Gambar {{ $page->title }}" class="mt-8 h-64 w-full rounded-xl border border-crimson/10 object-cover sm:h-80">
            @endif

            <div class="content-body mt-8 max-w-4xl">
                {!! $page->body !!}
            </div>
        @else
            <p class="mt-6 max-w-2xl rounded-xl border border-crimson/15 bg-cream p-5 text-charcoal">
                Visi dan misi belum tersedia.
            </p>
        @endif
    </section>
@endsection
