@extends('layouts.admin')

@section('title', 'Tambah Hero Slider')
@section('admin_title', 'Tambah Hero Slider')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.hero-slides._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Hero Slider</x-button>
                <x-button :href="route('admin.hero-slides.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
