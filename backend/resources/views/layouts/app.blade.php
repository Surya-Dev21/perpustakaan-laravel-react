<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" wire:transition.navigate>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Perpustakaan') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="min-h-screen">
        @if (session('success'))
            <div wire:transition class="fixed right-4 top-4 z-[100] max-w-sm rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div wire:transition class="fixed right-4 top-4 z-[100] max-w-sm rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-lg">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}

        @livewireScripts
        @fluxScripts
    </body>
</html>
