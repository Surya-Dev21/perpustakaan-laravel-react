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

                <flux:sidebar.item
                    icon="cog-6-tooth"
                    wire:navigate
                    href="{{ route('admin.settings') }}"
                    :current="request()->routeIs('admin.settings')"
                >
                    Settings
                </flux:sidebar.item>
            </flux:sidebar.nav>
        </flux:sidebar>

        <flux:header sticky class="border-b border-border bg-background/95 backdrop-blur">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <span class="ms-2 text-sm font-semibold text-foreground">Dashboard</span>

            <flux:spacer />

            <div class="flex items-center gap-1">
                <flux:button
                    x-data
                    x-on:click="$flux.dark = ! $flux.dark"
                    icon="moon"
                    variant="subtle"
                    aria-label="Toggle dark mode"
                />

                <flux:button icon="bell" variant="subtle" aria-label="Notifikasi" />

                <flux:dropdown hover position="bottom" align="end">
                    <flux:button variant="ghost" class="gap-2">
                        <flux:avatar name="{{ auth()->user()->username ?? 'Admin' }}" size="sm" />
                        <span class="hidden text-sm font-medium md:inline">
                            {{ auth()->user()->username ?? 'Admin' }}
                        </span>
                        <flux:icon.chevron-down class="size-4 text-muted-foreground" />
                    </flux:button>

                    <flux:menu>
                        <div class="px-3 py-2">
                            <p class="text-sm font-semibold">{{ auth()->user()->username ?? 'Admin' }}</p>
                            <p class="truncate text-xs text-muted-foreground">{{ auth()->user()->email }}</p>
                        </div>

                        <flux:menu.separator />

                        <flux:menu.item icon="cog-6-tooth" href="{{ route('admin.settings') }}" wire:navigate>
                            Profil Admin
                        </flux:menu.item>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:menu.item as="button" type="submit" variant="danger" icon="arrow-right-start-on-rectangle" class="w-full">
                                Logout
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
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
