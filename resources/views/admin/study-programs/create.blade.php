@extends('layouts.admin')

@section('title', 'Tambah Program Studi')
@section('admin_title', 'Tambah Program Studi')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.study-programs.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.study-programs._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Program Studi</x-button>
                <x-button :href="route('admin.study-programs.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
