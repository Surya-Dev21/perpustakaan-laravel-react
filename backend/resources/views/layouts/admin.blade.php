<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Dashboard') - Admin Perpustakaan</title>

        <script>
            try {
                const t = localStorage.getItem('theme');
                if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        </script>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')
    </head>
    <body class="min-h-screen bg-background text-foreground antialiased">
        @include('admin.partials.sidebar')

        <div id="overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

        <div class="lg:pl-64">
            @include('admin.partials.navbar')

            <main class="p-4 lg:p-6">
                @include('partials.flash')

                @yield('content')
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
