@extends('layouts.admin')

@section('title', 'Tambah '.$heading)
@section('admin_title', 'Tambah '.$heading)

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route($type === \App\Models\Post::TYPE_BERITA ? 'admin.berita.store' : 'admin.pengumuman.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.posts._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan {{ $heading }}</x-button>
                <x-button :href="route($type === \App\Models\Post::TYPE_BERITA ? 'admin.berita.index' : 'admin.pengumuman.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
