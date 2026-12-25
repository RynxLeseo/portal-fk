@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('admin_title', 'Kelola Fasilitas')

@section('content')
    @include('admin.partials.errors')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal">Daftar Fasilitas</h2>
            <p class="mt-1 text-sm text-muted">Fasilitas yang tampil di halaman publik.</p>
        </div>
        <x-button :href="route('admin.facilities.create')" variant="primary" size="sm">Tambah Fasilitas</x-button>
    </div>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[640px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Nama</th>
                        <th scope="col" class="px-4 py-3 font-bold">Deskripsi</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($facilities as $facility)
                        <tr>
                            <td class="max-w-xs px-4 py-3 font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $facility->name }}</td>
                            <td class="max-w-sm px-4 py-3 text-muted [overflow-wrap:anywhere]">{{ \Illuminate\Support\Str::limit($facility->description, 100) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <x-button :href="route('admin.facilities.edit', $facility)" variant="secondary" size="sm">Ubah</x-button>
                                    <x-delete-button :action="route('admin.facilities.destroy', $facility)" :item-name="$facility->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-muted">Belum ada fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facilities->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $facilities->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
