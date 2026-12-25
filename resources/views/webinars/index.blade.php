@extends('layouts.public')

@section('title', 'Kalender Webinar')

@section('content')
    @php
        $daysInMonth = (int) $monthStart->copy()->daysInMonth;
        $leadingBlanks = ((int) $monthStart->dayOfWeek + 6) % 7;
        $trailingBlanks = (7 - (($leadingBlanks + $daysInMonth) % 7)) % 7;
        $weekdayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    @endphp

    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">Kalender Webinar</span>
        </nav>

        <h1 class="mt-6 text-3xl font-bold text-charcoal sm:text-4xl">Kalender Webinar</h1>
        <p class="mt-3 max-w-2xl text-muted">
            Jadwal webinar Fakultas Kedokteran UJANG pada bulan yang dipilih. Pilih tanggal atau daftar webinar untuk melihat detail dan pendaftarannya.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
            <x-button :href="route('webinar.index', ['bulan' => $previousMonth])" variant="secondary" size="sm">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6"/>
                </svg>
                Bulan Sebelumnya
            </x-button>

            <h2 class="order-first w-full text-center text-xl font-bold text-charcoal sm:order-none sm:w-auto sm:text-2xl" aria-live="polite">
                {{ $monthLabel }}
            </h2>

            <x-button :href="route('webinar.index', ['bulan' => $nextMonth])" variant="secondary" size="sm">
                Bulan Berikutnya
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                </svg>
            </x-button>
        </div>

        <div class="mt-8 hidden overflow-hidden rounded-xl border border-crimson/15 bg-white md:block">
            <div class="grid grid-cols-7 bg-cream/70" aria-hidden="true">
                @foreach ($weekdayLabels as $index => $label)
                    <div @class([
                        'border-r border-crimson/10 py-3 text-center text-xs font-bold uppercase tracking-wide last:border-r-0',
                        'text-crimson' => $index === 6,
                        'text-charcoal' => $index !== 6,
                    ])>{{ $label }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7">
                @for ($i = 0; $i < $leadingBlanks; $i++)
                    <div class="min-h-28 border-b border-r border-crimson/10 bg-cream/30" aria-hidden="true"></div>
                @endfor

                @for ($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $date = $monthStart->copy()->day($day);
                        $dateKey = $date->format('Y-m-d');
                        $dayWebinars = $webinarsByDate->get($dateKey, collect());
                        $isToday = $date->isToday();
                    @endphp

                    <div @class([
                        'min-h-28 border-b border-r border-crimson/10 p-2',
                        'bg-cream/60' => $isToday,
                    ])>
                        <span @class([
                            'inline-flex h-7 w-7 items-center justify-center rounded-full text-sm font-bold',
                            'bg-crimson text-white' => $isToday,
                            'text-charcoal' => ! $isToday,
                        ])>{{ $day }}</span>

                        @foreach ($dayWebinars as $webinar)
                            <a href="{{ route('webinar.show', $webinar->slug) }}" class="mt-2 block rounded-md bg-cream px-2 py-1.5 ring-1 ring-crimson/15 transition-colors hover:bg-crimson/10">
                                <span class="block text-[11px] font-bold text-crimson">{{ $webinar->starts_at?->format('H.i') }} WIB</span>
                                <span class="block text-xs font-semibold leading-snug text-charcoal line-clamp-2 [overflow-wrap:anywhere]">{{ $webinar->title }}</span>
                                <x-status-label :status="$webinar->statusKey($webinar->registrations_count)" class="mt-1" />
                            </a>
                        @endforeach
                    </div>
                @endfor

                @for ($i = 0; $i < $trailingBlanks; $i++)
                    <div class="min-h-28 border-b border-r border-crimson/10 bg-cream/30" aria-hidden="true"></div>
                @endfor
            </div>
        </div>

        <section class="mt-8 md:hidden" aria-labelledby="jadwal-per-tanggal-heading">
            <h2 id="jadwal-per-tanggal-heading" class="text-xl font-bold text-charcoal">Jadwal Webinar per Tanggal</h2>

            @if ($webinars->isEmpty())
                <p class="mt-4 rounded-xl border border-crimson/15 bg-cream p-5 text-charcoal">
                    Belum ada webinar terjadwal pada bulan ini. Silakan pilih bulan lain.
                </p>
            @else
                <div class="mt-4 space-y-6">
                    @foreach ($webinarsByDate as $dateKey => $dayWebinars)
                        <div>
                            <h3 class="text-sm font-bold uppercase tracking-wide text-crimson">
                                {{ \Carbon\Carbon::parse($dateKey)->locale('id')->translatedFormat('l, d F Y') }}
                            </h3>

                            <div class="mt-3 space-y-3">
                                @foreach ($dayWebinars as $webinar)
                                    <x-card class="min-w-0 p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-crimson">{{ $webinar->starts_at?->format('H.i') }} WIB</p>
                                                <h4 class="mt-1 font-bold leading-snug text-charcoal [overflow-wrap:anywhere]">
                                                    <a href="{{ route('webinar.show', $webinar->slug) }}" class="hover:text-crimson hover:underline">{{ $webinar->title }}</a>
                                                </h4>
                                                <p class="mt-1 text-sm text-muted [overflow-wrap:anywhere]">{{ $webinar->location }}</p>
                                            </div>

                                            <x-status-label :status="$webinar->statusKey($webinar->registrations_count)" class="shrink-0" />
                                        </div>

                                        <div class="mt-3">
                                            <x-button :href="route('webinar.show', $webinar->slug)" variant="secondary" size="sm">Detail &amp; Daftar</x-button>
                                        </div>
                                    </x-card>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="mt-12 hidden md:block" aria-labelledby="daftar-bulan-ini-heading">
            @if ($webinars->isEmpty())
                <p class="rounded-xl border border-crimson/15 bg-cream p-5 text-charcoal">
                    Belum ada webinar terjadwal pada bulan ini. Silakan pilih bulan lain.
                </p>
            @else
                <div id="daftar-bulan-ini-heading">
                    <h2 class="text-2xl font-bold text-charcoal">Daftar Webinar Bulan Ini</h2>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($webinars as $webinar)
                        <x-webinar-card :webinar="$webinar" :registered-count="$webinar->registrations_count" />
                    @endforeach
                </div>
            @endif
        </section>
    </section>
@endsection
