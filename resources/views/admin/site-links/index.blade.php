@extends('layouts.admin')

@section('title', 'Kelola Tautan Sistem Informasi')
@section('admin_title', 'Kelola Tautan Sistem Informasi')

@section('content')
    @include('admin.partials.errors')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal">Daftar Tautan</h2>
            <p class="mt-1 text-sm text-muted">Tautan ini tampil pada footer halaman publik sesuai urutan.</p>
        </div>
        <x-button :href="route('admin.site-links.create')" variant="primary" size="sm">Tambah Tautan</x-button>
    </div>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[640px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Urutan</th>
                        <th scope="col" class="px-4 py-3 font-bold">Label</th>
                        <th scope="col" class="px-4 py-3 font-bold">URL</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($siteLinks as $siteLink)
                        <tr>
                            <td class="px-4 py-3 tabular-nums text-muted">{{ $siteLink->sort_order }}</td>
                            <td class="px-4 py-3 font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $siteLink->label }}</td>
                            <td class="max-w-xs px-4 py-3">
                                <a href="{{ $siteLink->url }}" target="_blank" rel="noopener noreferrer" class="text-crimson [overflow-wrap:anywhere] hover:underline">{{ $siteLink->url }}</a>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <x-button :href="route('admin.site-links.edit', $siteLink)" variant="secondary" size="sm">Ubah</x-button>
                                    <x-delete-button :action="route('admin.site-links.destroy', $siteLink)" :item-name="$siteLink->label" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada tautan sistem informasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($siteLinks->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $siteLinks->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
