@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    @if ($heroSlides->isNotEmpty())
        <section
            class="relative overflow-hidden bg-crimson text-white"
            aria-label="Sorotan utama"
            x-data="{ active: 0, count: {{ $heroSlides->count() }} }"
        >
            @foreach ($heroSlides as $slide)
                @php
                    $slideImageUrl = null;
                    if (! empty($slide->image)) {
                        $slideImageUrl = str_starts_with($slide->image, 'http://') || str_starts_with($slide->image, 'https://')
                            ? $slide->image
                            : asset('storage/'.$slide->image);
                    }
                @endphp

                <div x-show="active === {{ $loop->index }}" x-transition.opacity.duration.240ms @class(['relative', 'hidden' => ! $loop->first])>
                    @if ($slideImageUrl)
                        <img src="{{ $slideImageUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-crimson/80" aria-hidden="true"></div>
                    @endif

                    <div class="relative mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
                        <div class="max-w-3xl">
                            @if ($loop->first)
                                <h1 class="text-3xl font-bold leading-tight [overflow-wrap:anywhere] sm:text-4xl lg:text-5xl">{{ $slide->title }}</h1>
                            @else
                                <p class="text-3xl font-bold leading-tight [overflow-wrap:anywhere] sm:text-4xl lg:text-5xl">{{ $slide->title }}</p>
                            @endif

                            @if ($slide->subtitle)
                                <p class="mt-4 text-base leading-relaxed text-white/90 sm:text-lg">{{ $slide->subtitle }}</p>
                            @endif

                            <div class="mt-8 flex flex-wrap gap-3">
                                <x-button :href="route('webinar.index')" variant="secondary">Jelajahi Kalender Webinar</x-button>
                                <x-button href="{{ route('program-studi.index') }}" variant="outline" class="bg-transparent text-white ring-white hover:bg-white/10">Lihat Program Studi</x-button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($heroSlides->count() > 1)
                <div class="relative mx-auto flex w-full max-w-7xl items-center justify-between px-4 pb-6 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide sorotan">
                        @foreach ($heroSlides as $slide)
                            <button
                                type="button"
                                class="h-3 rounded-full transition-all"
                                :class="active === {{ $loop->index }} ? 'w-8 bg-cream' : 'w-3 bg-white/50 hover:bg-white/80'"
                                aria-label="Slide {{ $loop->iteration }}: {{ $slide->title }}"
                                @click="active = {{ $loop->index }}"
                            ></button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-cream"
                            aria-label="Slide sebelumnya"
                            @click="active = (active - 1 + count) % count"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6"/>
                            </svg>
                        </button>
                        <button
                            type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-cream"
                            aria-label="Slide berikutnya"
                            @click="active = (active + 1) % count"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </section>
    @endif

    @if ($sambutan)
        <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" aria-labelledby="sambutan-heading">
            <div class="grid min-w-0 gap-8 md:grid-cols-3">
                @if (! empty($sambutan->image))
                    @php
                        $sambutanImageUrl = str_starts_with($sambutan->image, 'http://') || str_starts_with($sambutan->image, 'https://')
                            ? $sambutan->image
                            : asset('storage/'.$sambutan->image);
                    @endphp
                    <img src="{{ $sambutanImageUrl }}" alt="Gambar {{ $sambutan->title }}" class="h-64 w-full rounded-xl border border-crimson/10 object-cover md:col-span-1">
                @endif

                <div class="min-w-0 {{ ! empty($sambutan->image) ? 'md:col-span-2' : 'md:col-span-3' }}">
                    <p class="text-sm font-bold uppercase tracking-wide text-crimson">Sambutan Dekan</p>
                    <h2 id="sambutan-heading" class="mt-2 text-2xl font-bold text-charcoal sm:text-3xl">{{ $sambutan->title }}</h2>
                    <div class="content-body mt-4 max-w-3xl">
                        {!! $sambutan->body !!}
                    </div>
                    <x-button href="{{ route('profil') }}" variant="secondary" size="sm" class="mt-2">Profil Fakultas</x-button>
                </div>
            </div>
        </section>
    @endif

    @if ($webinars->isNotEmpty())
        <section class="bg-cream/50" aria-labelledby="webinar-heading">
            <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div id="webinar-heading">
                    <x-section-heading title="Webinar Terdekat" :href="route('webinar.index')" link-label="Semua Webinar" />
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($webinars as $webinar)
                        <x-webinar-card :webinar="$webinar" :registered-count="$webinar->registrations_count" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($posts->isNotEmpty() || $announcements->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" aria-label="Berita dan pengumuman terbaru">
            <div class="grid min-w-0 gap-10 lg:grid-cols-3">
                @if ($posts->isNotEmpty())
                    <div class="min-w-0 lg:col-span-2">
                        <x-section-heading title="Berita Terbaru" :href="route('berita.index')" link-label="Semua Berita" />

                        <div class="mt-8 grid gap-6 sm:grid-cols-2">
                            @foreach ($posts as $post)
                                <x-post-card :post="$post" :href="route('berita.show', $post->slug)" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($announcements->isNotEmpty())
                    <div class="min-w-0 rounded-xl border border-crimson/15 bg-cream/60 p-6">
                        <x-section-heading title="Pengumuman" :href="route('pengumuman.index')" link-label="Semua Pengumuman" />

                        <ul class="mt-6 divide-y divide-crimson/15">
                            @foreach ($announcements as $announcement)
                                <li class="py-4 first:pt-0 last:pb-0">
                                    @if ($announcement->published_at)
                                        <p class="text-xs font-bold uppercase tracking-wide text-crimson">
                                            {{ $announcement->published_at->locale('id')->translatedFormat('d F Y') }}
                                        </p>
                                    @endif
                                    <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="mt-1 block font-semibold leading-snug text-charcoal [overflow-wrap:anywhere] hover:text-crimson hover:underline">
                                        {{ $announcement->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if ($studyPrograms->isNotEmpty())
        <section class="bg-cream/50" aria-labelledby="program-studi-heading">
            <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div id="program-studi-heading">
                    <x-section-heading title="Program Studi" :href="route('program-studi.index')" link-label="Semua Program Studi" />
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2">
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
                                <h3 class="mt-3 text-lg font-bold leading-snug text-charcoal [overflow-wrap:anywhere]">{{ $studyProgram->name }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-muted [overflow-wrap:anywhere]">{{ \Illuminate\Support\Str::limit($studyProgram->description, 140) }}</p>
                                <div class="mt-auto pt-4">
                                    <x-button :href="route('program-studi.show', $studyProgram->slug)" variant="secondary" size="sm">Lihat Detail</x-button>
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($facilities->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" aria-labelledby="fasilitas-heading">
            <div id="fasilitas-heading">
                <x-section-heading title="Fasilitas Unggulan" :href="route('fasilitas.index')" link-label="Semua Fasilitas" />
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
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
                            <img src="{{ $facilityImageUrl }}" alt="Gambar {{ $facility->name }}" class="h-40 w-full border-b border-crimson/10 object-cover">
                        @else
                            <div class="flex h-40 w-full items-center justify-center border-b border-crimson/10 bg-cream px-6 text-center" aria-hidden="true">
                                <p class="text-sm font-semibold text-crimson">Fasilitas</p>
                            </div>
                        @endif

                        <div class="p-5">
                            <h3 class="font-bold leading-snug text-charcoal [overflow-wrap:anywhere]">{{ $facility->name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted [overflow-wrap:anywhere]">{{ \Illuminate\Support\Str::limit($facility->description, 120) }}</p>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </section>
    @endif
@endsection
