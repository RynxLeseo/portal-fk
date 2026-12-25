@extends('layouts.admin')

@section('title', 'Tambah Tautan')
@section('admin_title', 'Tambah Tautan')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.site-links.store') }}">
            @csrf
            @include('admin.site-links._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Tautan</x-button>
                <x-button :href="route('admin.site-links.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
