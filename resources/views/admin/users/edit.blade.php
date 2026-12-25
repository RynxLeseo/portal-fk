@extends('layouts.admin')

@section('title', 'Ubah Pengguna')
@section('admin_title', 'Ubah Pengguna')

@section('content')
    @include('admin.partials.errors')

    <x-card class="p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form')

            <div class="mt-6 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                <x-button :href="route('admin.users.index')" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
