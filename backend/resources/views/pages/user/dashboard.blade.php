@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
@php
    $nearestDays = $nearestLoan['hari'] ?? null;
    $nearestLabel = match (true) {
        $nearestLoan === null => 'Tidak Ada',
        $nearestDays < 0 => 'Terlambat '.abs($nearestDays).' Hari',
        $nearestDays === 0 => 'Hari Ini',
        default => $nearestDays.' Hari Lagi',
    };
    $nearestBadgeTone = match (true) {
        $nearestLoan === null => 'bg-muted text-muted-foreground',
        $nearestDays < 0 => 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/15 dark:bg-red-500/10 dark:text-red-400 dark:ring-red-500/20',
        $nearestDays <= 2 => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/15 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/20',
        default => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/15 dark:bg-blue-500/10 dark:text-blue-400 dark:ring-blue-500/20',
    };
    $overdueCount = $overdueLoans->count();
    $quotaPercent = $maxLoans > 0 ? min(100, round(($activeCount / $maxLoans) * 100)) : 0;
    $estimasiKembali = now()->addDays(7)->locale('id')->translatedFormat('d M Y');
@endphp

<div class="mx-auto max-w-[1440px] space-y-7 pb-10">
    {{-- Header: Sapaan & Aksi Utama --}}
    <header class="relative overflow-hidden rounded-2xl border border-border/70 bg-gradient-to-br from-card via-card to-blue-50/60 p-5 shadow-xs dark:to-blue-950/20 sm:p-6">
        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1.5">
                <p class="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-wider text-blue-600 dark:text-blue-400">
                    {{ now()->locale('id')->translatedFormat('l, j F Y') }} &middot; PustakaNusa
                </p>
                <h1 class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl">
                    Halo, {{ $user->username }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    Pantau pinjaman aktif, cek tenggat kembali, dan temukan bacaan favorit Anda.
                </p>
            </div>

            <a href="{{ route('katalog') }}"
               class="group inline-flex w-full shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm shadow-primary/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-primary/90 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 active:translate-y-0 sm:w-auto"
               aria-label="Pinjam buku baru">
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Pinjam Buku Baru</span>
            </a>
        </div>
    </header>

    {{-- Ringkasan KPI --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan perpustakaan">
        {{-- 1. Buku Dipinjam --}}
        <article class="dash-reveal group flex h-full flex-col rounded-2xl border border-border/80 bg-gradient-to-br from-card via-card to-blue-50/45 p-5 text-card-foreground shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-200/80 hover:shadow-md dark:to-blue-950/15 dark:hover:border-blue-800/60" style="animation-delay: 0ms">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-muted-foreground">Buku Dipinjam</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 ring-1 ring-inset ring-blue-600/10 transition-transform duration-200 group-hover:scale-105 dark:bg-blue-500/10 dark:text-blue-400 dark:ring-blue-400/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                        <path d="M12 6.5v13" />
                    </svg>
                </span>
            </div>

            <div class="mt-4 flex items-baseline gap-1.5">
                <span class="text-3xl font-bold tabular-nums tracking-tight">{{ $activeCount }}</span>
                <span class="text-sm font-normal text-muted-foreground">/ {{ $maxLoans }} buku</span>
            </div>

            <div class="mt-auto pt-4">
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-muted" role="progressbar" aria-valuenow="{{ $activeCount }}" aria-valuemin="0" aria-valuemax="{{ $maxLoans }}" aria-label="Kuota pinjaman terpakai">
                    <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-indigo-500 transition-all duration-500 ease-out" style="width: {{ $quotaPercent }}%"></div>
                </div>
                <p class="mt-2 text-xs text-muted-foreground">
                    Sisa kuota: <span class="font-semibold text-foreground">{{ $remainingQuota }} buku</span>
                </p>
            </div>
        </article>

        {{-- 2. Tenggat Terdekat --}}
        <article class="dash-reveal group flex h-full flex-col rounded-2xl border border-border/80 bg-gradient-to-br from-card via-card to-amber-50/40 p-5 text-card-foreground shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-amber-200/80 hover:shadow-md dark:to-amber-950/15 dark:hover:border-amber-800/60" style="animation-delay: 50ms">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-muted-foreground">Tenggat Terdekat</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-600/10 transition-transform duration-200 group-hover:scale-105 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-400/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 11h18" />
                    </svg>
                </span>
            </div>

            <p class="mt-4 text-2xl font-bold tracking-tight {{ $nearestLoan && $nearestDays < 0 ? 'text-red-600 dark:text-red-400' : 'text-foreground' }}">
                {{ $nearestLabel }}
            </p>

            <div class="mt-auto pt-3">
                @if ($nearestLoan)
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $nearestBadgeTone }}">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        {{ $nearestLoan['batas_peminjaman'] }}
                    </span>
                    <p class="mt-2 truncate text-xs font-medium text-muted-foreground" title="{{ $nearestLoan['judul'] }}">
                        {{ $nearestLoan['judul'] }}
                    </p>
                @else
                    <p class="text-xs text-muted-foreground">Belum ada pinjaman aktif saat ini.</p>
                @endif
            </div>
        </article>

        {{-- 3. Buku Dikembalikan --}}
        <article class="dash-reveal group flex h-full flex-col rounded-2xl border border-border/80 bg-gradient-to-br from-card via-card to-emerald-50/40 p-5 text-card-foreground shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-200/80 hover:shadow-md dark:to-emerald-950/15 dark:hover:border-emerald-800/60" style="animation-delay: 100ms">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-muted-foreground">Buku Dikembalikan</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-600/10 transition-transform duration-200 group-hover:scale-105 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-400/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                    </svg>
                </span>
            </div>

            <div class="mt-4 flex items-baseline gap-1.5">
                <span class="text-3xl font-bold tabular-nums tracking-tight">{{ $returnedCount }}</span>
                <span class="text-sm font-normal text-muted-foreground">buku</span>
            </div>

            <div class="mt-auto pt-4">
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-muted" role="progressbar" aria-valuenow="{{ $returnedPercent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase buku yang sudah dikembalikan">
                    <div class="h-full rounded-full bg-emerald-500 transition-all duration-500 ease-out" style="width: {{ $returnedPercent }}%"></div>
                </div>
                <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                    <span class="text-muted-foreground">Dari {{ $totalLoans }} total pinjaman</span>
                    <span class="font-semibold tabular-nums text-emerald-700 dark:text-emerald-400">{{ $returnedPercent }}%</span>
                </div>
            </div>
        </article>

        {{-- 4. Keterlambatan --}}
        <article class="dash-reveal group flex h-full flex-col rounded-2xl border border-border/80 bg-gradient-to-br from-card via-card {{ $overdueCount > 0 ? 'to-red-50/45 dark:to-red-950/15 hover:border-red-200/80 dark:hover:border-red-800/60' : 'to-slate-50/60 dark:to-slate-900/30 hover:border-border' }} p-5 text-card-foreground shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md" style="animation-delay: 150ms">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-muted-foreground">Keterlambatan</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 ring-inset transition-transform duration-200 group-hover:scale-105 {{ $overdueCount > 0 ? 'bg-red-50 text-red-600 ring-red-600/10 dark:bg-red-500/10 dark:text-red-400 dark:ring-red-400/20' : 'bg-muted text-muted-foreground ring-border/50' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                        <path d="M12 9v4M12 17h.01" />
                    </svg>
                </span>
            </div>

            <div class="mt-4 flex items-baseline gap-1.5">
                <span class="text-3xl font-bold tabular-nums tracking-tight {{ $overdueCount > 0 ? 'text-red-600 dark:text-red-400' : 'text-foreground' }}">{{ $overdueCount }}</span>
                <span class="text-sm font-normal text-muted-foreground">buku</span>
            </div>

            <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                @if ($overdueCount > 0)
                    <span class="truncate text-xs font-medium text-red-600 dark:text-red-400" title="{{ $overdueLoans->first()['judul'] }}">
                        {{ $overdueLoans->first()['judul'] }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 dark:text-emerald-400">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                        Semua tepat waktu
                    </span>
                @endif

                <a href="{{ route('dipinjam') }}" class="shrink-0 cursor-pointer text-xs font-medium text-blue-600 transition-colors hover:text-blue-700 hover:underline dark:text-blue-400">
                    Detail &rarr;
                </a>
            </div>
        </article>
    </section>

    {{-- Pinjaman Aktif + Pengingat --}}
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
        {{-- Panel Pinjaman Aktif --}}
        <article class="flex h-full flex-col rounded-2xl border border-border/80 bg-card p-5 text-card-foreground shadow-xs sm:p-6" aria-labelledby="pinjaman-aktif-heading">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h2 id="pinjaman-aktif-heading" class="text-base font-semibold tracking-tight sm:text-lg">
                        Pinjaman Aktif
                    </h2>
                    @if ($activeCount > 0)
                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                            {{ $activeCount }}
                        </span>
                    @endif
                </div>

                @if ($activeCount > 0)
                    <a href="{{ route('dipinjam') }}" class="inline-flex cursor-pointer items-center gap-1 text-xs font-medium text-blue-600 transition-colors hover:text-blue-700 hover:underline dark:text-blue-400">
                        Semua ({{ $activeCount }})
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                    </a>
                @endif
            </div>

            @if ($nearestLoan)
                <div class="mt-5 flex flex-col gap-5 rounded-xl border border-border/60 bg-gradient-to-br from-muted/30 via-card to-blue-50/30 p-4 dark:to-blue-950/10 sm:flex-row sm:p-5">
                    {{-- Sampul Buku --}}
                    <a href="{{ route('buku.detail', $nearestLoan['buku_id']) }}"
                       class="group relative mx-auto block h-44 w-32 shrink-0 cursor-pointer overflow-hidden rounded-xl border border-border/70 bg-card shadow-xs transition-all duration-200 hover:shadow-md sm:mx-0"
                       aria-label="Lihat detail {{ $nearestLoan['judul'] }}">
                        <span class="absolute inset-0 flex items-center justify-center text-muted-foreground/50">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                <path d="M6 6h10" />
                            </svg>
                        </span>
                        @if ($nearestLoan['cover_url'])
                            <img src="{{ $nearestLoan['cover_url'] }}" alt="Sampul {{ $nearestLoan['judul'] }}" loading="lazy" onerror="this.remove()"
                                 class="absolute inset-0 h-full w-full object-contain p-2 transition-transform duration-300 group-hover:scale-105">
                        @endif
                    </a>

                    {{-- Informasi Buku Utama --}}
                    <div class="flex min-w-0 flex-1 flex-col">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('buku.detail', $nearestLoan['buku_id']) }}" class="line-clamp-2 cursor-pointer text-lg font-semibold leading-snug tracking-tight text-foreground transition-colors hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $nearestLoan['judul'] }}
                                </a>
                                <p class="mt-1 truncate text-xs text-muted-foreground">
                                    {{ $nearestLoan['penulis'] }} &middot; {{ $nearestLoan['kategori'] }}
                                </p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $nearestLoan['terlambat'] ? 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/15 dark:bg-red-500/10 dark:text-red-400' : 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/15 dark:bg-blue-500/10 dark:text-blue-400' }}">
                                {{ $nearestLoan['terlambat'] ? 'Terlambat '.abs($nearestLoan['hari']).' hari' : ($nearestLoan['hari'] === 0 ? 'Jatuh tempo hari ini' : $nearestLoan['hari'].' hari lagi') }}
                            </span>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-muted-foreground">Progres masa pinjam</span>
                                <span class="font-semibold tabular-nums {{ $nearestLoan['terlambat'] ? 'text-red-600 dark:text-red-400' : 'text-foreground' }}">{{ $nearestLoan['progress'] }}%</span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-muted" role="progressbar" aria-valuenow="{{ $nearestLoan['progress'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Masa pinjam terpakai">
                                <div class="h-full rounded-full transition-all duration-500 ease-out {{ $nearestLoan['terlambat'] ? 'bg-red-500' : 'bg-gradient-to-r from-blue-600 to-indigo-500' }}" style="width: {{ $nearestLoan['progress'] }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-muted-foreground">
                                Dipinjam <span class="font-medium text-foreground">{{ $nearestLoan['tgl_peminjaman'] }}</span>
                                &middot; Batas <span class="font-medium text-foreground">{{ $nearestLoan['batas_peminjaman'] }}</span>
                            </p>
                        </div>

                        <div class="mt-auto flex flex-wrap gap-2.5 pt-5">
                            <a href="{{ route('buku.detail', $nearestLoan['buku_id']) }}"
                               class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-primary px-3.5 py-2 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                Lihat Detail
                            </a>
                            <a href="{{ route('dipinjam') }}"
                               class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-primary px-3.5 py-2 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                                Kelola Pinjaman
                            </a>
                        </div>
                    </div>
                </div>

                @if ($activeLoans->count() > 1)
                    <div class="mt-5 border-t border-border/70 pt-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Pinjaman Lainnya</p>
                        <ul class="mt-3 space-y-2">
                            @foreach ($activeLoans->slice(1)->take(2) as $loan)
                                <li>
                                    <a href="{{ route('buku.detail', $loan['buku_id']) }}"
                                       class="group flex cursor-pointer items-center gap-3 rounded-xl border border-transparent p-2 transition-colors hover:border-border/70 hover:bg-muted/50">
                                        <span class="relative block h-11 w-8 shrink-0 overflow-hidden rounded-md border border-border/70 bg-muted/40">
                                            <span class="absolute inset-0 flex items-center justify-center text-muted-foreground/50">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                                </svg>
                                            </span>
                                            @if ($loan['cover_url'])
                                                <img src="{{ $loan['cover_url'] }}" alt="Sampul {{ $loan['judul'] }}" loading="lazy" onerror="this.remove()"
                                                     class="absolute inset-0 h-full w-full object-cover">
                                            @endif
                                        </span>

                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-foreground transition-colors group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                                {{ $loan['judul'] }}
                                            </p>
                                            <p class="truncate text-xs text-muted-foreground">{{ $loan['penulis'] }}</p>
                                        </div>

                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-medium tabular-nums {{ $loan['terlambat'] ? 'bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400' : 'bg-muted text-muted-foreground' }}">
                                            {{ $loan['terlambat'] ? 'Terlambat '.abs($loan['hari']).' hari' : ($loan['hari'] === 0 ? 'Hari ini' : $loan['batas_peminjaman']) }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @else
                <div class="flex flex-1 flex-col items-center justify-center gap-3 py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                            <path d="M12 6.5v13" />
                        </svg>
                    </span>
                    <div class="space-y-1">
                        <p class="text-sm font-semibold">Belum ada pinjaman aktif</p>
                        <p class="text-xs text-muted-foreground">Temukan bacaan favorit Anda di katalog kami.</p>
                    </div>
                    <a href="{{ route('katalog') }}" class="mt-1 inline-flex cursor-pointer items-center rounded-lg bg-primary px-4 py-2 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                        Jelajahi Katalog
                    </a>
                </div>
            @endif
        </article>

        {{-- Panel Pengingat & Notifikasi --}}
        <article id="pengingat" class="flex h-full scroll-mt-24 flex-col rounded-2xl border border-border/80 bg-card p-5 text-card-foreground shadow-xs sm:p-6" aria-labelledby="pengingat-heading">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h2 id="pengingat-heading" class="text-base font-semibold tracking-tight sm:text-lg">Pengingat</h2>
                    @if ($unreadCount > 0)
                        <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-600 px-1.5 text-[10px] font-semibold text-white">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </div>

                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer text-xs font-medium text-muted-foreground transition-colors hover:text-blue-600 dark:hover:text-blue-400">
                            Tandai dibaca
                        </button>
                    </form>
                @endif
            </div>

            @if ($reminders->isNotEmpty())
                <div class="mt-4 flex-1 divide-y divide-border/60">
                    @foreach ($reminders as $reminder)
                        @php
                            $tone = match ($reminder['level']) {
                                'danger' => 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400',
                                'warning' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
                                default => 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
                            };
                        @endphp

                        <div class="flex items-start gap-3 py-3.5 first:pt-1 last:pb-1">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $tone }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    @switch($reminder['level'])
                                        @case('danger')
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 8v4M12 16h.01" />
                                            @break
                                        @case('warning')
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                            @break
                                        @default
                                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                                    @endswitch
                                </svg>
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-2 text-sm font-medium leading-snug text-foreground">
                                    {{ $reminder['message'] }}
                                </p>
                                <p class="mt-0.5 text-xs text-muted-foreground">{{ $reminder['meta'] }}</p>
                            </div>

                            @if ($reminder['url'])
                                <a href="{{ $reminder['url'] }}" class="shrink-0 cursor-pointer rounded-lg bg-primary px-2.5 py-1.5 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                                    {{ $reminder['action'] }}
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('dipinjam') }}" class="mt-4 inline-flex cursor-pointer items-center gap-1 border-t border-border/60 pt-3.5 text-xs font-medium text-blue-600 transition-colors hover:text-blue-700 hover:underline dark:text-blue-400">
                    Lihat semua pinjaman
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </a>
            @else
                <div class="flex flex-1 flex-col items-center justify-center gap-2.5 py-10 text-center">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="m8.5 12 2.5 2.5 4.5-5" />
                        </svg>
                    </span>
                    <div class="space-y-0.5">
                        <p class="text-sm font-semibold">Semua terkendali</p>
                        <p class="text-xs text-muted-foreground">Tidak ada pengingat baru untuk saat ini.</p>
                    </div>
                </div>
            @endif
        </article>
    </section>

    {{-- Rekomendasi Buku (Filter Kategori Tanpa Reload + Konfirmasi Pinjam) --}}
    <section
        id="rekomendasi"
        class="scroll-mt-24 pt-1"
        aria-labelledby="rekomendasi-heading"
        x-data="recommendationShelf({
            endpoint: @js(route('beranda')),
            dipinjamUrl: @js(route('dipinjam')),
            estimasiKembali: @js($estimasiKembali),
            selectedCategory: {{ $selectedCategory }},
            books: @js($recommendedBooks->values()),
        })"
    >
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 id="rekomendasi-heading" class="text-base font-semibold tracking-tight sm:text-lg">Rekomendasi Buku</h2>
                <p class="mt-0.5 text-xs text-muted-foreground">Pilihan terbaru yang siap Anda pinjam hari ini.</p>
            </div>
            <a href="{{ route('katalog') }}" class="inline-flex w-fit cursor-pointer items-center gap-1 text-xs font-medium text-blue-600 transition-colors hover:text-blue-700 hover:underline dark:text-blue-400">
                Lihat katalog lengkap
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
            </a>
        </div>

        @if ($categories->isNotEmpty())
            <div class="mt-4 flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter kategori rekomendasi">
                <button type="button"
                        @click="selectCategory(0)"
                        :aria-pressed="selectedCategory === 0"
                        :class="selectedCategory === 0
                            ? 'bg-primary text-primary-foreground shadow-xs shadow-primary/20 border-transparent'
                            : 'border-border bg-card text-muted-foreground hover:border-blue-300 hover:text-foreground dark:hover:border-blue-700'"
                        class="cursor-pointer rounded-full border px-3.5 py-1.5 text-xs font-medium transition-all">
                    Semua
                </button>
                @foreach ($categories->take(6) as $category)
                    <button type="button"
                            @click="selectCategory({{ $category->id }})"
                            :aria-pressed="selectedCategory === {{ $category->id }}"
                            :class="selectedCategory === {{ $category->id }}
                                ? 'bg-primary text-primary-foreground shadow-xs shadow-primary/20 border-transparent'
                                : 'border-border bg-card text-muted-foreground hover:border-blue-300 hover:text-foreground dark:hover:border-blue-700'"
                            class="cursor-pointer rounded-full border px-3.5 py-1.5 text-xs font-medium transition-all">
                        {{ $category->nama_kategori }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="mt-4 transition-opacity duration-200" :class="{ 'opacity-60 pointer-events-none': loading }">
            <template x-if="books.length > 0">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <template x-for="book in books" :key="book.id">
                        <article class="group flex h-full gap-3.5 rounded-2xl border border-border/80 bg-card p-3.5 text-card-foreground shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-200/80 hover:shadow-md dark:hover:border-blue-800/60">
                            <a :href="book.detail_url"
                               class="relative block h-32 w-22 shrink-0 cursor-pointer overflow-hidden rounded-xl border border-border/60 bg-muted/40"
                               :aria-label="'Lihat detail ' + book.judul">
                                <span class="absolute inset-0 flex items-center justify-center text-muted-foreground/50">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                        <path d="M6 6h10" />
                                    </svg>
                                </span>
                                <template x-if="book.cover_url">
                                    <img :src="book.cover_url" :alt="'Sampul ' + book.judul" loading="lazy"
                                         onerror="this.remove()"
                                         class="absolute inset-0 h-full w-full object-contain p-1.5 transition-transform duration-300 group-hover:scale-105">
                                </template>
                            </a>

                            <div class="flex min-w-0 flex-1 flex-col">
                                <a :href="book.detail_url" class="line-clamp-2 cursor-pointer text-sm font-semibold leading-snug text-foreground transition-colors hover:text-blue-600 dark:hover:text-blue-400" x-text="book.judul"></a>
                                <p class="mt-0.5 truncate text-xs text-muted-foreground" x-text="book.penulis || 'Penulis tidak diketahui'"></p>

                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <template x-if="book.sudah_dipinjam">
                                        <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">Dipinjam</span>
                                    </template>
                                    <template x-if="!book.sudah_dipinjam && book.stok_tersedia > 0">
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300"
                                              x-text="'Tersedia \u00B7 ' + book.stok_tersedia + ' stok'"></span>
                                    </template>
                                    <template x-if="!book.sudah_dipinjam && book.stok_tersedia <= 0">
                                        <span class="rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-red-700 dark:bg-red-500/15 dark:text-red-300">Habis</span>
                                    </template>
                                </div>

                                <div class="mt-auto pt-3">
                                    <template x-if="book.sudah_dipinjam">
                                        <a :href="dipinjamUrl" class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg bg-primary px-3 py-1.5 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                                            Lihat Pinjaman
                                        </a>
                                    </template>
                                    <template x-if="!book.sudah_dipinjam && book.stok_tersedia > 0">
                                        <button type="button"
                                                @click="confirmBorrow(book)"
                                                class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg bg-primary px-3 py-1.5 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90 active:scale-[0.98]">
                                            Pinjam Buku
                                        </button>
                                    </template>
                                    <template x-if="!book.sudah_dipinjam && book.stok_tersedia <= 0">
                                        <button type="button" disabled class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg border border-border/60 bg-muted/50 px-3 py-1.5 text-xs font-medium text-muted-foreground">
                                            Stok Habis
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>
            </template>

            <template x-if="books.length === 0">
                <div class="rounded-2xl border border-dashed border-border bg-card/50 px-6 py-12 text-center">
                    <p class="text-sm font-medium text-foreground">Belum ada buku di kategori ini</p>
                    <p class="mt-1 text-xs text-muted-foreground">Pilih kategori lain atau jelajahi seluruh koleksi katalog.</p>
                    <a href="{{ route('katalog') }}" class="mt-4 inline-flex cursor-pointer items-center rounded-lg bg-primary px-4 py-2 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                        Lihat Katalog
                    </a>
                </div>
            </template>
        </div>

        {{-- Form tersembunyi untuk submit pinjaman setelah konfirmasi --}}
        <form x-ref="borrowForm" method="POST" action="" class="hidden">
            @csrf
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function recommendationShelf(config) {
        return {
            endpoint: config.endpoint,
            dipinjamUrl: config.dipinjamUrl,
            estimasiKembali: config.estimasiKembali,
            selectedCategory: Number(config.selectedCategory || 0),
            books: config.books || [],
            loading: false,

            async selectCategory(categoryId) {
                if (this.loading || this.selectedCategory === categoryId) return;

                this.loading = true;
                this.selectedCategory = categoryId;

                try {
                    const url = new URL(this.endpoint, window.location.origin);
                    if (categoryId > 0) {
                        url.searchParams.set('kategori', String(categoryId));
                    }

                    const fetchUrl = new URL(url.toString());
                    fetchUrl.searchParams.set('ajax', '1');

                    const response = await fetch(fetchUrl.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        window.location.href = url.toString();
                        return;
                    }

                    const data = await response.json();
                    this.books = data.books || [];
                    window.history.replaceState({}, '', url.toString());
                } catch (e) {
                    const fallback = new URL(this.endpoint, window.location.origin);
                    if (categoryId > 0) fallback.searchParams.set('kategori', String(categoryId));
                    window.location.href = fallback.toString();
                } finally {
                    this.loading = false;
                }
            },

            confirmBorrow(book) {
                const submitBorrow = () => {
                    this.$refs.borrowForm.action = book.borrow_url;
                    this.$refs.borrowForm.submit();
                };

                if (!window.Swal) {
                    submitBorrow();
                    return;
                }

                window.Swal.fire({
                    title: 'Pinjam buku ini?',
                    text: `"${book.judul}" · Batas pengembalian 7 hari (${this.estimasiKembali}).`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Pinjam',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#2563eb',
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitBorrow();
                    }
                });
            },
        };
    }
</script>
@endpush