<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portal Resmi Fakultas Kedokteran Universitas Jagat Nusantara Gerhana (UJANG)')">
    <title>@yield('title', 'Portal Resmi Fakultas Kedokteran UJANG') — Fakultas Kedokteran UJANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col bg-white text-charcoal">
    @include('partials.public-header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.public-footer')

    @stack('scripts')
</body>
</html>
