@extends('layouts.user')

@section('title', 'Riwayat Peminjaman')

@section('content')
@php
    $tabs = [
        ['status' => 'semua', 'label' => 'Semua', 'count' => $summary['total']],
        ['status' => 'aktif', 'label' => 'Sedang Dipinjam', 'count' => $summary['aktif']],
        ['status' => 'selesai', 'label' => 'Dikembalikan', 'count' => $summary['selesai']],
    ];
    $hasDateFilter = filled($dari) || filled($sampai);
    $baseQuery = array_filter([
        'sort' => $sort !== 'terbaru' ? $sort : null,
        'dari' => $dari,
        'sampai' => $sampai,
    ]);
@endphp

<div class="mx-auto max-w-[1440px] space-y-6 pb-8">
    {{-- Header + 3 Kartu KPI Ringkas --}}
    <header class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl">Riwayat Peminjaman</h1>
            <p class="text-sm text-muted-foreground">
                Seluruh transaksi peminjaman yang pernah Anda lakukan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 xl:w-auto xl:min-w-[540px]">
            {{-- Total Transaksi --}}
            <a href="{{ route('riwayat', $baseQuery) }}"
               class="flex items-start justify-between gap-3 rounded-2xl border border-border/80 bg-card p-4 text-card-foreground shadow-xs transition-colors hover:border-blue-300 dark:hover:border-blue-700">
                <div>
                    <p class="text-xs font-medium text-muted-foreground">Total Transaksi</p>
                    <p class="mt-1.5 text-2xl font-bold tabular-nums tracking-tight">{{ $summary['total'] }}</p>
                    <p class="mt-1 text-[11px] text-muted-foreground">Seluruh riwayat</p>
                </div>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="M3 10h18" />
                    </svg>
                </span>
            </a>

            {{-- Sedang Dipinjam --}}
            <a href="{{ route('riwayat', array_merge($baseQuery, ['status' => 'aktif'])) }}"
               class="flex items-start justify-between gap-3 rounded-2xl border border-border/80 bg-card p-4 text-card-foreground shadow-xs transition-colors hover:border-blue-300 dark:hover:border-blue-700">
                <div>
                    <p class="text-xs font-medium text-muted-foreground">Sedang Dipinjam</p>
                    <p class="mt-1.5 text-2xl font-bold tabular-nums tracking-tight">{{ $summary['aktif'] }}</p>
                    <p class="mt-1 text-[11px] text-muted-foreground">Buku aktif</p>
                </div>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
            </a>

            {{-- Sudah Dikembalikan --}}
            <a href="{{ route('riwayat', array_merge($baseQuery, ['status' => 'selesai'])) }}"
               class="flex items-start justify-between gap-3 rounded-2xl border border-border/80 bg-card p-4 text-card-foreground shadow-xs transition-colors hover:border-emerald-300 dark:hover:border-emerald-700">
                <div>
                    <p class="text-xs font-medium text-muted-foreground">Sudah Dikembalikan</p>
                    <p class="mt-1.5 text-2xl font-bold tabular-nums tracking-tight">{{ $summary['selesai'] }}</p>
                    <p class="mt-1 text-[11px] text-muted-foreground">Selesai</p>
                </div>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                    </svg>
                </span>
            </a>
        </div>
    </header>

    {{-- Bar Tab Status + Urutan & Filter Tanggal --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav class="flex flex-wrap items-center gap-2" aria-label="Filter status peminjaman">
            @foreach ($tabs as $tab)
                @php
                    $tabQuery = array_merge($baseQuery, $tab['status'] === 'semua' ? [] : ['status' => $tab['status']]);
                    $active = $status === $tab['status'];
                @endphp
                <a href="{{ route('riwayat', $tabQuery) }}"
                   class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-semibold transition-colors {{ $active ? 'border-transparent bg-primary text-primary-foreground shadow-xs' : 'border-border bg-card text-muted-foreground hover:border-blue-300 hover:text-foreground dark:hover:border-blue-700' }}"
                   @if ($active) aria-current="page" @endif>
                    <span>{{ $tab['label'] }}</span>
                    <span class="tabular-nums opacity-85">({{ $tab['count'] }})</span>
                </a>
            @endforeach
        </nav>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Dropdown Urutkan --}}
            <form method="GET" action="{{ route('riwayat') }}" class="inline-flex">
                @if ($status !== 'semua')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                @if ($dari)
                    <input type="hidden" name="dari" value="{{ $dari }}">
                @endif
                @if ($sampai)
                    <input type="hidden" name="sampai" value="{{ $sampai }}">
                @endif
                <label for="sort-riwayat" class="sr-only">Urutkan riwayat</label>
                <select
                    id="sort-riwayat"
                    name="sort"
                    onchange="this.form.submit()"
                    class="cursor-pointer rounded-xl bg-primary px-3 py-2 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
                >
                    <option value="terbaru" @selected($sort === 'terbaru')>Urutkan: Terbaru</option>
                    <option value="terlama" @selected($sort === 'terlama')>Urutkan: Terlama</option>
                </select>
            </form>

            {{-- Popover Filter Tanggal --}}
            <details class="relative" data-dropdown>
                <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-xl border border-transparent bg-primary px-3.5 py-2 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90 [&::-webkit-details-marker]:hidden">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 11h18" />
                    </svg>
                    <span>Filter Tanggal</span>
                    @if ($hasDateFilter)
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400" aria-hidden="true"></span>
                    @endif
                </summary>

                <div class="absolute right-0 z-20 mt-2 w-72 rounded-2xl border border-border bg-popover p-4 text-popover-foreground shadow-lg">
                    <form method="GET" action="{{ route('riwayat') }}" class="space-y-3">
                        @if ($status !== 'semua')
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        @if ($sort !== 'terbaru')
                            <input type="hidden" name="sort" value="{{ $sort }}">
                        @endif

                        <div>
                            <label for="filter-dari" class="block text-xs font-medium text-muted-foreground">Dari Tanggal Pinjam</label>
                            <input id="filter-dari" type="date" name="dari" value="{{ $dari }}" class="input mt-1 w-full text-xs">
                        </div>

                        <div>
                            <label for="filter-sampai" class="block text-xs font-medium text-muted-foreground">Sampai Tanggal Pinjam</label>
                            <input id="filter-sampai" type="date" name="sampai" value="{{ $sampai }}" class="input mt-1 w-full text-xs">
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            @if ($hasDateFilter)
                                <a href="{{ route('riwayat', array_filter(['status' => $status !== 'semua' ? $status : null, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
                                   class="text-xs font-medium text-muted-foreground hover:text-foreground">
                                    Reset
                                </a>
                            @else
                                <span></span>
                            @endif
                            <button type="submit" class="cursor-pointer rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                                Terapkan
                            </button>
                        </div>
                    </form>
                </div>
            </details>
        </div>
    </div>

    {{-- Konten Tabel / Kartu --}}
    <section class="overflow-hidden rounded-2xl border border-border/80 bg-card text-card-foreground shadow-xs" aria-label="Daftar riwayat peminjaman">
        @if ($loans->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-muted text-muted-foreground">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
                <p class="mt-3 text-sm font-semibold text-foreground">
                    @if ($hasDateFilter)
                        Tidak ada riwayat pada rentang tanggal tersebut
                    @elseif ($status === 'aktif')
                        Tidak ada peminjaman yang sedang aktif
                    @elseif ($status === 'selesai')
                        Belum ada buku yang dikembalikan
                    @else
                        Belum ada riwayat peminjaman
                    @endif
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    @if ($hasDateFilter)
                        Coba reset filter tanggal atau pilih status lainnya.
                    @else
                        Transaksi peminjaman buku Anda akan tercatat di sini.
                    @endif
                </p>
                @if ($hasDateFilter)
                    <a href="{{ route('riwayat', $status !== 'semua' ? ['status' => $status] : []) }}"
                       class="mt-4 inline-flex cursor-pointer items-center rounded-xl bg-primary px-4 py-2 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                        Reset Filter Tanggal
                    </a>
                @endif
            </div>
        @else
            {{-- Mobile: Card List --}}
            <div class="divide-y divide-border/60 sm:hidden">
                @foreach ($loans as $loan)
                    <article class="flex gap-3.5 p-4">
                        <a href="{{ $loan['detail_url'] }}" class="relative block h-20 w-14 shrink-0 overflow-hidden rounded-lg border border-border/70 bg-muted/40">
                            <span class="absolute inset-0 flex items-center justify-center text-muted-foreground/50">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                </svg>
                            </span>
                            @if ($loan['cover_url'])
                                <img src="{{ $loan['cover_url'] }}" alt="Sampul {{ $loan['judul'] }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover">
                            @endif
                        </a>

                        <div class="min-w-0 flex-1">
                            <a href="{{ $loan['detail_url'] }}" class="line-clamp-2 text-sm font-semibold text-foreground hover:text-blue-600">
                                {{ $loan['judul'] }}
                            </a>
                            <p class="mt-0.5 truncate text-xs text-muted-foreground">{{ $loan['penulis'] }}</p>

                            <dl class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <dt class="text-[10px] uppercase tracking-wider text-muted-foreground">Tanggal Pinjam</dt>
                                    <dd class="font-medium">{{ $loan['tgl_peminjaman'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-wider text-muted-foreground">Batas Kembali</dt>
                                    <dd class="font-medium">{{ $loan['batas_peminjaman'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-wider text-muted-foreground">Tanggal Kembali</dt>
                                    <dd class="font-medium">{{ $loan['tgl_pengembalian'] ?? '—' }}</dd>
                                </div>
                            </dl>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $loan['aktif'] ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $loan['aktif'] ? 'bg-blue-600 dark:bg-blue-400' : 'bg-emerald-600 dark:bg-emerald-400' }}" aria-hidden="true"></span>
                                        {{ $loan['aktif'] ? 'Sedang Dipinjam' : 'Dikembalikan' }}
                                    </span>
                                    @if ($loan['pernah_terlambat'])
                                        <span class="rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-red-700 dark:bg-red-500/15 dark:text-red-400">
                                            Terlambat saat kembali
                                        </span>
                                    @endif
                                </div>

                                <a href="{{ $loan['detail_url'] }}" class="inline-flex cursor-pointer items-center rounded-lg bg-primary px-3 py-1 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Desktop: Tabel sesuai Referensi --}}
            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full text-sm">
                    <thead class="border-b border-border/70 bg-muted/40 text-left text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3.5">Buku</th>
                            <th class="px-4 py-3.5">Tanggal Pinjam</th>
                            <th class="px-4 py-3.5">Batas Kembali</th>
                            <th class="px-4 py-3.5">Tanggal Kembali</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        @foreach ($loans as $loan)
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3.5">
                                        <a href="{{ $loan['detail_url'] }}" class="relative block h-12 w-9 shrink-0 cursor-pointer overflow-hidden rounded-md border border-border/70 bg-muted/40">
                                            <span class="absolute inset-0 flex items-center justify-center text-muted-foreground/50">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                                </svg>
                                            </span>
                                            @if ($loan['cover_url'])
                                                <img src="{{ $loan['cover_url'] }}" alt="Sampul {{ $loan['judul'] }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover">
                                            @endif
                                        </a>
                                        <div class="min-w-0">
                                            <a href="{{ $loan['detail_url'] }}" class="line-clamp-1 cursor-pointer font-semibold text-foreground transition-colors hover:text-blue-600 dark:hover:text-blue-400">
                                                {{ $loan['judul'] }}
                                            </a>
                                            <p class="mt-0.5 truncate text-xs text-muted-foreground">{{ $loan['penulis'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-foreground">{{ $loan['tgl_peminjaman'] }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-foreground">{{ $loan['batas_peminjaman'] }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-foreground">{{ $loan['tgl_pengembalian'] ?? '—' }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $loan['aktif'] ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $loan['aktif'] ? 'bg-blue-600 dark:bg-blue-400' : 'bg-emerald-600 dark:bg-emerald-400' }}" aria-hidden="true"></span>
                                            {{ $loan['aktif'] ? 'Sedang Dipinjam' : 'Dikembalikan' }}
                                        </span>
                                        @if ($loan['pernah_terlambat'])
                                            <span class="rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700 dark:bg-red-500/15 dark:text-red-400">
                                                Terlambat saat kembali
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ $loan['detail_url'] }}"
                                       class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-primary px-3.5 py-1.5 text-xs font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Ringkasan & Pagination --}}
            <div class="flex flex-col gap-3 border-t border-border/70 px-5 py-3.5 text-xs text-muted-foreground sm:flex-row sm:items-center sm:justify-between">
                <span>
                    Menampilkan <strong class="font-medium text-foreground">{{ $loans->firstItem() }}&ndash;{{ $loans->lastItem() }}</strong>
                    dari {{ $loans->total() }} riwayat
                </span>

                <div>
                    {{ $loans->links() }}
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
