@extends('layouts.admin')

@section('title', 'Kelola '.$heading)
@section('admin_title', 'Kelola '.$heading)

@section('content')
    @include('admin.partials.errors')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal">Daftar {{ $heading }}</h2>
            <p class="mt-1 text-sm text-muted">Kelola {{ strtolower($heading) }} yang tampil di halaman publik.</p>
        </div>
        <x-button :href="route($type === \App\Models\Post::TYPE_BERITA ? 'admin.berita.create' : 'admin.pengumuman.create')" variant="primary" size="sm">
            Tambah {{ $heading }}
        </x-button>
    </div>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[640px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Judul</th>
                        <th scope="col" class="px-4 py-3 font-bold">Penulis</th>
                        <th scope="col" class="px-4 py-3 font-bold">Status</th>
                        <th scope="col" class="px-4 py-3 font-bold">Tanggal Terbit</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($posts as $post)
                        @php
                            $isPubliclyPublished = $post->is_published
                                && $post->published_at !== null
                                && $post->published_at->lessThanOrEqualTo(now());
                        @endphp
                        <tr>
                            <td class="max-w-xs px-4 py-3">
                                <span class="font-semibold text-charcoal [overflow-wrap:anywhere]">{{ $post->title }}</span>
                                <span class="block text-xs text-muted [overflow-wrap:anywhere]">/{{ $post->slug }}</span>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $post->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($isPubliclyPublished)
                                    <x-status-label status="terbit" />
                                @elseif ($post->is_published)
                                    <x-status-label status="draf" label="Terjadwal" />
                                @else
                                    <x-status-label status="draf" />
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-muted">
                                {{ $post->published_at?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2">
                                    @if ($isPubliclyPublished)
                                        <x-button
                                            :href="$type === \App\Models\Post::TYPE_BERITA ? route('berita.show', $post->slug) : route('pengumuman.show', $post->slug)"
                                            variant="outline"
                                            size="sm"
                                        >Lihat Publik</x-button>
                                    @endif
                                    <x-button
                                        :href="route($type === \App\Models\Post::TYPE_BERITA ? 'admin.berita.edit' : 'admin.pengumuman.edit', $post)"
                                        variant="secondary"
                                        size="sm"
                                    >Ubah</x-button>
                                    <x-delete-button
                                        :action="route($type === \App\Models\Post::TYPE_BERITA ? 'admin.berita.destroy' : 'admin.pengumuman.destroy', $post)"
                                        :item-name="$post->title"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada {{ strtolower($heading) }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $posts->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
