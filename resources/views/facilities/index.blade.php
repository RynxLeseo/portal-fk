@extends('layouts.public')

@section('title', 'Fasilitas')

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">Fasilitas</span>
        </nav>

        <h1 class="mt-6 text-3xl font-bold text-charcoal sm:text-4xl">Fasilitas</h1>
        <p class="mt-3 max-w-2xl text-muted">Fasilitas penunjang pembelajaran dan praktik klinis di Fakultas Kedokteran UJANG.</p>

        @if ($facilities->isEmpty())
            <p class="mt-8 rounded-xl border border-crimson/15 bg-cream p-5 text-charcoal">
                Belum ada fasilitas yang tersedia.
            </p>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    @php
                        $facilityImageUrl = null;
                        if (! empty($facility->image)) {
                            $facilityImageUrl = str_starts_with($facility->image, 'http://') || str_starts_with($facility->image, 'https://')
                                ? $facility->image
                                : asset('storage/'.$facility->image);
                        }
                    @endphp

                    <x-card class="h-full min-w-0">
                        @if ($facilityImageUrl)
                            <img src="{{ $facilityImageUrl }}" alt="Gambar {{ $facility->name }}" class="h-44 w-full border-b border-crimson/10 object-cover">
                        @else
                            <div class="flex h-44 w-full items-center justify-center border-b border-crimson/10 bg-cream px-6 text-center" aria-hidden="true">
                                <p class="text-sm font-semibold text-crimson">Fasilitas</p>
                            </div>
                        @endif

                        <div class="p-5">
                            <h2 class="text-lg font-bold leading-snug text-charcoal [overflow-wrap:anywhere]">{{ $facility->name }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-muted [overflow-wrap:anywhere]">{{ \Illuminate\Support\Str::limit($facility->description, 160) }}</p>
                        </div>
                    </x-card>
                @endforeach
            </div>

            @if ($facilities->hasPages())
                <div class="mt-10">
                    {{ $facilities->links('pagination.public') }}
                </div>
            @endif
        @endif
    </section>
@endsection
