<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Navbar Collection')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <main class="max-w-7xl mx-auto px-4 py-10">
        @yield('content')
    </main>
    <footer class="text-center text-sm text-neutral-500 py-8">
        Navbar Collection · 2026
    </footer>
</body>
</html>