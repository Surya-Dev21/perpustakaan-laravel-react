@extends('layouts.admin')

@section('title', 'Kelola Pengembalian')

@section('content')
@php
    $avatarColors = ['bg-blue-600', 'bg-indigo-600', 'bg-violet-600', 'bg-teal-600', 'bg-emerald-600', 'bg-slate-600'];

    $loans = collect($loans)->map(function (array $loan) use ($avatarColors) {
        // Carbon 3 (Laravel 11+) mengembalikan float untuk diffInDays, jadi paksa ke integer
        // agar perbandingan status dan label hari tidak meleset.
        $hari = (int) $loan['hari'];
        $terlambat = (bool) $loan['terlambat'];

        if ($terlambat) {
            $status = [
                'status_key' => 'overdue',
                'status_label' => 'Terlambat '.abs($hari).' hari',
                'status_badge' => 'border-red-200 bg-red-50 text-red-700 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300',
                'status_dot' => 'bg-red-500',
            ];
        } elseif ($hari <= 2) {
            $status = [
                'status_key' => 'due-soon',
                'status_label' => $hari === 0 ? 'Jatuh tempo hari ini' : 'Sisa '.$hari.' hari',
                'status_badge' => 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300',
                'status_dot' => 'bg-amber-500',
            ];
        } else {
            $status = [
                'status_key' => 'normal',
                'status_label' => 'Sisa '.$hari.' hari',
                'status_badge' => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300',
                'status_dot' => 'bg-emerald-500',
            ];
        }

        // Inisial dari dua kata pertama ("Budi Santoso" -> "BS"), fallback dua huruf pertama.
        $words = array_values(array_filter(preg_split('/\s+/u', trim((string) $loan['user_nama']))));
        $initials = count($words) >= 2
            ? \Illuminate\Support\Str::substr($words[0], 0, 1).\Illuminate\Support\Str::substr($words[1], 0, 1)
            : \Illuminate\Support\Str::substr($words[0] ?? '?', 0, 2);

        return $loan + $status + [
            'hari' => $hari,
            'terlambat' => $terlambat,
            // Paling lama terlambat di atas, lalu tenggat terdekat.
            'sort_key' => $terlambat ? -abs($hari) : $hari,
            'initials' => \Illuminate\Support\Str::upper($initials),
            'avatar_bg' => $avatarColors[crc32((string) $loan['id']) % count($avatarColors)],
            'search' => \Illuminate\Support\Str::lower($loan['user_nama'].' '.$loan['user_email'].' '.$loan['judul'].' '.$loan['isbn'].' '.$loan['penulis']),
        ];
    })->sortBy('sort_key')->values();

    $totalActive = $loans->count();
    $totalOverdue = $loans->where('status_key', 'overdue')->count();
    $totalDueSoon = $loans->where('status_key', 'due-soon')->count();
    $totalNormal = $loans->where('status_key', 'normal')->count();

    $focus = 'transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40';

    // Kelas chip filter: dipakai Blade untuk render awal dan JS saat toggle.
    $chipBase = 'inline-flex h-9 items-center gap-1.5 rounded-lg border px-3 text-xs font-medium '.$focus;
    $chipActive = 'border-blue-600 bg-blue-600 text-white hover:bg-blue-700 dark:border-blue-500 dark:bg-blue-600 dark:text-white dark:hover:bg-blue-500';
    $chipIdle = 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700';

    $chipOptions = [
        'all' => ['Semua', $totalActive],
        'overdue' => ['Terlambat', $totalOverdue],
        'due-soon' => ['Hampir Tempo', $totalDueSoon],
        'normal' => ['Aman', $totalNormal],
    ];
@endphp

<div class="mx-auto max-w-7xl space-y-5">

    {{-- Header --}}
    <header class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Kelola Pengembalian</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-500 dark:text-slate-400">
                Proses buku yang dikembalikan anggota. Pengembalian akan mencatat tanggal kembali dan menambah stok buku secara otomatis.
            </p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 7v5l3 2" />
            </svg>
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </span>
    </header>

    {{-- Ringkasan metrik --}}
    <section aria-label="Ringkasan pengembalian" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Menunggu Kembali</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300" aria-hidden="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                        <path d="M6 6h12" />
                        <path d="M6 10h12" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ $totalActive }}</span>
                <span class="text-xs text-slate-500 dark:text-slate-400">buku</span>
                @if ($totalActive > 0)
                    <span class="relative flex h-2 w-2" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75 motion-reduce:animate-none"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-blue-500"></span>
                    </span>
                @endif
            </p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Buku yang belum dikembalikan.</p>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Terlambat</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-300" aria-hidden="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ $totalOverdue }}</span>
                <span class="text-xs text-slate-500 dark:text-slate-400">buku</span>
            </p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                {{ $totalOverdue > 0 ? 'Melewati batas pengembalian.' : 'Tidak ada keterlambatan.' }}
            </p>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Hampir Tempo</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300" aria-hidden="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ $totalDueSoon }}</span>
                <span class="text-xs text-slate-500 dark:text-slate-400">buku</span>
            </p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Jatuh tempo dalam 2 hari ke depan.</p>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Aman</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300" aria-hidden="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ $totalNormal }}</span>
                <span class="text-xs text-slate-500 dark:text-slate-400">buku</span>
            </p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Masih jauh dari batas pengembalian.</p>
        </article>
    </section>

    @if ($totalActive === 0)
        {{-- Empty state: tidak ada buku yang menunggu pengembalian --}}
        <div class="rounded-xl border border-slate-200 bg-white px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-800">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
            </div>
            <h2 class="mt-4 text-base font-semibold text-slate-900 dark:text-slate-50">Semua buku sudah kembali</h2>
            <p class="mx-auto mt-1 max-w-md text-sm text-slate-500 dark:text-slate-400">
                Tidak ada transaksi yang menunggu pengembalian saat ini. Riwayat pengembalian dapat dilihat pada halaman riwayat transaksi.
            </p>
            <a href="{{ route('admin.history') }}"
               class="mt-5 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 {{ $focus }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7" />
                    <path d="M3 4v5h5" />
                </svg>
                Lihat Riwayat Transaksi
            </a>
        </div>
    @else
        {{-- Toolbar pencarian & filter --}}
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800 sm:p-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative flex-1 lg:max-w-md">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="search"
                           id="returnSearch"
                           autocomplete="off"
                           placeholder="Cari nama, email, judul buku, atau ISBN..."
                           title="Tekan / untuk fokus ke kolom pencarian"
                           aria-label="Cari peminjam, email, judul buku, atau ISBN"
                           style="padding-right: 2.5rem;"
                           class="h-10 w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 text-base text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 sm:text-sm [&::-webkit-search-cancel-button]:hidden">
                    <button type="button"
                            id="clearSearch"
                            aria-label="Hapus kata kunci pencarian"
                            title="Hapus kata kunci"
                            style="right: 0.6rem;"
                            class="hidden absolute top-1/2 -translate-y-1/2 rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-700 dark:hover:text-slate-200 {{ $focus }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter status pengembalian">
                        @foreach ($chipOptions as $key => [$label, $count])
                            <button type="button"
                                    data-return-status="{{ $key }}"
                                    aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"
                                    class="{{ $chipBase }} {{ $key === 'all' ? $chipActive : $chipIdle }}">
                                {{ $label }} <span class="tabular-nums opacity-70">{{ $count }}</span>
                            </button>
                        @endforeach
                    </div>

                    <button type="button"
                            id="resetFilters"
                            style="display: none;"
                            class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 {{ $focus }}"
                            title="Reset pencarian dan filter">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 3-6.7" />
                            <path d="M3 4v5h5" />
                        </svg>
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
            {{-- Judul kartu & jumlah tampil --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-4 py-3 dark:border-slate-700">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-50">Buku Menunggu Pengembalian</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Diurutkan dari yang paling mendesak: terlambat, lalu tenggat terdekat.</p>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400" aria-live="polite">
                    Menampilkan <strong id="visibleCount" class="font-semibold text-slate-700 tabular-nums dark:text-slate-200">{{ $totalActive }}</strong>
                    dari <strong class="font-semibold tabular-nums">{{ $totalActive }}</strong> buku
                </p>
            </div>

            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[820px] text-sm">
                    <caption class="sr-only">Daftar buku yang menunggu proses pengembalian</caption>
                    <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-4 py-3">Peminjam</th>
                            <th scope="col" class="px-4 py-3">Buku</th>
                            <th scope="col" class="px-4 py-3">Tanggal Pinjam</th>
                            <th scope="col" class="px-4 py-3">Batas Kembali</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach ($loans as $loan)
                            <tr data-return-row
                                data-status="{{ $loan['status_key'] }}"
                                data-search="{{ $loan['search'] }}"
                                class="transition-colors hover:bg-slate-50/70 dark:hover:bg-slate-700/40">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white select-none {{ $loan['avatar_bg'] }}" aria-hidden="true">{{ $loan['initials'] }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900 dark:text-slate-50" title="{{ $loan['user_nama'] }}">{{ $loan['user_nama'] }}</p>
                                            <p class="truncate text-xs text-slate-500 dark:text-slate-400" title="{{ $loan['user_email'] }}">{{ $loan['user_email'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="line-clamp-1 max-w-[220px] font-medium text-slate-900 dark:text-slate-100" title="{{ $loan['judul'] }}">{{ $loan['judul'] }}</p>
                                    <p class="text-xs font-mono text-slate-500 dark:text-slate-400">ISBN: {{ $loan['isbn'] }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">{{ $loan['tgl_peminjaman'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $loan['batas_peminjaman'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $loan['status_badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $loan['status_dot'] }}" aria-hidden="true"></span>
                                        {{ $loan['status_label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end">
                                        <form method="POST"
                                              action="{{ route('admin.returns.process', $loan['id']) }}"
                                              data-confirm="return"
                                              data-book="{{ $loan['judul'] }}"
                                              data-member="{{ $loan['user_nama'] }}"
                                              data-email="{{ $loan['user_email'] }}"
                                              data-loan-date="{{ $loan['tgl_peminjaman'] }}"
                                              data-due-date="{{ $loan['batas_peminjaman'] }}"
                                              data-status-label="{{ $loan['status_label'] }}"
                                              data-overdue="{{ $loan['terlambat'] ? '1' : '0' }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit"
                                                    aria-label="Proses pengembalian {{ $loan['judul'] }} oleh {{ $loan['user_nama'] }}"
                                                    class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60 {{ $focus }}">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m20 6-11 11-5-5" />
                                                </svg>
                                                Proses Kembali
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="noReturnResult" class="hidden">
                            <td colspan="6" class="px-4 py-14 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-900/60 dark:text-slate-400" aria-hidden="true">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="m21 21-4.3-4.3" />
                                        </svg>
                                    </span>
                                    <p class="mt-3 text-sm font-semibold text-slate-900 dark:text-slate-50">Tidak ada pengembalian yang cocok</p>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Coba kata kunci lain atau ubah filter status pengembalian.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Daftar kartu mobile --}}
            <div class="divide-y divide-slate-200 dark:divide-slate-700 md:hidden">
                @foreach ($loans as $loan)
                    <article data-return-card
                             data-status="{{ $loan['status_key'] }}"
                             data-search="{{ $loan['search'] }}"
                             class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white select-none {{ $loan['avatar_bg'] }}" aria-hidden="true">{{ $loan['initials'] }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-50">{{ $loan['user_nama'] }}</p>
                                    <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $loan['user_email'] }}</p>
                                </div>
                            </div>
                            <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $loan['status_badge'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $loan['status_dot'] }}" aria-hidden="true"></span>
                                {{ $loan['status_label'] }}
                            </span>
                        </div>

                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-900/40">
                            <p class="line-clamp-2 text-sm font-medium text-slate-900 dark:text-slate-100">{{ $loan['judul'] }}</p>
                            <p class="mt-0.5 text-xs font-mono text-slate-500 dark:text-slate-400">ISBN: {{ $loan['isbn'] }}</p>
                            <dl class="mt-2 grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <dt class="text-slate-500 dark:text-slate-400">Tanggal pinjam</dt>
                                    <dd class="font-medium text-slate-700 dark:text-slate-200">{{ $loan['tgl_peminjaman'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500 dark:text-slate-400">Batas kembali</dt>
                                    <dd class="font-medium text-slate-700 dark:text-slate-200">{{ $loan['batas_peminjaman'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.returns.process', $loan['id']) }}"
                              data-confirm="return"
                              data-book="{{ $loan['judul'] }}"
                              data-member="{{ $loan['user_nama'] }}"
                              data-email="{{ $loan['user_email'] }}"
                              data-loan-date="{{ $loan['tgl_peminjaman'] }}"
                              data-due-date="{{ $loan['batas_peminjaman'] }}"
                              data-status-label="{{ $loan['status_label'] }}"
                              data-overdue="{{ $loan['terlambat'] ? '1' : '0' }}">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                    aria-label="Proses pengembalian {{ $loan['judul'] }} oleh {{ $loan['user_nama'] }}"
                                    class="inline-flex h-11 w-full items-center justify-center gap-1.5 rounded-lg bg-blue-600 text-xs font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60 {{ $focus }}">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m20 6-11 11-5-5" />
                                </svg>
                                Proses Kembali
                            </button>
                        </form>
                    </article>
                @endforeach

                <div id="noReturnResultMobile" class="hidden px-4 py-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-900/60 dark:text-slate-400" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-900 dark:text-slate-50">Tidak ada pengembalian yang cocok</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Coba kata kunci lain atau ubah filter status pengembalian.</p>
                </div>
            </div>

            {{-- Footer kartu --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 px-4 py-3 text-xs text-slate-500 dark:border-slate-700 dark:text-slate-400">
                <span>Data diambil langsung dari transaksi peminjaman aktif.</span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>
                    Pengembalian otomatis menambah stok buku.
                </span>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('returnSearch');
        const clearSearch = document.getElementById('clearSearch');
        const resetFilters = document.getElementById('resetFilters');
        const chips = Array.from(document.querySelectorAll('[data-return-status]'));
        const rows = Array.from(document.querySelectorAll('[data-return-row]'));
        const cards = Array.from(document.querySelectorAll('[data-return-card]'));
        const visibleCount = document.getElementById('visibleCount');
        const noResultDesktop = document.getElementById('noReturnResult');
        const noResultMobile = document.getElementById('noReturnResultMobile');

        const chipActive = @json(explode(' ', $chipActive));
        const chipIdle = @json(explode(' ', $chipIdle));

        let activeStatus = 'all';

        const normalize = (value) => (value || '').toString().toLowerCase().trim();

        function matches(el, query) {
            const matchesStatus = activeStatus === 'all' || el.dataset.status === activeStatus;
            const matchesQuery = query === '' || (el.dataset.search || '').includes(query);
            return matchesStatus && matchesQuery;
        }

        function applyFilters() {
            const query = normalize(searchInput ? searchInput.value : '');
            let visible = 0;

            rows.forEach(function (row) {
                const show = matches(row, query);
                row.classList.toggle('hidden', !show);
                if (show) visible += 1;
            });

            cards.forEach(function (card) {
                card.classList.toggle('hidden', !matches(card, query));
            });

            if (visibleCount) visibleCount.textContent = visible;
            if (noResultDesktop) noResultDesktop.classList.toggle('hidden', visible !== 0);
            if (noResultMobile) noResultMobile.classList.toggle('hidden', visible !== 0);

            chips.forEach(function (chip) {
                const isActive = chip.dataset.returnStatus === activeStatus;
                chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                chip.classList.remove(...(isActive ? chipIdle : chipActive));
                chip.classList.add(...(isActive ? chipActive : chipIdle));
            });

            const hasFilter = query !== '' || activeStatus !== 'all';
            if (resetFilters) resetFilters.style.display = hasFilter ? 'inline-flex' : 'none';
            if (clearSearch) clearSearch.classList.toggle('hidden', query === '');
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                activeStatus = chip.dataset.returnStatus || 'all';
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);

        searchInput?.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && searchInput.value !== '') {
                event.preventDefault();
                searchInput.value = '';
                applyFilters();
            }
        });

        clearSearch?.addEventListener('click', function () {
            searchInput.value = '';
            searchInput.focus();
            applyFilters();
        });

        resetFilters?.addEventListener('click', function () {
            activeStatus = 'all';
            if (searchInput) searchInput.value = '';
            applyFilters();
            searchInput?.focus();
        });

        document.addEventListener('keydown', function (event) {
            if (!searchInput) return;
            if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) return;
            if (document.querySelector('.swal2-container')) return;

            const target = event.target;
            const tag = target && target.tagName ? target.tagName.toLowerCase() : '';
            if (['input', 'textarea', 'select'].includes(tag) || (target && target.isContentEditable)) return;

            event.preventDefault();
            searchInput.focus();
        });

        // Konfirmasi pengembalian dengan ringkasan transaksi (fallback ke confirm bawaan browser).
        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char];
        });

        function detailRow(label, value) {
            return '<div class="flex items-start justify-between gap-4 border-b border-slate-200 py-2 text-left last:border-0 dark:border-slate-700">'
                + '<span class="shrink-0 text-xs text-slate-500 dark:text-slate-400">' + escapeHtml(label) + '</span>'
                + '<span class="text-right text-xs font-medium text-slate-800 dark:text-slate-100">' + escapeHtml(value) + '</span>'
                + '</div>';
        }

        function confirmationHtml(form) {
            const overdue = form.dataset.overdue === '1';

            return '<p class="text-sm text-slate-600 dark:text-slate-300">Pastikan buku sudah diterima kembali dalam kondisi baik sebelum melanjutkan.</p>'
                + '<div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1 dark:border-slate-700 dark:bg-slate-900/40">'
                + detailRow('Buku', form.dataset.book)
                + detailRow('Peminjam', form.dataset.member)
                + detailRow('Email', form.dataset.email)
                + detailRow('Tanggal pinjam', form.dataset.loanDate)
                + detailRow('Batas kembali', form.dataset.dueDate)
                + detailRow('Status', form.dataset.statusLabel)
                + '</div>'
                + (overdue
                    ? '<p class="mt-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300">Transaksi ini sudah melewati batas pengembalian.</p>'
                    : '');
        }

        // Ikuti mode gelap Tailwind (class "dark" di <html>).
        function swalTheme() {
            const isDark = document.documentElement.classList.contains('dark');
            return isDark
                ? { background: '#1e293b', color: '#f1f5f9' }
                : { background: '#ffffff', color: '#0f172a' };
        }

        // Kunci tombol setelah dikonfirmasi agar tidak terkirim dua kali.
        function submitOnce(form) {
            if (form.dataset.submitting === 'true') return;
            form.dataset.submitting = 'true';

            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.innerHTML =
                    '<svg class="h-3.5 w-3.5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
                    '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                    '<path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                    '</svg>Memproses…';
            }

            form.submit();
        }

        function askConfirmation(form) {
            if (form.dataset.submitting === 'true') return;

            const overdue = form.dataset.overdue === '1';
            const title = 'Proses pengembalian?';
            const html = confirmationHtml(form);

            if (!window.Swal) {
                if (window.confirm(title + '\n\n' + form.dataset.member + ' — ' + form.dataset.book)) submitOnce(form);
                return;
            }

            window.Swal.fire(Object.assign({
                title: title,
                html: html,
                icon: overdue ? 'warning' : 'question',
                width: '34rem',
                showCancelButton: true,
                confirmButtonText: 'Ya, proses kembali',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-xl border border-slate-200 dark:border-slate-700',
                },
            }, swalTheme())).then(function (result) {
                if (result.isConfirmed) submitOnce(form);
            });
        }

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                askConfirmation(form);
            });
        });

        applyFilters();
    });
</script>
@endpush
