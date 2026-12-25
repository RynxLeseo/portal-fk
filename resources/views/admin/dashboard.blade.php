@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('admin_title', 'Dashboard Admin')

@section('content')
    <p class="text-muted">
        Selamat datang kembali, <span class="font-semibold text-charcoal">{{ auth()->user()->name }}</span>.
        Berikut ringkasan pengelolaan portal Fakultas Kedokteran UJANG.
    </p>

    @php
        $cards = $isAdmin
            ? [
                ['label' => 'Pengguna', 'value' => $usersCount, 'note' => 'Akun admin & editor'],
                ['label' => 'Berita Terbit', 'value' => $newsPublishedCount, 'note' => $newsDraftCount.' draf berita'],
                ['label' => 'Pengumuman Terbit', 'value' => $announcementPublishedCount, 'note' => $announcementDraftCount.' draf pengumuman'],
                ['label' => 'Webinar Mendatang', 'value' => $upcomingWebinarsCount, 'note' => 'Webinar terbit'],
                ['label' => 'Total Pendaftar', 'value' => $registrationsCount, 'note' => 'Status terdaftar'],
                ['label' => 'Program Studi', 'value' => $studyProgramsCount, 'note' => 'Program terdaftar'],
                ['label' => 'Fasilitas', 'value' => $facilitiesCount, 'note' => 'Fasilitas terdaftar'],
                ['label' => 'Hero Slide Aktif', 'value' => $activeHeroSlidesCount, 'note' => $siteLinksCount.' tautan sistem informasi'],
            ]
            : [
                ['label' => 'Berita Terbit', 'value' => $newsPublishedCount, 'note' => $newsDraftCount.' draf berita'],
                ['label' => 'Berita Draf', 'value' => $newsDraftCount, 'note' => 'Belum tampil di publik'],
                ['label' => 'Pengumuman Terbit', 'value' => $announcementPublishedCount, 'note' => $announcementDraftCount.' draf pengumuman'],
                ['label' => 'Pengumuman Draf', 'value' => $announcementDraftCount, 'note' => 'Belum tampil di publik'],
            ];
    @endphp

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($cards as $card)
            <x-card class="p-5">
                <p class="text-sm font-semibold text-muted">{{ $card['label'] }}</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-charcoal">{{ $card['value'] }}</p>
                <p class="mt-1 text-sm text-muted">{{ $card['note'] }}</p>
            </x-card>
        @endforeach
    </div>

    <div class="mt-8 grid min-w-0 gap-6 lg:grid-cols-2">
        <section aria-labelledby="konten-terbaru-heading">
            <h2 id="konten-terbaru-heading" class="text-xl font-bold text-charcoal">Konten Terbaru</h2>

            @if ($latestPosts->isEmpty())
                <p class="mt-4 rounded-xl border border-crimson/15 bg-white p-5 text-muted">
                    Belum ada berita atau pengumuman.
                </p>
            @else
                <x-card class="mt-4 divide-y divide-crimson/10">
                    @foreach ($latestPosts as $post)
                        <div class="flex min-w-0 items-start justify-between gap-3 p-4">
                            <div class="min-w-0">
                                @if ($post->is_published && $post->published_at !== null && $post->published_at->lessThanOrEqualTo(now()))
                                    <a
                                        href="{{ $post->type === \App\Models\Post::TYPE_BERITA ? route('berita.show', $post->slug) : route('pengumuman.show', $post->slug) }}"
                                        class="font-semibold leading-snug text-charcoal [overflow-wrap:anywhere] hover:text-crimson hover:underline"
                                    >
                                        {{ $post->title }}
                                    </a>
                                @else
                                    <span class="font-semibold leading-snug text-charcoal [overflow-wrap:anywhere]">{{ $post->title }}</span>
                                @endif

                                <p class="mt-1 text-sm text-muted">
                                    {{ \App\Models\Post::TYPES[$post->type] ?? $post->type }}
                                    @if ($post->user)
                                        &bull; {{ $post->user->name }}
                                    @endif
                                    @if ($post->published_at)
                                        &bull; {{ $post->published_at->locale('id')->translatedFormat('d F Y') }}
                                    @endif
                                </p>
                            </div>

                            <x-status-label :status="$post->is_published ? 'terbit' : 'draf'" class="shrink-0" />
                        </div>
                    @endforeach
                </x-card>
            @endif
        </section>

        @if ($isAdmin)
            <section aria-labelledby="webinar-mendatang-heading">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="webinar-mendatang-heading" class="text-xl font-bold text-charcoal">Webinar Mendatang</h2>
                    <a href="{{ route('webinar.index') }}" class="text-sm font-semibold text-crimson hover:underline">Lihat Kalender</a>
                </div>

                @if ($latestWebinars->isEmpty())
                    <p class="mt-4 rounded-xl border border-crimson/15 bg-white p-5 text-muted">
                        Belum ada webinar mendatang yang terbit.
                    </p>
                @else
                    <x-card class="mt-4 divide-y divide-crimson/10">
                        @foreach ($latestWebinars as $webinar)
                            <div class="flex min-w-0 items-start justify-between gap-3 p-4">
                                <div class="min-w-0">
                                    <a href="{{ route('webinar.show', $webinar->slug) }}" class="font-semibold leading-snug text-charcoal [overflow-wrap:anywhere] hover:text-crimson hover:underline">
                                        {{ $webinar->title }}
                                    </a>
                                    <p class="mt-1 text-sm text-muted">
                                        {{ $webinar->starts_at?->locale('id')->translatedFormat('d F Y') }}
                                        @if ($webinar->starts_at)
                                            &bull; {{ $webinar->starts_at->format('H.i') }} WIB
                                        @endif
                                        &bull; {{ $webinar->quota === null ? 'Kuota tidak terbatas' : 'Sisa '.$webinar->remainingQuota($webinar->registrations_count).' dari '.$webinar->quota }}
                                    </p>
                                </div>

                                <x-status-label :status="$webinar->statusKey($webinar->registrations_count)" class="shrink-0" />
                            </div>
                        @endforeach
                    </x-card>
                @endif
            </section>
        @endif
    </div>
@endsection
