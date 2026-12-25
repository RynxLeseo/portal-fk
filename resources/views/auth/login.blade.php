@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="rounded-2xl border border-crimson/15 bg-white p-6 sm:p-8">
        <div class="flex items-center gap-3">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-crimson text-white" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7V3z"/>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="truncate text-lg font-bold leading-tight text-charcoal">Fakultas Kedokteran</p>
                <p class="truncate text-xs font-semibold uppercase tracking-wide text-crimson">Universitas Jagat Nusantara Gerhana</p>
            </div>
        </div>

        <h1 class="mt-8 text-2xl font-bold text-charcoal">Masuk ke Dashboard Admin</h1>
        <p class="mt-2 text-sm leading-relaxed text-muted">
            Masuk menggunakan akun staf akademik atau pengelola Fakultas Kedokteran UJANG.
        </p>

        @if (session('status'))
            <p class="mt-5 flex items-start gap-2 rounded-lg bg-cream p-3 text-sm font-semibold text-charcoal ring-1 ring-crimson/20" role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.5 2.5 4.5-5"/>
                </svg>
                <span>{{ session('status') }}</span>
            </p>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-lg bg-cream p-4 ring-1 ring-crimson/25" role="alert">
                <p class="flex items-start gap-2 text-sm font-bold text-crimson">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" d="M12 8v5m0 3.5v.5"/>
                    </svg>
                    <span>Tidak dapat masuk. Periksa kembali isian berikut:</span>
                </p>
                <ul class="mt-2 list-disc space-y-1 pl-9 text-sm text-charcoal">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-charcoal">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@ujang.ac.id"
                    class="w-full min-w-0 rounded-lg border px-4 py-2.5 text-base text-charcoal placeholder:text-muted focus:border-crimson focus:outline-none focus:ring-2 focus:ring-crimson/20 {{ $errors->has('email') ? 'border-crimson' : 'border-crimson/20' }}"
                >
                @error('email')
                    <p class="mt-1.5 flex items-center gap-1.5 text-sm font-semibold text-crimson">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 8v5m0 3.5v.5"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div x-data="{ showPassword: false }">
                <label for="password" class="mb-1.5 block text-sm font-semibold text-charcoal">Kata Sandi</label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full min-w-0 rounded-lg border py-2.5 pl-4 pr-12 text-base text-charcoal placeholder:text-muted focus:border-crimson focus:outline-none focus:ring-2 focus:ring-crimson/20 {{ $errors->has('password') ? 'border-crimson' : 'border-crimson/20' }}"
                    >
                    <button
                        type="button"
                        class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-lg text-crimson transition-colors hover:bg-cream focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson"
                        :aria-expanded="showPassword.toString()"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        @click="showPassword = !showPassword"
                    >
                        <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 6.1A9.8 9.8 0 0112 6c6 0 9.5 6 9.5 6a17.6 17.6 0 01-3.2 3.6M6.6 6.9A16.9 16.9 0 002.5 12S6 18 12 18c1.2 0 2.3-.3 3.3-.7"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 flex items-center gap-1.5 text-sm font-semibold text-crimson">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 8v5m0 3.5v.5"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <x-button type="submit" variant="primary" class="w-full">Masuk ke Dashboard Admin</x-button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-muted">
        &copy; {{ date('Y') }} Fakultas Kedokteran Universitas Jagat Nusantara Gerhana
    </p>
@endsection
