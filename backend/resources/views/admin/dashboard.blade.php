@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        {{-- Sapaan + jam real-time --}}
        <header class="flex flex-wrap items-center gap-x-4 gap-y-1">
            <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                Halo, {{ auth()->user()->username ?? 'Admin' }}!
            </h1>
            <p id="clock" class="text-sm font-medium text-muted-foreground">Memuat waktu...</p>
        </header>

        {{-- Kartu ringkasan --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            @php
                $metricCards = [
                    ['key' => 'total_judul_buku', 'label' => 'Total Judul Buku', 'tone' => 'bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400', 'heroicon' => 'book-open'],
                    ['key' => 'total_stok_buku', 'label' => 'Total Stok Buku', 'tone' => 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400', 'heroicon' => 'rectangle-stack'],
                    ['key' => 'total_buku_dipinjam', 'label' => 'Sedang Dipinjam', 'tone' => 'bg-violet-500/10 text-violet-600 dark:bg-violet-400/15 dark:text-violet-400', 'heroicon' => 'arrow-up-tray'],
                    ['key' => 'total_kategori', 'label' => 'Total Kategori', 'tone' => 'bg-amber-500/10 text-amber-600 dark:bg-amber-400/15 dark:text-amber-400', 'heroicon' => 'tag'],
                    ['key' => 'stok_habis', 'label' => 'Stok Habis', 'tone' => 'bg-rose-500/10 text-rose-600 dark:bg-rose-400/15 dark:text-rose-400', 'heroicon' => 'exclamation-triangle'],
                ];
            @endphp

            @foreach ($metricCards as $metric)
                <div class="group rounded-xl border border-border bg-card p-4 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md motion-reduce:hover:translate-y-0">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p @class([
                                'text-2xl font-extrabold tabular-nums',
                                'text-red-600 dark:text-red-400' => $metric['key'] === 'stok_habis',
                                'text-foreground' => $metric['key'] !== 'stok_habis',
                            ])>
                                {{ number_format($stats[$metric['key']], 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs font-medium leading-snug text-muted-foreground">{{ $metric['label'] }}</p>
                        </div>

                        <span class="inline-flex aspect-square h-9 w-9 shrink-0 items-center justify-center rounded-full transition-transform duration-300 group-hover:scale-105 motion-reduce:group-hover:scale-100 {{ $metric['tone'] }}">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @switch($metric['heroicon'])
                                    @case('book-open')
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                        @break
                                    @case('rectangle-stack')
                                        <rect x="3" y="3" width="18" height="7" rx="1" />
                                        <rect x="3" y="14" width="18" height="7" rx="1" />
                                        @break
                                    @case('arrow-up-tray')
                                        <path d="M12 3v12" />
                                        <path d="m7 10 5 5 5-5" />
                                        <path d="M5 21h14" />
                                        @break
                                    @case('tag')
                                        <path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z" />
                                        <circle cx="7" cy="7" r="1" />
                                        @break
                                    @case('exclamation-triangle')
                                        <path d="m21.73 18-8-14a2 2 0 0 0-3.46 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                        <path d="M12 9v4" />
                                        <path d="M12 17h.01" />
                                        @break
                                @endswitch
                            </svg>
                        </span>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Top 5 pengguna & buku --}}
        <section class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="rounded-xl border border-border bg-card p-5 shadow-sm">
                <div class="mb-4 border-b border-border/50 pb-4">
                    <h2 class="text-lg font-bold">Pengguna Paling Aktif</h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">5 pengguna dengan frekuensi peminjaman tertinggi.</p>
                </div>

                <div class="space-y-1">
                    @forelse ($topUsers as $index => $user)
                        <div class="group flex items-center justify-between rounded-xl px-2 py-2.5 transition-colors duration-200 hover:bg-muted/60">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-xs font-bold tabular-nums text-primary transition-transform duration-200 group-hover:scale-110 motion-reduce:group-hover:scale-100">
                                    {{ $index + 1 }}
                                </span>
                                <span class="truncate text-sm font-semibold text-foreground">{{ $user['name'] }}</span>
                            </div>
                            <span class="font-medium tabular-nums">{{ $user['total'] }} pinjam</span>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-border/80 bg-muted/20 px-4 py-8 text-center text-sm text-muted-foreground">
                            <p class="font-medium">Belum ada data peminjaman.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-border bg-card p-5 shadow-sm sm:p-6">
                <div class="mb-4 border-b border-border/50 pb-4">
                    <h2 class="text-lg font-bold">Buku Paling Sering Dipinjam</h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">5 buku dengan frekuensi peminjaman tertinggi.</p>
                </div>

                <div class="space-y-1">
                    @forelse ($topBooks as $index => $book)
                        <div class="group flex items-center justify-between rounded-xl px-2 py-2.5 transition-colors duration-200 hover:bg-muted/60">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-xs font-bold tabular-nums text-primary transition-transform duration-200 group-hover:scale-110 motion-reduce:group-hover:scale-100">
                                    {{ $index + 1 }}
                                </span>
                                <span class="truncate text-sm font-semibold text-foreground">{{ $book['title'] }}</span>
                            </div>
                            <span class="font-medium tabular-nums">{{ $book['total'] }} pinjam</span>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-border/80 bg-muted/20 px-4 py-8 text-center text-sm text-muted-foreground">
                            <p class="font-medium">Belum ada data peminjaman.</p>
                        </div>
                    @endforelse
                </div>

                <a href="{{ route('admin.loans') }}" class="mt-3 inline-block text-sm font-semibold text-primary hover:underline">Lihat halaman peminjaman →</a>
            </div>
        </section>

        {{-- Aktivitas pengguna --}}
        <section class="rounded-xl border border-border bg-card p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-semibold">Aktivitas Pengguna</h2>
                <span class="text-xs text-muted-foreground">Diperbarui otomatis tiap 10 detik</span>
            </div>
            <ul id="activities" data-url="{{ route('admin.dashboard.activities') }}" class="mt-2" aria-live="polite">
                <li class="py-2 text-sm text-muted-foreground">Memuat...</li>
            </ul>
        </section>

        {{-- Grafik peminjaman --}}
        <section class="rounded-xl border border-border bg-card p-4 shadow-sm">
            <h2 class="font-semibold">Peminjaman per Bulan</h2>
            <p class="mt-0.5 text-xs text-muted-foreground">12 bulan terakhir.</p>
            <div class="relative mt-4 h-72">
                <canvas id="loan-chart" data-series='@json($monthlyLoans)' aria-label="Grafik peminjaman per bulan" role="img"></canvas>
            </div>
        </section>

        {{-- Grafik pengunjung --}}
        <section class="rounded-xl border border-border bg-card p-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold">Pengunjung</h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">Data terkumpul sejak fitur pencatatan pengunjung aktif.</p>
                </div>
                <select id="visitor-filter" class="rounded-md border border-input bg-background px-3 py-1.5 text-sm" aria-label="Filter grafik pengunjung">
                    <option value="weekly">Per Minggu</option>
                    <option value="monthly">Per Bulan</option>
                </select>
            </div>
            <div class="relative mt-4 h-72">
                <canvas
                    id="visitor-chart"
                    data-weekly='@json($weeklyVisitors)'
                    data-monthly='@json($monthlyVisitors)'
                    aria-label="Grafik pengunjung"
                    role="img"
                ></canvas>
            </div>
        </section>
    </div>
@endsection
