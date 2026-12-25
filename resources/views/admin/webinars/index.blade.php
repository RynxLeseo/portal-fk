@extends('layouts.admin')

@section('title', 'Kelola Webinar')
@section('admin_title', 'Kelola Webinar')

@section('content')
    @include('admin.partials.errors')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal">Daftar Webinar</h2>
            <p class="mt-1 text-sm text-muted">Kelola jadwal, kuota, dan status publikasi webinar.</p>
        </div>
        <x-button :href="route('admin.webinars.create')" variant="primary" size="sm">Tambah Webinar</x-button>
    </div>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[760px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Judul &amp; Pembicara</th>
                        <th scope="col" class="px-4 py-3 font-bold">Jadwal</th>
                        <th scope="col" class="px-4 py-3 font-bold">Status</th>
                        <th scope="col" class="px-4 py-3 font-bold">Kuota</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($webinars as $webinar)
                        @php
                            $remaining = $webinar->quota === null
                                ? null
                                : $webinar->remainingQuota($webinar->registrations_count);
                        @endphp
                        <tr>
                            <td class="max-w-xs px-4 py-3">
                                <span class="font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $webinar->title }}</span>
                                <span class="block text-xs text-muted [overflow-wrap:anywhere]">{{ $webinar->speaker }} &bull; /{{ $webinar->slug }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-muted">
                                {{ $webinar->starts_at?->locale('id')->translatedFormat('d F Y') }}
                                @if ($webinar->starts_at)
                                    <span class="block text-xs">{{ $webinar->starts_at->format('H.i') }} WIB</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-status-label :status="$webinar->statusKey($webinar->registrations_count)" />
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-muted">
                                @if ($webinar->quota === null)
                                    Tidak terbatas
                                @else
                                    Sisa {{ $remaining }} dari {{ $webinar->quota }}
                                @endif
                                <span class="block text-xs">Terdaftar: {{ $webinar->registrations_count }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2">
                                    @if ($webinar->is_published)
                                        <x-button :href="route('webinar.show', $webinar->slug)" variant="outline" size="sm">Lihat Publik</x-button>
                                    @endif
                                    <x-button :href="route('admin.webinars.registrations.index', $webinar)" variant="secondary" size="sm">
                                        Pendaftar ({{ $webinar->registrations_count }})
                                    </x-button>
                                    <x-button :href="route('admin.webinars.edit', $webinar)" variant="secondary" size="sm">Ubah</x-button>
                                    <x-delete-button :action="route('admin.webinars.destroy', $webinar)" :item-name="$webinar->title" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada webinar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($webinars->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $webinars->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
