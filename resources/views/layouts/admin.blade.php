<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <title>@yield('title', 'Admin - AgriLens')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#0a0f1c] text-slate-300 font-sans selection:bg-emerald-500/30 flex" style="background-image: none;">
    @include('partials.admin-sidebar')

    <div class="flex-1 min-w-0">
        @yield('content')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.AgriLens?.authStore.getToken()) {
                window.location.href = '/auth';
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

