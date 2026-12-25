<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard Admin') — Admin Fakultas Kedokteran UJANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-cream/40 font-sans text-charcoal antialiased">
    <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">
        <aside class="sticky top-0 hidden h-screen w-[260px] shrink-0 bg-crimson text-white lg:flex" aria-label="Sidebar admin">
            @include('partials.admin-sidebar')
        </aside>

        <div
            x-show="sidebarOpen"
            x-cloak
            class="fixed inset-0 z-50 lg:hidden"
            role="dialog"
            aria-modal="true"
            aria-label="Menu panel admin"
        >
            <div class="absolute inset-0 bg-charcoal/60" @click="sidebarOpen = false" aria-hidden="true"></div>

            <aside class="absolute inset-y-0 left-0 w-72 max-w-[85vw] bg-crimson text-white shadow-xl" @click.outside="sidebarOpen = false">
                @include('partials.admin-sidebar', ['showClose' => true])
            </aside>
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-crimson/15 bg-white">
                <div class="flex items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-crimson/20 text-crimson transition-colors hover:bg-cream focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson lg:hidden"
                        aria-label="Buka menu sidebar"
                        :aria-expanded="sidebarOpen.toString()"
                        @click="sidebarOpen = true"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wide text-crimson">Panel Admin</p>
                        <h1 class="truncate text-lg font-bold leading-tight text-charcoal sm:text-xl">@yield('admin_title', 'Dashboard Admin')</h1>
                    </div>

                    <div class="ml-auto flex shrink-0 items-center gap-3">
                        @auth
                            <div class="hidden text-right sm:block">
                                <p class="max-w-44 truncate text-sm font-semibold text-charcoal">{{ auth()->user()->name }}</p>
                                <p class="text-xs font-semibold uppercase tracking-wide text-crimson">
                                    {{ auth()->user()->isAdmin() ? 'Administrator' : 'Editor' }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-button type="submit" variant="secondary" size="sm">Keluar</x-button>
                            </form>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('status'))
                    <p class="mb-6 flex items-start gap-2 rounded-lg bg-cream p-3 text-sm font-semibold text-charcoal ring-1 ring-crimson/20" role="status">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.5 2.5 4.5-5"/>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </p>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
