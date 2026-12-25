@extends('layouts.public')

@section('title', $webinar->title)

@section('content')
    @php
        $posterUrl = null;
        if (! empty($webinar->poster)) {
            $posterUrl = str_starts_with($webinar->poster, 'http://') || str_starts_with($webinar->poster, 'https://')
                ? $webinar->poster
                : asset('storage/'.$webinar->poster);
        }

        $remainingQuota = $webinar->quota === null
            ? null
            : $webinar->remainingQuota($webinar->registrations_count);

        $quotaText = $webinar->quota === null
            ? 'Kuota tidak terbatas'
            : ($remainingQuota > 0
                ? 'Sisa '.$remainingQuota.' dari '.$webinar->quota.' peserta'
                : 'Kuota telah penuh');

        $inputClasses = 'w-full min-w-0 rounded-lg border border-crimson/20 bg-white px-4 py-2.5 text-base text-charcoal placeholder:text-muted focus:border-crimson focus:outline-none focus:ring-2 focus:ring-crimson/20 disabled:bg-cream/60 disabled:text-muted';
    @endphp

    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="font-semibold text-crimson hover:underline">Beranda</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <a href="{{ route('webinar.index') }}" class="font-semibold text-crimson hover:underline">Kalender Webinar</a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span aria-current="page" class="font-semibold text-charcoal">{{ \Illuminate\Support\Str::limit($webinar->title, 50) }}</span>
        </nav>

        <div class="mt-8 grid min-w-0 gap-10 lg:grid-cols-12">
            <div class="min-w-0 lg:col-span-7">
                @if ($posterUrl)
                    <img src="{{ $posterUrl }}" alt="Poster webinar {{ $webinar->title }}" class="h-72 w-full rounded-xl border border-crimson/10 object-cover sm:h-96">
                @else
                    <div class="flex h-72 w-full items-center justify-center rounded-xl border border-crimson/10 bg-cream px-6 text-center sm:h-96" aria-hidden="true">
                        <div>
                            <svg class="mx-auto h-14 w-14 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4"/>
                            </svg>
                            <p class="mt-3 font-semibold text-crimson">Poster Webinar</p>
                        </div>
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-status-label :status="$statusKey" />
                    <span class="text-sm font-semibold text-charcoal">{{ $quotaText }}</span>
                </div>

                <h1 class="mt-4 text-3xl font-bold leading-tight text-charcoal [overflow-wrap:anywhere] sm:text-4xl">{{ $webinar->title }}</h1>

                <x-card class="mt-8 p-5 sm:p-6">
                    <dl class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-crimson">Pembicara</dt>
                            <dd class="mt-1 font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $webinar->speaker }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-crimson">Lokasi / Platform</dt>
                            <dd class="mt-1 font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $webinar->location }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-crimson">Tanggal Kegiatan</dt>
                            <dd class="mt-1 font-semibold text-charcoal">
                                {{ $webinar->starts_at?->locale('id')->translatedFormat('l, d F Y') }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-crimson">Waktu</dt>
                            <dd class="mt-1 font-semibold text-charcoal">
                                @if ($webinar->starts_at)
                                    {{ $webinar->starts_at->format('H.i') }} WIB
                                @endif
                                @if ($webinar->ends_at)
                                    &ndash; {{ $webinar->ends_at->format('H.i') }} WIB
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-crimson">Batas Pendaftaran</dt>
                            <dd class="mt-1 font-semibold text-charcoal">
                                {{ $webinar->registration_deadline?->locale('id')->translatedFormat('l, d F Y') }}
                                @if ($webinar->registration_deadline)
                                    <span class="whitespace-nowrap">{{ $webinar->registration_deadline->format('H.i') }} WIB</span>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-crimson">Sisa Kuota</dt>
                            <dd class="mt-1 font-semibold text-charcoal">{{ $quotaText }}</dd>
                        </div>
                    </dl>
                </x-card>

                <section class="mt-10" aria-labelledby="tentang-webinar-heading">
                    <h2 id="tentang-webinar-heading" class="text-2xl font-bold text-charcoal">Tentang Webinar</h2>
                    <div class="content-body mt-4">
                        {!! $webinar->description !!}
                    </div>
                </section>
            </div>

            <div class="min-w-0 lg:col-span-5">
                <aside class="rounded-xl border border-crimson/15 bg-white p-6 lg:sticky lg:top-28" aria-labelledby="form-pendaftaran-heading">
                    <h2 id="form-pendaftaran-heading" class="text-xl font-bold text-charcoal sm:text-2xl">Formulir Pendaftaran Webinar</h2>

                    @if (session('status'))
                        <p class="mt-4 flex items-start gap-2 rounded-lg bg-cream p-3 text-sm font-semibold text-charcoal ring-1 ring-crimson/25" role="status">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.5 2.5 4.5-5"/>
                            </svg>
                            <span>{{ session('status') }}</span>
                        </p>
                    @endif

                    @if ($errors->any())
                        <div class="mt-4 rounded-lg bg-cream p-3 ring-1 ring-crimson/25" role="alert">
                            <p class="flex items-start gap-2 text-sm font-bold text-crimson">
                                <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" d="M12 8v5m0 3.5v.5"/>
                                </svg>
                                <span>Pendaftaran belum dapat disimpan. Periksa kembali:</span>
                            </p>
                            <ul class="mt-2 list-disc space-y-1 pl-9 text-sm text-charcoal">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($statusKey === 'dibuka')
                        <p class="mt-3 text-sm leading-relaxed text-muted">
                            Pendaftaran dibuka sampai {{ $webinar->registration_deadline?->locale('id')->translatedFormat('d F Y') }}. Lengkapi data diri dengan benar.
                        </p>
                    @elseif ($statusKey === 'penuh')
                        <p class="mt-3 flex items-start gap-2 rounded-lg bg-cream p-3 text-sm font-semibold text-charcoal ring-1 ring-crimson/20">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 8v5m0 3.5v.5"/>
                            </svg>
                            <span>Kuota webinar ini telah penuh. Pendaftaran ditutup.</span>
                        </p>
                    @elseif ($statusKey === 'ditutup')
                        <p class="mt-3 flex items-start gap-2 rounded-lg bg-cream p-3 text-sm font-semibold text-charcoal ring-1 ring-crimson/20">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 8v5m0 3.5v.5"/>
                            </svg>
                            <span>Batas waktu pendaftaran telah lewat. Pendaftaran ditutup.</span>
                        </p>
                    @elseif ($statusKey === 'selesai')
                        <p class="mt-3 flex items-start gap-2 rounded-lg bg-cream p-3 text-sm font-semibold text-charcoal ring-1 ring-crimson/20">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                            <span>Webinar ini sudah berlangsung. Pendaftaran ditutup.</span>
                        </p>
                    @endif

                    <form method="post" action="{{ route('webinar.register.store', $webinar->slug) }}" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-semibold text-charcoal">Nama Lengkap</label>
                            <input id="name" name="name" type="text" required @disabled($statusKey !== 'dibuka') value="{{ old('name') }}" placeholder="Nama lengkap peserta" class="{{ $inputClasses }}">
                            @error('name') <p class="mt-1.5 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-charcoal">Alamat Email</label>
                            <input id="email" name="email" type="email" required @disabled($statusKey !== 'dibuka') value="{{ old('email') }}" placeholder="nama@contoh.ac.id" class="{{ $inputClasses }}">
                            @error('email') <p class="mt-1.5 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-semibold text-charcoal">Nomor HP</label>
                            <input id="phone" name="phone" type="tel" inputmode="tel" required @disabled($statusKey !== 'dibuka') value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="{{ $inputClasses }}">
                            @error('phone') <p class="mt-1.5 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="institution" class="mb-1.5 block text-sm font-semibold text-charcoal">Instansi</label>
                            <input id="institution" name="institution" type="text" required @disabled($statusKey !== 'dibuka') value="{{ old('institution') }}" placeholder="Universitas / rumah sakit / institusi" class="{{ $inputClasses }}">
                            @error('institution') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="participant_type" class="mb-1.5 block text-sm font-semibold text-charcoal">Kategori Peserta</label>
                            <select id="participant_type" name="participant_type" required @disabled($statusKey !== 'dibuka') class="{{ $inputClasses }}">
                                <option value="" disabled @selected(old('participant_type') === null)>Pilih kategori peserta</option>
                                @foreach (\App\Models\Registration::PARTICIPANT_TYPES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('participant_type') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('participant_type') <p class="mt-1.5 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
                        </div>

                        <x-button type="submit" variant="primary" :disabled="$statusKey !== 'dibuka'" class="w-full">Daftar Webinar</x-button>
                    </form>
                </aside>
            </div>
        </div>
    </section>
@endsection
