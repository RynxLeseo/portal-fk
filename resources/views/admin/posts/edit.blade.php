@extends('layouts.admin')

@section('title', 'Ubah '.$heading)
@section('admin_title', 'Ubah '.$heading)

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route($type === \App\Models\Post::TYPE_BERITA ? 'admin.berita.update' : 'admin.pengumuman.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.posts._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                <x-button :href="route($type === \App\Models\Post::TYPE_BERITA ? 'admin.berita.index' : 'admin.pengumuman.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
