@extends('layouts.admin')

@section('title', 'Ubah Program Studi')
@section('admin_title', 'Ubah Program Studi')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.study-programs.update', $studyProgram) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.study-programs._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                <x-button :href="route('admin.study-programs.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
