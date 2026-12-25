@extends('layouts.admin')

@section('title', 'Kelola Hero Slider')
@section('admin_title', 'Kelola Hero Slider')

@section('content')
    @include('admin.partials.errors')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal">Daftar Hero Slider</h2>
            <p class="mt-1 text-sm text-muted">Slide aktif tampil di beranda sesuai urutan.</p>
        </div>
        <x-button :href="route('admin.hero-slides.create')" variant="primary" size="sm">Tambah Hero Slider</x-button>
    </div>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[640px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Urutan</th>
                        <th scope="col" class="px-4 py-3 font-bold">Judul</th>
                        <th scope="col" class="px-4 py-3 font-bold">Status</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($heroSlides as $slide)
                        <tr>
                            <td class="px-4 py-3 tabular-nums text-muted">{{ $slide->sort_order }}</td>
                            <td class="max-w-xs px-4 py-3">
                                <span class="font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $slide->title }}</span>
                                @if ($slide->subtitle)
                                    <span class="block text-xs text-muted [overflow-wrap:anywhere]">{{ $slide->subtitle }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-status-label :status="$slide->is_active ? 'aktif' : 'draf'" :label="$slide->is_active ? 'Aktif' : 'Nonaktif'" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <x-button :href="route('admin.hero-slides.edit', $slide)" variant="secondary" size="sm">Ubah</x-button>
                                    <x-delete-button :action="route('admin.hero-slides.destroy', $slide)" :item-name="$slide->title" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada hero slider.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($heroSlides->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $heroSlides->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
