@extends('layouts.public')

@section('title', $studyProgram->name)

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <a href="{{ route('program-studi.index') }}" class="font-semibold text-crimson hover:underline">Program Studi</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">{{ $studyProgram->name }}</span>
        </nav>

        @if (! empty($studyProgram->image))
            @php
                $studyImageUrl = str_starts_with($studyProgram->image, 'http://') || str_starts_with($studyProgram->image, 'https://')
                    ? $studyProgram->image
                    : asset('storage/'.$studyProgram->image);
            @endphp
            <img src="{{ $studyImageUrl }}" alt="Gambar {{ $studyProgram->name }}" class="mt-8 h-64 w-full rounded-xl border border-crimson/10 object-cover sm:h-96">
        @endif

        <span class="mt-8 inline-flex rounded-full bg-cream px-3 py-1 text-xs font-semibold text-crimson ring-1 ring-crimson/20">{{ $studyProgram->degree }}</span>
        <h1 class="mt-3 max-w-4xl text-3xl font-bold leading-tight text-charcoal [overflow-wrap:anywhere] sm:text-4xl">{{ $studyProgram->name }}</h1>

        <div class="content-body mt-6 max-w-4xl whitespace-pre-line">
            {{ $studyProgram->description }}
        </div>

        <div class="mt-10">
            <x-button :href="route('program-studi.index')" variant="secondary">Kembali ke Daftar Program Studi</x-button>
        </div>
    </section>
@endsection
