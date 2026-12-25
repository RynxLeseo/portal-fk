@extends('layouts.admin')

@section('title', 'Ubah '.$heading)
@section('admin_title', 'Ubah '.$heading)

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form
            method="POST"
            action="{{ $page->slug === 'sambutan' ? route('admin.pages.sambutan.update') : route('admin.pages.visi-misi.update') }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="form-label">Judul</label>
                <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $page->title) }}" class="form-input">
                @error('title') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4">
                <span class="form-label">Slug Halaman</span>
                <p class="flex h-[46px] items-center rounded-lg border border-crimson/15 bg-cream/60 px-4 text-sm font-semibold text-charcoal" aria-readonly="true">{{ $page->slug }}</p>
                <p class="form-hint">Slug tetap agar halaman publik tidak berubah alamatnya.</p>
            </div>

            <div class="mt-4">
                <label for="body" class="form-label">Isi</label>
                <textarea id="body" name="body" required rows="12" class="form-input" placeholder="Tulis isi halaman di sini...">{{ old('body', $page->body) }}</textarea>
                <p class="form-hint">HTML sederhana diperbolehkan dan akan ditampilkan di halaman publik.</p>
                @error('body') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4">
                <label for="image" class="form-label">Gambar (kosongkan bila tidak diubah)</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
                <p class="form-hint">Format JPG, JPEG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
                @error('image') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror

                @if (! empty($page->image))
                    @php
                        $currentImageUrl = str_starts_with($page->image, 'http://') || str_starts_with($page->image, 'https://')
                            ? $page->image
                            : asset('storage/'.$page->image);
                    @endphp
                    <img src="{{ $currentImageUrl }}" alt="Gambar {{ $heading }} saat ini" class="mt-3 h-40 w-full max-w-sm rounded-lg border border-crimson/10 object-cover">
                @endif
            </div>

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                <x-button :href="$page->slug === 'sambutan' ? route('home') : route('profil')" variant="secondary">Lihat Halaman Publik</x-button>
            </div>
        </form>
    </x-card>
@endsection
