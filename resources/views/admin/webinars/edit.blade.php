@extends('layouts.admin')

@section('title', 'Ubah Webinar')
@section('admin_title', 'Ubah Webinar')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.webinars.update', $webinar) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.webinars._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                <x-button :href="route('admin.webinars.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
