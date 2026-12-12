@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
@php
    $today = now()->startOfDay();

    $avatarColors = ['bg-blue-600', 'bg-indigo-600', 'bg-violet-600', 'bg-teal-600', 'bg-emerald-600', 'bg-slate-600'];

    // Turunkan data tampilan dari paginator; pagination tetap memakai $loans.
    $rows = $loans->getCollection()->map(function (\App\Models\Peminjaman $loan) use ($today, $avatarColors) {
        $batas = \Illuminate\Support\Carbon::parse($loan->batas_peminjaman);
        $sisa = (int) $today->diffInDays($batas->copy()->startOfDay(), false);
        $returned = $loan->tgl_pengembalian !== null;
        $overdue = ! $returned && $sisa < 0;

        $statusKey = $returned ? 'returned' : ($overdue ? 'overdue' : 'active');

        if ($returned) {
            $statusLabel = 'Dikembalikan';
            $statusBadge = 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300';
            $statusDot = 'bg-emerald-500';
        } elseif ($overdue) {
            $statusLabel = 'Terlambat '.abs($sisa).' hari';
            $statusBadge = 'border-red-200 bg-red-50 text-red-700 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300';
            $statusDot = 'bg-red-500';
        } else {
            $statusLabel = $sisa === 0 ? 'Jatuh tempo hari ini' : 'Sisa '.$sisa.' hari';
            $statusBadge = 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-900/60 dark:bg-blue-950/40 dark:text-blue-300';
            $statusDot = 'bg-blue-500';
        }

        // Durasi: dari tanggal pinjam s/d tanggal kembali (atau hari ini).
        $mulai = \Illuminate\Support\Carbon::parse($loan->tgl_peminjaman)->startOfDay();
        $akhir = $returned ? \Illuminate\Support\Carbon::parse($loan->tgl_pengembalian)->startOfDay() : $today;
        $durasi = max(0, (int) $mulai->diffInDays($akhir));

        // Inisial dari dua kata pertama ("Budi Santoso" -> "BS"), fallback dua huruf pertama.
        $words = array_values(array_filter(preg_split('/\s+/u', trim((string) ($loan->user?->username ?? '')))));
        $initials = count($words) >= 2
            ? \Illuminate\Support\Str::substr($words[0], 0, 1).\Illuminate\Support\Str::substr($words[1], 0, 1)
            : \Illuminate\Support\Str::substr($words[0] ?? '?', 0, 2);

        return [
            'id' => $loan->id,
            'user_nama' => $loan->user?->username ?? '-',
            'user_email' => $loan->user?->email ?? '-',
            'judul' => $loan->buku?->judul ?? '-',
            'penulis' => $loan->buku?->penulis ?? '-',
            'isbn' => $loan->buku?->isbn ?? '-',
            'kategori' => $loan->buku?->kategori?->nama_kategori ?? '-',
            'tgl_peminjaman' => \Illuminate\Support\Carbon::parse($loan->tgl_peminjaman)->locale('id')->translatedFormat('d M Y'),
            'batas_peminjaman' => $batas->copy()->locale('id')->translatedFormat('d M Y'),
            'tgl_pengembalian' => $returned
                ? \Illuminate\Support\Carbon::parse($loan->tgl_pengembalian)->locale('id')->translatedFormat('d M Y')
                : null,
            'status_key' => $statusKey,
            'status_label' => $statusLabel,
            'status_badge' => $statusBadge,
            'status_dot' => $statusDot,
            'avatar_bg' => $avatarColors[$loan->id % count($avatarColors)],
            'initials' => \Illuminate\Support\Str::upper($initials),
            'durasi' => $durasi,
        ];
    });

    $focus = 'transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40';
    $hasFilter = $search !== '' || $status !== 'all';

    $statusChips = [
        'all' => 'Semua',
        'active' => 'Sedang Dipinjam',
        'returned' => 'Dikembalikan',
        'overdue' => 'Terlambat',
    ];
@endphp

<div class="mx-auto max-w-7xl space-y-5"
     x-data="{
        detail: null,
        lastFocus: null,
        openDetail(payload) {
            this.lastFocus = document.activeElement;
            this.detail = payload;
            $nextTick(() => this.$refs.detailClose?.focus());
        },
        closeDetail() {
            this.detail = null;
            this.lastFocus?.focus();
        }
     }"
     x-effect="document.body.style.overflow = detail ? 'hidden' : ''"
     @keydown.escape.window="closeDetail()">

    {{-- Header --}}
    <header class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Riwayat Transaksi</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-500 dark:text-slate-400">
                Seluruh transaksi peminjaman dan pengembalian buku perpustakaan, lengkap dengan status dan detailnya.
            </p>
        </div>

        <a href="{{ route('admin.history.print', request()->query()) }}"
           target="_blank"
           rel="noopener"
           title="Buka preview PDF di tab baru"
           aria-label="Buka preview PDF di tab baru"
           class="inline-flex h-10 items-center gap-2 rounded-lg bg-blue-600 px-4 text-sm font-medium text-white hover:bg-blue-700 {{ $focus }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                <path d="M14 2v6h6" />
                <path d="M8 13h8" />
                <path d="M8 17h5" />
            </svg>
            Export PDF
        </a>
    </header>

    @if ($loans->total() === 0 && ! $hasFilter)
        {{-- Empty state: belum ada transaksi sama sekali --}}
        <div class="rounded-xl border border-slate-200 bg-white px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-800">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-900/60 dark:text-slate-400" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7" />
                    <path d="M3 4v5h5" />
                </svg>
            </div>
            <h2 class="mt-4 text-base font-semibold text-slate-900 dark:text-slate-50">Belum ada riwayat transaksi</h2>
            <p class="mx-auto mt-1 max-w-md text-sm text-slate-500 dark:text-slate-400">
                Transaksi peminjaman dan pengembalian akan muncul di sini setelah anggota mulai meminjam buku.
            </p>
            <a href="{{ route('admin.loans') }}"
               class="mt-5 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 {{ $focus }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                    <path d="M6 6h12" />
                </svg>
                Lihat Peminjaman Aktif
            </a>
        </div>
    @else
        {{-- Toolbar pencarian & filter (server-side, sinkron dengan pagination & export) --}}
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800 sm:p-4">
            <form method="GET" action="{{ route('admin.history') }}" x-ref="filterForm">
                <input type="hidden" name="status" value="{{ $status }}">

                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="relative flex-1 lg:max-w-md">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input type="search"
                               name="search"
                               value="{{ $search }}"
                               autocomplete="off"
                               placeholder="Cari peminjam, email, buku, atau ISBN..."
                               aria-label="Cari peminjam, email, judul buku, atau ISBN"
                               @input.debounce.400ms="$refs.filterForm.submit()"
                               style="padding-right: 2.5rem;"
                               class="h-10 w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 text-base text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 sm:text-sm [&::-webkit-search-cancel-button]:hidden">
                        @if ($search !== '')
                            <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}"
                               aria-label="Hapus kata kunci pencarian"
                               title="Hapus kata kunci"
                               style="right: 0.6rem;"
                               class="absolute top-1/2 -translate-y-1/2 rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-700 dark:hover:text-slate-200 {{ $focus }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter status transaksi">
                            @foreach ($statusChips as $key => $label)
                                <a href="{{ request()->fullUrlWithQuery(['status' => $key, 'page' => null]) }}"
                                   class="filter-chip"
                                   aria-current="{{ $status === $key ? 'page' : 'false' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        @if ($hasFilter)
                            <a href="{{ route('admin.history') }}"
                               class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 {{ $focus }}"
                               title="Reset pencarian dan filter">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 12a9 9 0 1 0 3-6.7" />
                                    <path d="M3 4v5h5" />
                                </svg>
                                Reset
                            </a>
                        @endif
                    </div>
                </div>

                @if ($loans->total() > 0)
                    <p class="mt-3 text-xs text-slate-500 dark:text-slate-400" aria-live="polite">
                        Menampilkan
                        <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">{{ $loans->firstItem() }}–{{ $loans->lastItem() }}</span>
                        dari
                        <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">{{ $loans->total() }}</span>
                        transaksi
                    </p>
                @endif
            </form>
        </div>

        @if ($loans->total() === 0)
            {{-- Filter aktif tetapi tidak ada hasil --}}
            <div class="rounded-xl border border-slate-200 bg-white px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-800">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-900/60 dark:text-slate-400" aria-hidden="true">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>
                <h2 class="mt-4 text-base font-semibold text-slate-900 dark:text-slate-50">Tidak ada transaksi yang cocok</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500 dark:text-slate-400">
                    Coba kata kunci lain atau ubah filter status transaksi.
                </p>
                <a href="{{ route('admin.history') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 {{ $focus }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 3-6.7" />
                        <path d="M3 4v5h5" />
                    </svg>
                    Reset filter
                </a>
            </div>
        @else
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
                {{-- Tabel desktop --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full min-w-[900px] text-sm">
                        <caption class="sr-only">Riwayat transaksi peminjaman dan pengembalian buku</caption>
                        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-4 py-3">Peminjam</th>
                                <th scope="col" class="px-4 py-3">Buku</th>
                                <th scope="col" class="px-4 py-3">Tanggal Pinjam</th>
                                <th scope="col" class="px-4 py-3">Batas Kembali</th>
                                <th scope="col" class="px-4 py-3">Tanggal Kembali</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @foreach ($rows as $row)
                                <tr class="transition-colors hover:bg-slate-50/70 dark:hover:bg-slate-700/40">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white select-none {{ $row['avatar_bg'] }}" aria-hidden="true">{{ $row['initials'] }}</span>
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-slate-900 dark:text-slate-50" title="{{ $row['user_nama'] }}">{{ $row['user_nama'] }}</p>
                                                <p class="truncate text-xs text-slate-500 dark:text-slate-400" title="{{ $row['user_email'] }}">{{ $row['user_email'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="line-clamp-1 max-w-[220px] font-medium text-slate-900 dark:text-slate-100" title="{{ $row['judul'] }}">{{ $row['judul'] }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $row['penulis'] }}</p>
                                        <p class="text-xs font-mono text-slate-500 dark:text-slate-400">ISBN: {{ $row['isbn'] }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">{{ $row['tgl_peminjaman'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">{{ $row['batas_peminjaman'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">{{ $row['tgl_pengembalian'] ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $row['status_badge'] }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $row['status_dot'] }}" aria-hidden="true"></span>
                                            {{ $row['status_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end">
                                            <button type="button"
                                                    @click="openDetail({{ \Illuminate\Support\Js::from($row) }})"
                                                    aria-label="Lihat detail peminjaman {{ $row['judul'] }} oleh {{ $row['user_nama'] }}"
                                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 {{ $focus }}">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                Detail
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Kartu mobile --}}
                <div class="divide-y divide-slate-200 dark:divide-slate-700 md:hidden">
                    @foreach ($rows as $row)
                        <article class="space-y-3 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white select-none {{ $row['avatar_bg'] }}" aria-hidden="true">{{ $row['initials'] }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-50">{{ $row['user_nama'] }}</p>
                                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $row['user_email'] }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $row['status_badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $row['status_dot'] }}" aria-hidden="true"></span>
                                    {{ $row['status_label'] }}
                                </span>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-900/40">
                                <p class="line-clamp-2 text-sm font-medium text-slate-900 dark:text-slate-100">{{ $row['judul'] }}</p>
                                <p class="mt-0.5 text-xs font-mono text-slate-500 dark:text-slate-400">ISBN: {{ $row['isbn'] }}</p>
                                <dl class="mt-2 grid grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <dt class="text-slate-500 dark:text-slate-400">Tanggal pinjam</dt>
                                        <dd class="font-medium text-slate-700 dark:text-slate-200">{{ $row['tgl_peminjaman'] }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-500 dark:text-slate-400">Batas kembali</dt>
                                        <dd class="font-medium text-slate-700 dark:text-slate-200">{{ $row['batas_peminjaman'] }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-500 dark:text-slate-400">Tanggal kembali</dt>
                                        <dd class="font-medium text-slate-700 dark:text-slate-200">{{ $row['tgl_pengembalian'] ?? '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-500 dark:text-slate-400">Kategori</dt>
                                        <dd class="font-medium text-slate-700 dark:text-slate-200">{{ $row['kategori'] }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <button type="button"
                                    @click="openDetail({{ \Illuminate\Support\Js::from($row) }})"
                                    aria-label="Lihat detail peminjaman {{ $row['judul'] }} oleh {{ $row['user_nama'] }}"
                                    class="inline-flex h-11 w-full items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 {{ $focus }}">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                Detail Peminjaman
                            </button>
                        </article>
                    @endforeach
                </div>

                {{-- Footer: jumlah hasil & pagination --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 dark:border-slate-700">
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Menampilkan
                        <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">{{ $loans->firstItem() }}–{{ $loans->lastItem() }}</span>
                        dari
                        <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">{{ $loans->total() }}</span>
                        transaksi
                    </p>
                    <div>
                        {{ $loans->links() }}
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- Modal detail peminjaman (Alpine.js lokal) --}}
    <div x-show="detail"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="detail-title">
        <div class="absolute inset-0 bg-slate-900/60" aria-hidden="true" @click="closeDetail()"></div>

        <div class="relative w-full max-w-lg overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
            <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                <div>
                    <h2 id="detail-title" class="text-lg font-semibold text-slate-900 dark:text-slate-50">Detail Peminjaman</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" x-text="'Transaksi #' + (detail?.id ?? '')"></p>
                </div>
                <button type="button"
                        x-ref="detailClose"
                        @click="closeDetail()"
                        aria-label="Tutup detail"
                        class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-700 dark:hover:text-slate-200 {{ $focus }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <div class="max-h-[70vh] overflow-y-auto px-5 py-3">
                <dl class="divide-y divide-slate-200 text-sm dark:divide-slate-700">
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Peminjam</dt>
                        <dd class="text-right">
                            <span class="block text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.user_nama ?? '-'"></span>
                            <span class="block text-xs text-slate-500 dark:text-slate-400" x-text="detail?.user_email ?? '-'"></span>
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Buku</dt>
                        <dd class="text-right text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.judul ?? '-'"></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Penulis</dt>
                        <dd class="text-right text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.penulis ?? '-'"></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">ISBN</dt>
                        <dd class="text-right font-mono text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.isbn ?? '-'"></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Kategori</dt>
                        <dd class="text-right text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.kategori ?? '-'"></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Tanggal Pinjam</dt>
                        <dd class="text-right text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.tgl_peminjaman ?? '-'"></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Batas Kembali</dt>
                        <dd class="text-right text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.batas_peminjaman ?? '-'"></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Tanggal Kembali</dt>
                        <dd class="text-right text-sm font-medium text-slate-900 dark:text-slate-100" x-text="detail?.tgl_pengembalian ?? '-'"></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Status</dt>
                        <dd class="text-right">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium"
                                  x-bind:class="detail?.status_badge">
                                <span class="h-1.5 w-1.5 rounded-full" x-bind:class="detail?.status_dot" aria-hidden="true"></span>
                                <span x-text="detail?.status_label ?? '-'"></span>
                            </span>
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">Durasi</dt>
                        <dd class="text-right text-sm font-medium text-slate-900 dark:text-slate-100" x-text="(detail?.durasi ?? 0) + ' hari'"></dd>
                    </div>
                </dl>
            </div>

            <div class="border-t border-slate-200 px-5 py-3 text-right dark:border-slate-700">
                <button type="button"
                        @click="closeDetail()"
                        class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-100 dark:hover:bg-slate-600 {{ $focus }}">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
