@extends('layouts.admin')

@section('title', 'Ubah Fasilitas')
@section('admin_title', 'Ubah Fasilitas')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.facilities._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                <x-button :href="route('admin.facilities.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
