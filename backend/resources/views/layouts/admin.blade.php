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
    <body class="min-h-screen bg-background">
        <flux:sidebar sticky collapsible="mobile" class="border-r border-border bg-zinc-50/80 dark:bg-zinc-900">
            <flux:sidebar.header>
                <flux:sidebar.brand
                    wire:navigate
                    href="{{ route('admin.dashboard') }}"
                    name="Admin Perpus"
                >
                    <x-slot name="logo">
                        <span class="flex h-6 w-6 items-center justify-center rounded-sm bg-primary text-primary-foreground">
                            <flux:icon.book-open class="h-3.5 w-3.5" />
                        </span>
                    </x-slot>
                </flux:sidebar.brand>

                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.item
                    icon="home"
                    wire:navigate
                    href="{{ route('admin.dashboard') }}"
                    :current="request()->routeIs('admin.dashboard')"
                >
                    Dashboard
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="book-open"
                    wire:navigate
                    href="{{ route('admin.books') }}"
                    :current="request()->routeIs('admin.books*')"
                >
                    Kelola Buku
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="tag"
                    wire:navigate
                    href="{{ route('admin.categories') }}"
                    :current="request()->routeIs('admin.categories')"
                >
                    Kategori
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="users"
                    wire:navigate
                    href="{{ route('admin.users') }}"
                    :current="request()->routeIs('admin.users')"
                >
                    Pengguna
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="arrow-up-tray"
                    wire:navigate
                    href="{{ route('admin.loans') }}"
                    :current="request()->routeIs('admin.loans')"
                >
                    Peminjaman
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="arrow-uturn-left"
                    wire:navigate
                    href="{{ route('admin.returns') }}"
                    :current="request()->routeIs('admin.returns')"
                >
                    Pengembalian
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="clock"
                    wire:navigate
                    href="{{ route('admin.history') }}"
                    :current="request()->routeIs('admin.history')"
                >
                    Riwayat
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <flux:sidebar.spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item
                    icon="arrow-top-right-on-square"
                    wire:navigate
                    href="{{ route('katalog') }}"
                >
                    Lihat Katalog
                </flux:sidebar.item>
            </flux:sidebar.nav>
        </flux:sidebar>

        <flux:header sticky class="border-b border-border bg-background/95 backdrop-blur">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                @csrf
                <button type="submit" class="btn-outline btn-sm">
                    <flux:icon.arrow-right-start-on-rectangle class="h-4 w-4" />
                    <span>Logout</span>
                </button>
            </form>
        </flux:header>

        <flux:main>
            {{ $slot }}
        </flux:main>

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

        @livewireScripts
        @fluxScripts
    </body>
</html>
