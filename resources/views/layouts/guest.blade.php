<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Masuk') — Admin Fakultas Kedokteran UJANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-cream/50 px-4 py-10 text-charcoal">
    <main class="w-full max-w-md">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
