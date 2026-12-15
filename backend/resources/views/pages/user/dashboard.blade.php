@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <section class="rounded-xl border border-border bg-card p-6">
        <p class="text-sm font-medium text-primary">Dashboard Anggota</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">
            Selamat datang, {{ $user->username }}!
        </h1>
        <p class="mt-2 max-w-2xl text-sm text-muted-foreground">
            Jelajahi katalog buku perpustakaan, pantau pinjaman aktif, dan cek riwayat peminjaman Anda.
        </p>
    </section>

    <section aria-labelledby="pintasan-heading">
        <h2 id="pintasan-heading" class="text-lg font-semibold">Pintasan</h2>

        <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <a href="{{ route('katalog') }}" class="group flex items-start gap-3 rounded-xl border border-border bg-card p-5 transition-colors hover:border-blue-300 hover:bg-blue-50/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 dark:hover:border-blue-800 dark:hover:bg-blue-950/20">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold">Katalog Buku</span>
                    <span class="mt-0.5 block text-xs text-muted-foreground">Cari dan temukan koleksi perpustakaan.</span>
                </span>
            </a>

            <a href="{{ route('dipinjam') }}" class="group flex items-start gap-3 rounded-xl border border-border bg-card p-5 transition-colors hover:border-blue-300 hover:bg-blue-50/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 dark:hover:border-blue-800 dark:hover:bg-blue-950/20">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v12" />
                        <path d="m7 10 5 5 5-5" />
                        <path d="M5 21h14" />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold">Pinjaman Saya</span>
                    <span class="mt-0.5 block text-xs text-muted-foreground">Lihat buku aktif dan batas pengembaliannya.</span>
                </span>
            </a>

            <a href="{{ route('riwayat') }}" class="group flex items-start gap-3 rounded-xl border border-border bg-card p-5 transition-colors hover:border-blue-300 hover:bg-blue-50/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 dark:hover:border-blue-800 dark:hover:bg-blue-950/20">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold">Riwayat Peminjaman</span>
                    <span class="mt-0.5 block text-xs text-muted-foreground">Telusuri seluruh transaksi peminjaman Anda.</span>
                </span>
            </a>
        </div>
    </section>

    {{-- Ruang pengembangan: ringkasan pinjaman, buku populer, atau aktivitas terbaru. --}}
</div>
@endsection
