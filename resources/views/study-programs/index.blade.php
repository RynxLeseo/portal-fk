@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">Program Studi</span>
        </nav>

        <h1 class="mt-6 text-3xl font-bold text-charcoal sm:text-4xl">Program Studi</h1>
        <p class="mt-3 max-w-2xl text-muted">Daftar program studi di Fakultas Kedokteran Universitas Jagat Nusantara Gerhana.</p>

        @if ($studyPrograms->isEmpty())
            <p class="mt-8 rounded-xl border border-crimson/15 bg-cream p-5 text-charcoal">
                Belum ada program studi yang tersedia.
            </p>
        @else
            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($studyPrograms as $studyProgram)
                    @php
                        $studyImageUrl = null;
                        if (! empty($studyProgram->image)) {
                            $studyImageUrl = str_starts_with($studyProgram->image, 'http://') || str_starts_with($studyProgram->image, 'https://')
                                ? $studyProgram->image
                                : asset('storage/'.$studyProgram->image);
                        }
                    @endphp

                    <x-card class="flex h-full min-w-0 flex-col">
                        @if ($studyImageUrl)
                            <img src="{{ $studyImageUrl }}" alt="Gambar {{ $studyProgram->name }}" class="h-44 w-full border-b border-crimson/10 object-cover">
                        @else
                            <div class="flex h-44 w-full items-center justify-center border-b border-crimson/10 bg-cream px-6 text-center" aria-hidden="true">
                                <p class="text-sm font-semibold text-crimson">Program Studi</p>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-5">
                            <span class="inline-flex w-fit rounded-full bg-cream px-3 py-1 text-xs font-semibold text-crimson ring-1 ring-crimson/20">{{ $studyProgram->degree }}</span>
                            <h2 class="mt-3 text-lg font-bold leading-snug text-charcoal [overflow-wrap:anywhere]">{{ $studyProgram->name }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-muted [overflow-wrap:anywhere]">{{ \Illuminate\Support\Str::limit($studyProgram->description, 140) }}</p>
                            <div class="mt-auto pt-4">
                                <x-button :href="route('program-studi.show', $studyProgram->slug)" variant="secondary" size="sm">Lihat Detail</x-button>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>

            @if ($studyPrograms->hasPages())
                <div class="mt-10">
                    {{ $studyPrograms->links('pagination.public') }}
                </div>
            @endif
        @endif
    </section>
@endsection
