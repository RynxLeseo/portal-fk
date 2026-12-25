@extends('layouts.admin')

@section('title', 'Kelola Program Studi')
@section('admin_title', 'Kelola Program Studi')

@section('content')
    @include('admin.partials.errors')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal">Daftar Program Studi</h2>
            <p class="mt-1 text-sm text-muted">Program studi yang tampil di halaman publik.</p>
        </div>
        <x-button :href="route('admin.study-programs.create')" variant="primary" size="sm">Tambah Program Studi</x-button>
    </div>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[640px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Nama</th>
                        <th scope="col" class="px-4 py-3 font-bold">Jenjang</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($studyPrograms as $studyProgram)
                        <tr>
                            <td class="max-w-xs px-4 py-3">
                                <span class="font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $studyProgram->name }}</span>
                                <span class="block text-xs text-muted [overflow-wrap:anywhere]">/{{ $studyProgram->slug }}</span>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $studyProgram->degree }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <x-button :href="route('program-studi.show', $studyProgram->slug)" variant="outline" size="sm">Lihat Publik</x-button>
                                    <x-button :href="route('admin.study-programs.edit', $studyProgram)" variant="secondary" size="sm">Ubah</x-button>
                                    <x-delete-button :action="route('admin.study-programs.destroy', $studyProgram)" :item-name="$studyProgram->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-muted">Belum ada program studi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($studyPrograms->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $studyPrograms->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
