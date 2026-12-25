@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('admin_title', 'Kelola Pengguna')

@section('content')
    @include('admin.partials.errors')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal">Daftar Pengguna</h2>
            <p class="mt-1 text-sm text-muted">Akun panel admin. Akun dibuat oleh administrator.</p>
        </div>
        <x-button :href="route('admin.users.create')" variant="primary" size="sm">Tambah Pengguna</x-button>
    </div>

    <x-card class="mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-[640px] w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-crimson/10 bg-cream/60 text-charcoal">
                        <th scope="col" class="px-4 py-3 font-bold">Nama</th>
                        <th scope="col" class="px-4 py-3 font-bold">Email</th>
                        <th scope="col" class="px-4 py-3 font-bold">Role</th>
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crimson/10">
                    @forelse ($users as $account)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-charcoal [overflow-wrap:anywhere]">
                                {{ $account->name }}
                                @if ($account->id === auth()->id())
                                    <span class="ml-1 rounded-full bg-cream px-2 py-0.5 text-xs font-semibold text-crimson ring-1 ring-crimson/20">Anda</span>
                                @endif
                            </td>
                            <td class="max-w-xs px-4 py-3 text-muted [overflow-wrap:anywhere]">{{ $account->email }}</td>
                            <td class="px-4 py-3">
                                <x-status-label :status="$account->isAdmin() ? 'terdaftar' : 'draf'" :label="$account->isAdmin() ? 'Admin' : 'Editor'" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <x-button :href="route('admin.users.edit', $account)" variant="secondary" size="sm">Ubah</x-button>
                                    @if ($account->id !== auth()->id())
                                        <x-delete-button :action="route('admin.users.destroy', $account)" :item-name="$account->name" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-crimson/10 p-4">
                {{ $users->links('pagination.public') }}
            </div>
        @endif
    </x-card>
@endsection
