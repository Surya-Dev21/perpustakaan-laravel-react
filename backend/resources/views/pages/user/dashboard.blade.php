@extends('layouts.user')

@section('title', 'Beranda')

@section('navbar-heading')
    <div class="min-w-0">
        <h1 class="truncate text-base font-semibold sm:text-lg">
            Halo, {{ $user->username }}!
            <span aria-hidden="true"></span>
        </h1>
        <p class="truncate text-[11px] text-muted-foreground sm:text-xs">
            {{ now()->locale('id')->translatedFormat('l, j F Y') }} &bull; PustakaNusa
        </p>
    </div>
@endsection

@section('content')
@php
    $nearestDays = $nearestLoan['hari'] ?? null;
    $nearestLabel = match (true) {
        $nearestLoan === null => 'Tidak Ada',
        $nearestDays < 0 => 'Terlambat '.abs($nearestDays).' Hari',
        $nearestDays === 0 => 'Jatuh Tempo Hari Ini',
        default => $nearestDays.' Hari Lagi',
    };
    $nearestBadgeTone = match (true) {
        $nearestLoan === null => 'bg-muted text-muted-foreground',
        $nearestDays < 0 => 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300',
        $nearestDays <= 2 => 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
        default => 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
    };
    $overdueCount = $overdueLoans->count();
@endphp

<div class="mx-auto max-w-[1500px] space-y-5">
    <div class="flex justify-end">
        <a href="{{ route('katalog') }}" class="btn bg-blue-600 text-white hover:bg-blue-700" aria-label="Pinjam buku baru">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            <span>Pinjam Buku Baru</span>
        </a>
    </div>

    {{-- Ringkasan --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan perpustakaan">
        {{-- Buku dipinjam --}}
        <article class="dash-reveal flex h-full flex-col rounded-xl border border-border bg-card p-5 text-card-foreground" style="animation-delay: 0ms">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                        <path d="M12 6.5v13" />
                    </svg>
                </span>
                <p class="text-sm font-medium text-muted-foreground">Buku Dipinjam</p>
            </div>

            <p class="mt-3 text-2xl font-bold tracking-tight">
                {{ $activeCount }}
                <span class="text-base font-medium text-muted-foreground">/ {{ $maxLoans }} Buku</span>
            </p>

            <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-muted" role="progressbar" aria-valuenow="{{ $activeCount }}" aria-valuemin="0" aria-valuemax="{{ $maxLoans }}" aria-label="Kuota pinjaman terpakai">
                <div class="h-full rounded-full bg-blue-600" style="width: {{ $maxLoans > 0 ? min(100, round(($activeCount / $maxLoans) * 100)) : 0 }}%"></div>
            </div>

            <p class="mt-2 text-xs text-muted-foreground">Sisa kuota pinjam: {{ $remainingQuota }} buku</p>
        </article>

        {{-- Tenggat terdekat --}}
        <article class="dash-reveal flex h-full flex-col rounded-xl border border-border bg-card p-5 text-card-foreground" style="animation-delay: 50ms">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 11h18" />
                    </svg>
                </span>
                <p class="text-sm font-medium text-muted-foreground">Tenggat Terdekat</p>
            </div>

            <p class="mt-3 text-2xl font-bold tracking-tight {{ $nearestLoan && $nearestDays < 0 ? 'text-red-600 dark:text-red-400' : '' }}">{{ $nearestLabel }}</p>

            @if ($nearestLoan)
                <span class="mt-2 inline-flex w-fit items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $nearestBadgeTone }}">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    {{ $nearestLoan['batas_peminjaman'] }}
                </span>
                <p class="mt-2 truncate text-xs text-muted-foreground" title="{{ $nearestLoan['judul'] }}">Buku: {{ $nearestLoan['judul'] }}</p>
            @else
                <p class="mt-2 text-xs text-muted-foreground">Belum ada pinjaman aktif.</p>
            @endif
        </article>

        {{-- Buku dikembalikan --}}
        <article class="dash-reveal flex h-full flex-col rounded-xl border border-border bg-card p-5 text-card-foreground" style="animation-delay: 100ms">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                    </svg>
                </span>
                <p class="text-sm font-medium text-muted-foreground">Buku Dikembalikan</p>
            </div>

            <p class="mt-3 text-2xl font-bold tracking-tight">{{ $returnedCount }} <span class="text-base font-medium text-muted-foreground">Buku</span></p>

            <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-muted" role="progressbar" aria-valuenow="{{ $returnedPercent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase buku yang sudah dikembalikan">
                <div class="h-full rounded-full bg-blue-600" style="width: {{ $returnedPercent }}%"></div>
            </div>

            <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs text-muted-foreground">Dari {{ $totalLoans }} total peminjaman</p>
                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">{{ $returnedPercent }}% Dikembalikan</span>
            </div>
        </article>

        {{-- Keterlambatan --}}
        <article class="dash-reveal flex h-full flex-col rounded-xl border border-border bg-card p-5 text-card-foreground" style="animation-delay: 150ms">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <path d="M3 10h18M7 15h4" />
                    </svg>
                </span>
                <p class="text-sm font-medium text-muted-foreground">Keterlambatan</p>
            </div>

            <p class="mt-3 text-2xl font-bold tracking-tight {{ $overdueCount > 0 ? 'text-red-600 dark:text-red-400' : '' }}">{{ $overdueCount }} <span class="text-base font-medium text-muted-foreground">Buku</span></p>

            @if ($overdueCount > 0)
                <p class="mt-2 flex items-start gap-1.5 rounded-lg bg-amber-50 px-2.5 py-1.5 text-[11px] font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                        <path d="M12 9v4M12 17h.01" />
                    </svg>
                    <span class="line-clamp-2">{{ $overdueCount }} buku terlambat ({{ $overdueLoans->first()['judul'] }})</span>
                </p>
            @else
                <span class="mt-2 inline-flex w-fit items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                    Tidak ada keterlambatan
                </span>
            @endif

            <a href="{{ route('dipinjam') }}" class="btn-outline btn-sm mt-auto w-full">Lihat Pinjaman</a>
        </article>
    </section>

    {{-- Pinjaman aktif + pengingat --}}
    <section class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
        <article class="flex h-full flex-col rounded-xl border border-border bg-card p-5 text-card-foreground" aria-labelledby="pinjaman-aktif-heading">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                            <path d="M12 6.5v13" />
                        </svg>
                    </span>
                    <h2 id="pinjaman-aktif-heading" class="text-lg font-semibold">Pinjaman Aktif</h2>
                </div>

                @if ($activeCount > 0)
                    <a href="{{ route('dipinjam') }}" class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400">Lihat semua ({{ $activeCount }})</a>
                @endif
            </div>

            @if ($nearestLoan)
                <div class="mt-4 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('buku.detail', $nearestLoan['buku_id']) }}" class="relative mx-auto block h-36 w-24 shrink-0 overflow-hidden rounded-lg border border-border bg-muted/40 sm:mx-0" aria-label="Lihat detail {{ $nearestLoan['judul'] }}">
                        <span class="absolute inset-0 flex items-center justify-center text-muted-foreground">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                <path d="M6 6h10" />
                            </svg>
                        </span>
                        @if ($nearestLoan['cover_url'])
                            <img src="{{ $nearestLoan['cover_url'] }}" alt="Sampul {{ $nearestLoan['judul'] }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-contain p-2">
                        @endif
                    </a>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="line-clamp-2 text-base font-semibold">{{ $nearestLoan['judul'] }}</h3>
                                <p class="mt-0.5 truncate text-xs text-muted-foreground">{{ $nearestLoan['penulis'] }} &bull; {{ $nearestLoan['kategori'] }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $nearestLoan['terlambat'] ? 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300' : 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300' }}">
                                {{ $nearestLoan['terlambat'] ? 'Terlambat '.abs($nearestLoan['hari']).' hari' : ($nearestLoan['hari'] === 0 ? 'Jatuh tempo hari ini' : $nearestLoan['hari'].' hari lagi') }}
                            </span>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-muted-foreground">Masa pinjam</span>
                                <span class="font-semibold {{ $nearestLoan['terlambat'] ? 'text-red-600 dark:text-red-400' : 'text-blue-600 dark:text-blue-400' }}">{{ $nearestLoan['progress'] }}%</span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-muted" role="progressbar" aria-valuenow="{{ $nearestLoan['progress'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Masa pinjam terpakai">
                                <div class="h-full rounded-full {{ $nearestLoan['terlambat'] ? 'bg-red-500' : 'bg-blue-600' }}" style="width: {{ $nearestLoan['progress'] }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-muted-foreground">Dipinjam {{ $nearestLoan['tgl_peminjaman'] }} &bull; Batas {{ $nearestLoan['batas_peminjaman'] }}</p>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('buku.detail', $nearestLoan['buku_id']) }}" class="btn btn-sm bg-blue-600 text-white hover:bg-blue-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                    <path d="M6 6h10" />
                                </svg>
                                Lihat Detail
                            </a>
                            <a href="{{ route('dipinjam') }}" class="btn-outline btn-sm">Semua Pinjaman</a>
                        </div>
                    </div>
                </div>

                @if ($activeLoans->count() > 1)
                    <div class="mt-4 border-t border-border pt-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">Pinjaman Lainnya</p>
                        <ul class="mt-2 space-y-2">
                            @foreach ($activeLoans->slice(1)->take(2) as $loan)
                                <li class="flex items-center gap-2 text-sm">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $loan['terlambat'] ? 'bg-red-500' : 'bg-blue-500' }}" aria-hidden="true"></span>
                                    <a href="{{ route('buku.detail', $loan['buku_id']) }}" class="min-w-0 flex-1 truncate transition-colors hover:text-blue-600 dark:hover:text-blue-400">{{ $loan['judul'] }}</a>
                                    <span class="shrink-0 text-xs {{ $loan['terlambat'] ? 'font-medium text-red-600 dark:text-red-400' : 'text-muted-foreground' }}">
                                        {{ $loan['terlambat'] ? 'Terlambat '.abs($loan['hari']).' hari' : ($loan['hari'] === 0 ? 'Hari ini' : $loan['batas_peminjaman']) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-border pt-3 text-xs text-muted-foreground">
                    <span>Kuota pinjam: {{ $activeCount }}/{{ $maxLoans }} terpakai</span>
                    <a href="{{ route('katalog') }}" class="font-medium text-blue-600 hover:underline dark:text-blue-400">Tambah buku</a>
                </div>
            @else
                <div class="flex flex-1 flex-col items-center justify-center gap-3 py-8 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                            <path d="M12 6.5v13" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold">Belum ada pinjaman aktif</p>
                        <p class="mt-0.5 text-xs text-muted-foreground">Temukan buku menarik di katalog dan mulai pinjam.</p>
                    </div>
                    <a href="{{ route('katalog') }}" class="btn btn-sm bg-blue-600 text-white hover:bg-blue-700">Jelajahi Katalog</a>
                </div>
            @endif
        </article>

        <article id="pengingat" class="flex h-full scroll-mt-24 flex-col rounded-xl border border-border bg-card p-5 text-card-foreground" aria-labelledby="pengingat-heading">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                    </span>
                    <h2 id="pengingat-heading" class="text-lg font-semibold">Pengingat &amp; Notifikasi</h2>
                </div>

                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer text-xs font-medium text-blue-600 hover:underline dark:text-blue-400">Tandai dibaca</button>
                    </form>
                @endif
            </div>

            @if ($reminders->isNotEmpty())
                <div class="mt-3 flex-1 space-y-2">
                    @foreach ($reminders as $reminder)
                        @php
                            $tone = match ($reminder['level']) {
                                'danger' => [
                                    'box' => 'border-red-200 bg-red-50/70 dark:border-red-900/50 dark:bg-red-950/20',
                                    'icon' => 'bg-white/80 text-red-600 dark:bg-slate-900/50 dark:text-red-400',
                                    'text' => 'text-red-800 dark:text-red-200',
                                ],
                                'warning' => [
                                    'box' => 'border-amber-200 bg-amber-50/70 dark:border-amber-900/50 dark:bg-amber-950/20',
                                    'icon' => 'bg-white/80 text-amber-600 dark:bg-slate-900/50 dark:text-amber-300',
                                    'text' => 'text-amber-800 dark:text-amber-200',
                                ],
                                default => [
                                    'box' => 'border-blue-200 bg-blue-50/70 dark:border-blue-900/50 dark:bg-blue-950/20',
                                    'icon' => 'bg-white/80 text-blue-600 dark:bg-slate-900/50 dark:text-blue-300',
                                    'text' => 'text-blue-800 dark:text-blue-200',
                                ],
                            };
                        @endphp

                        <div class="flex items-center gap-3 rounded-lg border px-3 py-2.5 {{ $tone['box'] }}">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $tone['icon'] }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                <p class="line-clamp-2 text-sm font-medium {{ $tone['text'] }}">{{ $reminder['message'] }}</p>
                                <p class="mt-0.5 text-xs text-muted-foreground">{{ $reminder['meta'] }}</p>
                            </div>

                            @if ($reminder['url'])
                                <a href="{{ $reminder['url'] }}" class="shrink-0 rounded-md border border-border bg-card px-2.5 py-1 text-xs font-medium text-foreground transition-colors hover:bg-muted">{{ $reminder['action'] }}</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-1 flex-col items-center justify-center gap-2 py-8 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="m8.5 12 2.5 2.5 4.5-5" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold">Tidak ada pengingat</p>
                        <p class="mt-0.5 text-xs text-muted-foreground">Semua pinjaman dalam kondisi aman.</p>
                    </div>
                </div>
            @endif

            @if ($reminders->isNotEmpty())
                <a href="{{ route('dipinjam') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:underline dark:text-blue-400">
                    Lihat semua pinjaman
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </a>
            @endif
        </article>
    </section>

    {{-- Rekomendasi buku --}}
    <section aria-labelledby="rekomendasi-heading">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="rekomendasi-heading" class="text-lg font-semibold">Rekomendasi Buku</h2>
                <p class="mt-0.5 text-xs text-muted-foreground">Pilihan buku terbaru yang siap dipinjam.</p>
            </div>
            <a href="{{ route('katalog') }}" class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-400">Lihat katalog</a>
        </div>

        @if ($categories->isNotEmpty())
            <div class="mt-3 flex flex-wrap gap-2" role="navigation" aria-label="Filter kategori rekomendasi">
                <a href="{{ route('beranda') }}" class="filter-chip" @if ($selectedCategory === 0) aria-current="page" @endif>Semua</a>
                @foreach ($categories->take(6) as $category)
                    <a href="{{ route('beranda', ['kategori' => $category->id]) }}" class="filter-chip" @if ($selectedCategory === $category->id) aria-current="page" @endif>{{ $category->nama_kategori }}</a>
                @endforeach
            </div>
        @endif

        @if ($recommendedBooks->isNotEmpty())
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($recommendedBooks as $book)
                    <article class="flex gap-3 rounded-xl border border-border bg-card p-3 text-card-foreground">
                        <a href="{{ route('buku.detail', $book['id']) }}" class="relative block h-32 w-20 shrink-0 overflow-hidden rounded-lg border border-border bg-muted/40" aria-label="Lihat detail {{ $book['judul'] }}">
                            <span class="absolute inset-0 flex items-center justify-center text-muted-foreground">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                    <path d="M6 6h10" />
                                </svg>
                            </span>
                            @if ($book['cover_url'])
                                <img src="{{ $book['cover_url'] }}" alt="Sampul {{ $book['judul'] }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-contain p-1.5">
                            @endif
                        </a>

                        <div class="flex min-w-0 flex-1 flex-col">
                            <a href="{{ route('buku.detail', $book['id']) }}" class="line-clamp-2 text-sm font-semibold leading-snug transition-colors hover:text-blue-600 dark:hover:text-blue-400">{{ $book['judul'] }}</a>
                            <p class="mt-0.5 truncate text-xs text-muted-foreground">{{ $book['penulis'] }}</p>

                            <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                @if ($book['sudah_dipinjam'])
                                    <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">Sedang Dipinjam</span>
                                    @if ($book['batas_peminjaman'])
                                        <span class="text-[11px] text-muted-foreground">Tenggat {{ $book['batas_peminjaman'] }}</span>
                                    @endif
                                @elseif ($book['stok_tersedia'] > 0)
                                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">Tersedia</span>
                                @else
                                    <span class="rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700 dark:bg-red-900/30 dark:text-red-300">Stok Habis</span>
                                @endif
                            </div>

                            <div class="mt-auto pt-3">
                                @if ($book['sudah_dipinjam'])
                                    <a href="{{ route('dipinjam') }}" class="btn-outline btn-sm w-full">Lihat Pinjaman</a>
                                @elseif ($book['stok_tersedia'] > 0)
                                    <form method="POST" action="{{ route('buku.borrow', $book['id']) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm w-full bg-blue-600 text-white hover:bg-blue-700">Pinjam Buku</button>
                                    </form>
                                @else
                                    <button type="button" disabled class="btn-outline btn-sm w-full">Stok Habis</button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-4 rounded-xl border border-dashed border-border bg-card px-6 py-10 text-center">
                <p class="text-sm font-medium">Belum ada buku untuk kategori ini.</p>
                <p class="mt-1 text-xs text-muted-foreground">Coba pilih kategori lain atau jelajahi seluruh katalog.</p>
                <a href="{{ route('katalog') }}" class="btn btn-sm mt-4 bg-blue-600 text-white hover:bg-blue-700">Lihat Katalog</a>
            </div>
        @endif
    </section>
</div>
@endsection
