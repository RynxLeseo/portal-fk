@extends('layouts.admin')

@section('title', 'Ubah Tautan')
@section('admin_title', 'Ubah Tautan')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.site-links.update', $siteLink) }}">
            @csrf
            @method('PUT')
            @include('admin.site-links._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                <x-button :href="route('admin.site-links.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
