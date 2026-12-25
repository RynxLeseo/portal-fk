@extends('layouts.admin')

@section('title', 'Data Pendaftar Webinar')
@section('admin_title', 'Data Pendaftar Webinar')

@section('content')
    @include('admin.partials.errors')

    <div>
        <h2 class="text-xl font-bold text-charcoal">
            @if ($selectedWebinar)
                Pendaftar: {{ $selectedWebinar->title }}
            @else
                Semua Pendaftar Webinar
            @endif
        </h2>
        <p class="mt-1 text-sm text-muted">Pantau peserta terdaftar atau dibatalkan. Tanggal daftar adalah tanggal pendaftaran peserta.</p>
    </div>

    <x-card class="mt-6 p-4 sm:p-5">
        <form method="GET" action="{{ $selectedWebinar ? route('admin.webinars.registrations.index', $selectedWebinar) : route('admin.registrations.index') }}" class="grid gap-3 md:grid-cols-[1fr_200px_1fr_auto]" role="search">
            @if ($selectedWebinar)
                <input type="hidden" name="webinar_id" value="{{ $selectedWebinar->id }}">
                <p class="flex items-center rounded-lg border border-crimson/15 bg-cream/60 px-4 py-2.5 text-sm font-semibold text-charcoal [overflow-wrap:anywhere]">
                    {{ $selectedWebinar->title }}
                </p>
            @else
                <div>
                    <label for="webinar_id" class="sr-only">Filter webinar</label>
                    <select id="webinar_id" name="webinar_id" class="form-input">
                        <option value="">Semua Webinar</option>
                        @foreach ($webinars as $webinarOption)
                            <option value="{{ $webinarOption->id }}" @selected((string) $selectedWebinarId === (string) $webinarOption->id)>
                                {{ $webinarOption->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label for="status" class="sr-only">Filter status</label>
                <select id="status" name="status" class="form-input">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Registration::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="q" class="sr-only">Cari nama atau instansi</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari nama atau instansi..." class="form-input">
            </div>

            <div class="flex gap-2">
                <x-button type="submit" variant="primary" size="sm" class="h-[46px]">Terapkan</x-button>
                @if ($selectedWebinar)
                    <x-button :href="route('admin.registrations.index')" variant="secondary" size="sm" class="h-[46px]">Semua Webinar</x-button>
                @elseif ($search !== '' || $selectedStatus !== '' || $selectedWebinarId)
                    <x-button :href="route('admin.registrations.index')" variant="secondary" size="sm" class="h-[46px]">Atur Ulang</x-button>
                @endif
            </div>
        </form>
    </x-card>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[900px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Nama Peserta</th>
                        <th scope="col" class="px-4 py-3 font-bold">Kontak</th>
                        <th scope="col" class="px-4 py-3 font-bold">Instansi &amp; Kategori</th>
                        <th scope="col" class="px-4 py-3 font-bold">Tanggal Daftar</th>
                        <th scope="col" class="px-4 py-3 font-bold">Webinar</th>
                        <th scope="col" class="px-4 py-3 font-bold">Status</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($registrations as $registration)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $registration->name }}</td>
                            <td class="px-4 py-3">
                                <span class="block [overflow-wrap:anywhere]">{{ $registration->email }}</span>
                                <span class="block text-muted">{{ $registration->phone }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="block [overflow-wrap:anywhere]">{{ $registration->institution }}</span>
                                <span class="block text-xs text-muted">{{ \App\Models\Registration::PARTICIPANT_TYPES[$registration->participant_type] ?? $registration->participant_type }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-muted">
                                {{ $registration->created_at?->locale('id')->translatedFormat('d F Y') }}
                                <span class="block text-xs">{{ $registration->created_at?->format('H.i') }} WIB</span>
                            </td>
                            <td class="max-w-xs px-4 py-3 [overflow-wrap:anywhere]">
                                @if ($registration->webinar?->is_published)
                                    <a href="{{ route('webinar.show', $registration->webinar->slug) }}" class="font-semibold text-crimson hover:underline">
                                        {{ $registration->webinar->title }}
                                    </a>
                                @else
                                    <span class="font-semibold text-charcoal">{{ $registration->webinar?->title ?? '-' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-status-label :status="$registration->status" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.registrations.update-status', $registration) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="status-{{ $registration->id }}" class="sr-only">Ubah status {{ $registration->name }}</label>
                                        <select id="status-{{ $registration->id }}" name="status" class="rounded-lg border border-crimson/20 bg-white px-2.5 py-2 text-sm font-semibold text-charcoal focus:border-crimson focus:outline-none focus:ring-2 focus:ring-crimson/20">
                                            @foreach (\App\Models\Registration::STATUSES as $value => $label)
                                                <option value="{{ $value }}" @selected($registration->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <x-button type="submit" variant="secondary" size="sm">Simpan</x-button>
                                    </form>

                                    <x-delete-button :action="route('admin.registrations.destroy', $registration)" :item-name="$registration->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-muted">Belum ada pendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($registrations->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $registrations->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
