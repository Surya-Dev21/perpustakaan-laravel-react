@extends('layouts.user')

@section('title', 'Buku Dipinjam')

@section('content')
<div
    class="mx-auto max-w-[1440px] space-y-6 pb-8"
    x-data="borrowedPage({ loans: @js($loans) })"
>
    {{-- Header Halaman --}}
    <header class="space-y-1">
        <h1 class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl">Buku Dipinjam</h1>
        <p class="text-sm text-muted-foreground">
            Daftar buku yang sedang Anda pinjam beserta batas pengembaliannya.
        </p>
    </header>

    {{-- 3 Kartu Ringkasan KPI --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan status pinjaman">
        {{-- 1. Total Sedang Dipinjam --}}
        <button
            type="button"
            @click="setFilter('semua')"
            :aria-pressed="statusFilter === 'semua'"
            :class="statusFilter === 'semua'
                ? 'border-blue-500/70 ring-2 ring-blue-500/15 dark:border-blue-400/60'
                : 'border-border/80 hover:border-blue-300/80 dark:hover:border-blue-700/70'"
            class="flex cursor-pointer items-start justify-between gap-4 rounded-2xl border bg-card p-5 text-left text-card-foreground shadow-xs transition-all duration-200 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
        >
            <div>
                <p class="text-sm font-medium text-foreground">Total Sedang Dipinjam</p>
                <p class="mt-2.5 text-3xl font-bold tabular-nums tracking-tight">{{ $summary['total'] }}</p>
                <p class="mt-1.5 text-xs text-muted-foreground">Buku aktif dipinjam (maks. {{ $summary['max'] }})</p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-blue-200/70 bg-blue-50 text-blue-600 dark:border-blue-800/50 dark:bg-blue-500/10 dark:text-blue-400">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
        </button>

        {{-- 2. Mendekati Jatuh Tempo --}}
        <button
            type="button"
            @click="setFilter('segera')"
            :aria-pressed="statusFilter === 'segera'"
            :class="statusFilter === 'segera'
                ? 'border-amber-500/70 ring-2 ring-amber-500/15 dark:border-amber-400/60'
                : 'border-border/80 hover:border-amber-300/80 dark:hover:border-amber-700/70'"
            class="flex cursor-pointer items-start justify-between gap-4 rounded-2xl border bg-card p-5 text-left text-card-foreground shadow-xs transition-all duration-200 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
        >
            <div>
                <p class="text-sm font-medium text-foreground">Mendekati Jatuh Tempo</p>
                <p class="mt-2.5 text-3xl font-bold tabular-nums tracking-tight {{ $summary['segera'] > 0 ? 'text-amber-600 dark:text-amber-400' : '' }}">{{ $summary['segera'] }}</p>
                <p class="mt-1.5 text-xs text-muted-foreground">Batas waktu &le; 2 hari</p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-amber-200/70 bg-amber-50 text-amber-600 dark:border-amber-800/50 dark:bg-amber-500/10 dark:text-amber-400">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                </svg>
            </span>
        </button>

        {{-- 3. Terlambat --}}
        <button
            type="button"
            @click="setFilter('terlambat')"
            :aria-pressed="statusFilter === 'terlambat'"
            :class="statusFilter === 'terlambat'
                ? 'border-red-500/70 ring-2 ring-red-500/15 dark:border-red-400/60'
                : 'border-border/80 hover:border-red-300/80 dark:hover:border-red-700/70'"
            class="flex cursor-pointer items-start justify-between gap-4 rounded-2xl border bg-card p-5 text-left text-card-foreground shadow-xs transition-all duration-200 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600"
        >
            <div>
                <p class="text-sm font-medium text-foreground">Terlambat</p>
                <p class="mt-2.5 text-3xl font-bold tabular-nums tracking-tight {{ $summary['terlambat'] > 0 ? 'text-red-600 dark:text-red-400' : '' }}">{{ $summary['terlambat'] }}</p>
                <p class="mt-1.5 text-xs text-muted-foreground">Perlu segera dikembalikan</p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-red-200/70 bg-red-50 text-red-600 dark:border-red-800/50 dark:bg-red-500/10 dark:text-red-400">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                </svg>
            </span>
        </button>
    </section>

    {{-- Banner Informasi Pengembalian --}}
    <div class="flex flex-col gap-3 rounded-2xl border border-blue-200/80 bg-blue-50/75 px-4 py-3.5 text-sm dark:border-blue-800/60 dark:bg-blue-950/30 sm:flex-row sm:items-center sm:justify-between sm:px-5">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 16v-4M12 8h.01" />
            </svg>
            <div>
                <p class="font-semibold text-blue-900 dark:text-blue-200">Informasi Pengembalian</p>
                <p class="mt-0.5 text-blue-800/85 dark:text-blue-200/80">
                    Untuk mengembalikan buku, silakan serahkan buku secara langsung kepada petugas di meja sirkulasi perpustakaan.
                </p>
            </div>
        </div>

        <button
            type="button"
            @click="showGuide()"
            class="inline-flex w-fit shrink-0 cursor-pointer items-center justify-center rounded-xl bg-primary px-3.5 py-2 text-xs font-semibold text-primary-foreground shadow-2xs transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
        >
            Lihat Panduan
        </button>
    </div>

    @if ($loans->isEmpty())
        {{-- Empty State: Belum Ada Pinjaman --}}
        <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-border bg-card/60 px-6 py-14 text-center">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
            <h2 class="mt-4 text-base font-semibold text-foreground">Belum ada buku yang sedang dipinjam</h2>
            <p class="mt-1 max-w-md text-sm text-muted-foreground">
                Jelajahi koleksi perpustakaan kami dan pinjam buku favorit Anda hingga {{ $summary['max'] }} buku sekaligus.
            </p>
            <a href="{{ route('katalog') }}" class="mt-5 inline-flex cursor-pointer items-center rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                Jelajahi Katalog
            </a>
        </div>
    @else
        {{-- Panel Daftar Buku Dipinjam --}}
        <section class="overflow-hidden rounded-2xl border border-border/80 bg-card text-card-foreground shadow-xs" aria-label="Daftar buku yang sedang dipinjam">
            {{-- Toolbar Atas Kartu --}}
            <div class="flex flex-col gap-3 border-b border-border/70 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-xl border border-border bg-background px-3 py-1.5 text-xs font-semibold text-foreground">
                        <svg class="h-4 w-4 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <span>Sedang Dipinjam (<span x-text="filteredLoans.length"></span>)</span>
                    </span>

                    {{-- Chip Filter Status (muncul saat toggle filter aktif atau filter != semua) --}}
                    <div x-show="showFilters || statusFilter !== 'semua'" x-cloak class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            @click="statusFilter = 'semua'"
                            :class="statusFilter === 'semua' ? 'bg-primary text-primary-foreground border-transparent' : 'border-border bg-background text-muted-foreground hover:text-foreground'"
                            class="cursor-pointer rounded-full border px-3 py-1 text-xs font-medium transition-colors"
                        >
                            Semua
                        </button>
                        @if ($summary['terlambat'] > 0)
                            <button
                                type="button"
                                @click="statusFilter = 'terlambat'"
                                :class="statusFilter === 'terlambat' ? 'bg-red-600 text-white border-transparent' : 'border-border bg-background text-muted-foreground hover:text-foreground'"
                                class="cursor-pointer rounded-full border px-3 py-1 text-xs font-medium transition-colors"
                            >
                                Terlambat ({{ $summary['terlambat'] }})
                            </button>
                        @endif
                        <button
                            type="button"
                            @click="statusFilter = 'segera'"
                            :class="statusFilter === 'segera' ? 'bg-amber-600 text-white border-transparent' : 'border-border bg-background text-muted-foreground hover:text-foreground'"
                            class="cursor-pointer rounded-full border px-3 py-1 text-xs font-medium transition-colors"
                        >
                            Segera ({{ $summary['segera'] }})
                        </button>
                        <button
                            type="button"
                            @click="statusFilter = 'aman'"
                            :class="statusFilter === 'aman' ? 'bg-emerald-600 text-white border-transparent' : 'border-border bg-background text-muted-foreground hover:text-foreground'"
                            class="cursor-pointer rounded-full border px-3 py-1 text-xs font-medium transition-colors"
                        >
                            Tepat Waktu ({{ $summary['aman'] }})
                        </button>
                    </div>
                </div>

                {{-- Pencarian + Tombol Filter --}}
                <div class="relative w-full sm:w-80">
                    <label for="search-borrowed" class="sr-only">Cari judul buku, penulis, atau kategori</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input
                        id="search-borrowed"
                        type="text"
                        x-model="search"
                        placeholder="Cari judul buku, penulis, atau kategori..."
                        class="input w-full pl-9 pr-16 text-sm"
                    >
                    <div class="absolute right-2 top-1/2 flex -translate-y-1/2 items-center gap-1">
                        <button
                            type="button"
                            x-show="search !== ''"
                            x-cloak
                            @click="search = ''"
                            aria-label="Hapus pencarian"
                            class="cursor-pointer rounded-md p-1 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="showFilters = !showFilters"
                            :aria-expanded="showFilters"
                            aria-label="Filter status pinjaman"
                            :class="showFilters || statusFilter !== 'semua' ? 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400' : 'text-muted-foreground hover:bg-muted hover:text-foreground'"
                            class="cursor-pointer rounded-md p-1.5 transition-colors"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M7 12h10" />
                                <path d="M10 18h4" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Konten Jika Ada Hasil --}}
            <template x-if="filteredLoans.length > 0">
                <div>
                    {{-- Mobile: Card List --}}
                    <div class="divide-y divide-border/60 sm:hidden">
                        <template x-for="loan in filteredLoans" :key="loan.id">
                            <article class="flex gap-3.5 p-4">
                                <a :href="loan.detail_url" class="relative block h-24 w-16 shrink-0 overflow-hidden rounded-lg border border-border/70 bg-muted/40">
                                    <span class="absolute inset-0 flex items-center justify-center text-muted-foreground/50">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                        </svg>
                                    </span>
                                    <template x-if="loan.cover_url">
                                        <img :src="loan.cover_url" :alt="'Sampul ' + loan.judul" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover">
                                    </template>
                                </a>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <a :href="loan.detail_url" class="line-clamp-2 text-sm font-semibold text-foreground hover:text-blue-600" x-text="loan.judul"></a>
                                        <span
                                            class="inline-flex shrink-0 items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-semibold"
                                            :class="{
                                                'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-400': loan.status_key === 'terlambat',
                                                'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400': loan.status_key === 'segera',
                                                'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400': loan.status_key === 'aman',
                                            }"
                                            x-text="loan.terlambat ? 'Terlambat ' + Math.abs(loan.hari) + ' Hari' : (loan.hari === 0 ? 'Hari Ini' : loan.hari + ' Hari Lagi')"
                                        ></span>
                                    </div>
                                    <p class="mt-0.5 truncate text-xs text-muted-foreground" x-text="loan.penulis"></p>
                                    <span class="mt-1.5 inline-block rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-medium text-blue-700 dark:bg-blue-500/15 dark:text-blue-300" x-text="loan.kategori"></span>

                                    <div class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                                        <div>
                                            <span class="block text-[10px] uppercase tracking-wider text-muted-foreground">Tanggal Pinjam</span>
                                            <span class="font-medium text-foreground" x-text="loan.tgl_peminjaman"></span>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] uppercase tracking-wider text-muted-foreground">Batas Kembali</span>
                                            <span class="font-medium text-foreground" x-text="loan.batas_peminjaman"></span>
                                        </div>
                                    </div>

                                    <div class="mt-3 flex justify-end">
                                        <a :href="loan.detail_url" class="inline-flex cursor-pointer items-center rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </template>
                    </div>

                    {{-- Desktop: Tabel Bersih sesuai Referensi --}}
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="w-full text-sm">
                            <thead class="border-b border-border/70 bg-muted/40 text-left text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                                <tr>
                                    <th class="px-5 py-3.5">Buku</th>
                                    <th class="px-4 py-3.5">Kategori</th>
                                    <th class="px-4 py-3.5">Tanggal Pinjam</th>
                                    <th class="px-4 py-3.5">Batas Kembali</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-5 py-3.5 text-right">Akses / Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/60">
                                <template x-for="loan in filteredLoans" :key="loan.id">
                                    <tr class="transition-colors hover:bg-muted/30">
                                        {{-- BUKU --}}
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3.5">
                                                <a :href="loan.detail_url" class="relative block h-14 w-10 shrink-0 cursor-pointer overflow-hidden rounded-md border border-border/70 bg-muted/40">
                                                    <span class="absolute inset-0 flex items-center justify-center text-muted-foreground/50">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                                        </svg>
                                                    </span>
                                                    <template x-if="loan.cover_url">
                                                        <img :src="loan.cover_url" :alt="'Sampul ' + loan.judul" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover">
                                                    </template>
                                                </a>
                                                <div class="min-w-0">
                                                    <a :href="loan.detail_url" class="line-clamp-1 cursor-pointer font-semibold text-foreground transition-colors hover:text-blue-600 dark:hover:text-blue-400" x-text="loan.judul"></a>
                                                    <p class="mt-0.5 truncate text-xs text-muted-foreground" x-text="loan.penulis"></p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- KATEGORI --}}
                                        <td class="px-4 py-4">
                                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-500/15 dark:text-blue-300" x-text="loan.kategori"></span>
                                        </td>

                                        {{-- TANGGAL PINJAM --}}
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5 font-medium text-foreground">
                                                <svg class="h-4 w-4 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="3" y="5" width="18" height="16" rx="2" />
                                                    <path d="M16 3v4M8 3v4M3 11h18" />
                                                </svg>
                                                <span x-text="loan.tgl_peminjaman"></span>
                                            </div>
                                        </td>

                                        {{-- BATAS KEMBALI --}}
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5 font-medium text-foreground">
                                                <svg class="h-4 w-4 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="3" y="5" width="18" height="16" rx="2" />
                                                    <path d="M16 3v4M8 3v4M3 11h18" />
                                                </svg>
                                                <span x-text="loan.batas_peminjaman"></span>
                                            </div>
                                        </td>

                                        {{-- STATUS --}}
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex flex-col items-start gap-1">
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                                    :class="{
                                                        'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-400': loan.status_key === 'terlambat',
                                                        'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400': loan.status_key === 'segera',
                                                        'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400': loan.status_key === 'aman',
                                                    }"
                                                >
                                                    <span
                                                        class="h-1.5 w-1.5 rounded-full"
                                                        :class="{
                                                            'bg-red-600 dark:bg-red-400': loan.status_key === 'terlambat',
                                                            'bg-amber-600 dark:bg-amber-400': loan.status_key === 'segera',
                                                            'bg-emerald-600 dark:bg-emerald-400': loan.status_key === 'aman',
                                                        }"
                                                        aria-hidden="true"
                                                    ></span>
                                                    <span x-text="loan.terlambat ? 'Terlambat ' + Math.abs(loan.hari) + ' Hari' : (loan.hari === 0 ? 'Jatuh Tempo Hari Ini' : loan.hari + ' Hari Lagi')"></span>
                                                </span>
                                                <span
                                                    class="text-[11px] text-muted-foreground"
                                                    x-text="loan.status_key === 'terlambat' ? 'Melewati Batas' : (loan.status_key === 'segera' ? 'Mendekati Tenggat' : 'Tepat Waktu')"
                                                ></span>
                                            </div>
                                        </td>

                                        {{-- AKSES / TINDAKAN --}}
                                        <td class="px-5 py-4 text-right whitespace-nowrap">
                                            <a
                                                :href="loan.detail_url"
                                                class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-primary px-3.5 py-1.5 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
                                            >
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            {{-- Empty State: Hasil Filter / Pencarian Kosong --}}
            <template x-if="filteredLoans.length === 0">
                <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-muted text-muted-foreground">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </span>
                    <p class="mt-3 text-sm font-semibold text-foreground">Tidak ada pinjaman yang cocok</p>
                    <p class="mt-1 text-xs text-muted-foreground">Coba ubah kata kunci pencarian atau pilih filter status lain.</p>
                    <button
                        type="button"
                        @click="resetFilters()"
                        class="mt-4 inline-flex cursor-pointer items-center rounded-xl bg-primary px-4 py-2 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                    >
                        Reset Filter
                    </button>
                </div>
            </template>

            {{-- Footer Kartu --}}
            <div class="flex items-center justify-between border-t border-border/70 px-5 py-3 text-xs text-muted-foreground">
                <span>
                    Menampilkan <strong class="font-medium text-foreground" x-text="filteredLoans.length"></strong> dari {{ $summary['total'] }} buku
                </span>
                <span x-show="statusFilter !== 'semua' || search !== ''" x-cloak>
                    <button type="button" @click="resetFilters()" class="cursor-pointer font-medium text-blue-600 hover:underline dark:text-blue-400">
                        Tampilkan semua
                    </button>
                </span>
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function borrowedPage(config) {
        return {
            loans: config.loans || [],
            statusFilter: 'semua',
            search: '',
            showFilters: false,

            setFilter(status) {
                this.statusFilter = this.statusFilter === status && status !== 'semua'
                    ? 'semua'
                    : status;
            },

            resetFilters() {
                this.statusFilter = 'semua';
                this.search = '';
            },

            showGuide() {
                if (!window.Swal) {
                    alert('Bawa buku beserta kartu/akun anggota Anda ke meja sirkulasi perpustakaan sebelum batas waktu pengembalian.');
                    return;
                }

                window.Swal.fire({
                    title: 'Panduan Pengembalian Buku',
                    html: '<div class="text-left text-sm space-y-2"><p>1. Pastikan kondisi buku tetap rapi dan lengkap.</p><p>2. Serahkan buku kepada petugas di meja sirkulasi perpustakaan sebelum tanggal <strong>Batas Kembali</strong>.</p><p>3. Jika ingin memperpanjang masa pinjam, ajukan langsung ke petugas sebelum jatuh tempo.</p></div>',
                    icon: 'info',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#2563eb',
                });
            },

            get filteredLoans() {
                const q = this.search.trim().toLowerCase();

                return this.loans.filter((loan) => {
                    const matchStatus = this.statusFilter === 'semua' || loan.status_key === this.statusFilter;
                    if (!matchStatus) return false;

                    if (q === '') return true;

                    return (loan.judul || '').toLowerCase().includes(q)
                        || (loan.penulis || '').toLowerCase().includes(q)
                        || (loan.kategori || '').toLowerCase().includes(q);
                });
            },
        };
    }
</script>
@endpush
