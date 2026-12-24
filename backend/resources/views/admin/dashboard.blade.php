@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $focus = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:focus-visible:ring-offset-slate-900';
    $card = 'rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800';

    // Kartu ringkasan. Setiap kartu menjadi tautan ke halaman yang relevan.
    $metricCards = [
        ['key' => 'total_judul_buku', 'label' => 'Total Judul Buku', 'hint' => 'Judul terdaftar', 'icon' => 'book', 'href' => route('admin.books'),
            'tone' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400'],
        ['key' => 'total_stok_buku', 'label' => 'Total Stok Buku', 'hint' => 'Total eksemplar', 'icon' => 'stack', 'href' => route('admin.books'),
            'tone' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400'],
        ['key' => 'total_buku_dipinjam', 'label' => 'Sedang Dipinjam', 'hint' => 'Pinjaman aktif', 'icon' => 'tray', 'href' => route('admin.loans'),
            'tone' => 'bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400'],
        ['key' => 'total_pengguna', 'label' => 'Total Pengguna', 'hint' => 'Admin & anggota', 'icon' => 'users', 'href' => route('admin.users'),
            'tone' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400'],
        ['key' => 'stok_habis', 'label' => 'Stok Habis', 'hint' => '', 'icon' => 'alert', 'href' => route('admin.books', ['status' => 'habis']),
            'tone' => 'bg-rose-50 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400'],
    ];

    $maxTopTotal = count($topBooks) > 0 ? max(array_column($topBooks, 'total')) : 1;
@endphp

<div class="mx-auto max-w-[1400px] space-y-6">

    {{-- Hero Command Center Navy --}}
    <header class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 text-white sm:p-7 dark:bg-slate-950">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0 max-w-2xl">
                <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-blue-300">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-blue-400" aria-hidden="true"></span>
                    Pusat Kendali Admin
                </p>
                <h1 class="mt-2.5 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                    Halo, {{ auth()->user()->username ?? 'Admin' }}!
                </h1>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-300">
                    Pantau koleksi, peminjaman, dan kunjungan perpustakaan dari satu layar.
                </p>
            </div>

            <div
                x-data="{
                    now: new Date(),
                    timer: null,
                    init() { this.timer = setInterval(() => { this.now = new Date(); }, 1000); },
                    destroy() { clearInterval(this.timer); }
                }"
                class="flex shrink-0 flex-col gap-0.5 rounded-xl border border-slate-800 bg-slate-800/60 px-4 py-3 sm:min-w-[15rem]"
            >
                <span
                    class="text-xs font-medium text-slate-400"
                    x-text="now.toLocaleDateString('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })"
                >{{ now()->locale('id')->translatedFormat('l, j F Y') }}</span>
                <span
                    class="text-2xl font-semibold tabular-nums tracking-tight text-white"
                    x-text="now.toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit' })"
                >--:--:--</span>
                <span class="text-[11px] text-slate-500">Waktu Indonesia Barat</span>
            </div>
        </div>
    </header>

    {{-- Kartu ringkasan --}}
    <section aria-label="Ringkasan perpustakaan" class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-5">
        @foreach ($metricCards as $metric)
            @php
                $value = (int) data_get($stats, $metric['key'], 0);
                $danger = $metric['key'] === 'stok_habis' && $value > 0;
                $hint = $metric['key'] === 'stok_habis'
                    ? ($value > 0 ? 'Perlu ditambah' : 'Stok aman')
                    : $metric['hint'];
                $hintTone = $danger ? 'text-red-600 dark:text-red-400' : 'text-slate-500 dark:text-slate-400';
            @endphp
            <a href="{{ $metric['href'] }}"
               @class([
                   $card,
                   'group flex flex-col gap-4 p-4 transition-colors hover:border-blue-300 hover:bg-blue-50/30 dark:hover:border-blue-800 dark:hover:bg-blue-950/20',
                   $focus,
                   'col-span-2 sm:col-span-1' => $loop->last,
               ])>
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $metric['tone'] }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            @switch($metric['icon'])
                                @case('book')
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                    @break
                                @case('stack')
                                    <rect x="3" y="3" width="18" height="7" rx="1" />
                                    <rect x="3" y="14" width="18" height="7" rx="1" />
                                    @break
                                @case('tray')
                                    <path d="M12 3v12" />
                                    <path d="m7 10 5 5 5-5" />
                                    <path d="M5 21h14" />
                                    @break
                                @case('users')
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    @break
                                @case('alert')
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.46 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                    @break
                            @endswitch
                        </svg>
                    </span>
                    <svg class="h-4 w-4 text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-blue-500 dark:text-slate-600 dark:group-hover:text-blue-400 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg>
                </div>

                <div class="min-w-0">
                    <p @class([
                        'text-2xl font-bold tabular-nums tracking-tight',
                        'text-red-600 dark:text-red-400' => $danger,
                        'text-slate-900 dark:text-slate-50' => ! $danger,
                    ])>{{ number_format($value, 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $metric['label'] }}</p>
                    <p class="mt-1 text-[11px] font-medium {{ $hintTone }}">{{ $hint }}</p>
                </div>
            </a>
        @endforeach
    </section>

    {{-- Grafik --}}
    <section class="grid gap-6 lg:grid-cols-2">
        {{-- Peminjaman --}}
        <div class="{{ $card }} p-4 sm:p-5"
             x-data="{
                mode: 'daily',
                totals: @js($loanTotals),
                ranges: { daily: '7 hari terakhir', weekly: '8 minggu terakhir', monthly: '12 bulan terakhir' }
             }">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12" /><path d="m7 10 5 5 5-5" /><path d="M5 21h14" /></svg>
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Peminjaman</h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" x-text="ranges[mode]">7 hari terakhir</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:border-blue-900/60 dark:bg-blue-900/30 dark:text-blue-300">
                        Total <span class="ml-1 tabular-nums" x-text="new Intl.NumberFormat('id-ID').format(totals[mode])">{{ number_format($loanTotals['daily'], 0, ',', '.') }}</span>
                    </span>

                    {{-- Kontrol segmen. Select tersembunyi tetap dipakai script grafik (charts.js). --}}
                    <div role="group" aria-label="Rentang grafik peminjaman" class="inline-flex rounded-lg bg-slate-100 p-0.5 dark:bg-slate-900">
                        @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $key => $label)
                            <button type="button"
                                    @click="mode = '{{ $key }}'; $refs.filter.value = mode; $refs.filter.dispatchEvent(new Event('change'))"
                                    :aria-pressed="mode === '{{ $key }}'"
                                    :class="mode === '{{ $key }}'
                                        ? 'bg-white text-slate-900 ring-1 ring-slate-200 dark:bg-slate-700 dark:text-slate-50 dark:ring-slate-600'
                                        : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200'"
                                    class="rounded-md px-3 py-1 text-xs font-medium transition-colors {{ $focus }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <select id="loan-filter" x-ref="filter" class="sr-only" tabindex="-1" aria-hidden="true">
                        <option value="daily" selected>Per Hari</option>
                        <option value="weekly">Per Minggu</option>
                        <option value="monthly">Per Bulan</option>
                    </select>
                </div>
            </div>

            <div class="relative mt-4 h-64 sm:h-72">
                <canvas id="loan-chart"
                        data-daily='@json($loans['daily'])'
                        data-weekly='@json($loans['weekly'])'
                        data-monthly='@json($loans['monthly'])'
                        aria-label="Grafik peminjaman" role="img"></canvas>
            </div>
        </div>

        {{-- Pengunjung --}}
        <div class="{{ $card }} p-4 sm:p-5" x-data="{ mode: 'daily', ranges: { daily: '7 hari terakhir', weekly: '8 minggu terakhir', monthly: '12 bulan terakhir' } }">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /></svg>
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Pengunjung</h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" x-text="ranges[mode]">7 hari terakhir</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div role="group" aria-label="Rentang grafik pengunjung" class="inline-flex rounded-lg bg-slate-100 p-0.5 dark:bg-slate-900">
                        @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $key => $label)
                            <button type="button"
                                    @click="mode = '{{ $key }}'; $refs.filter.value = mode; $refs.filter.dispatchEvent(new Event('change'))"
                                    :aria-pressed="mode === '{{ $key }}'"
                                    :class="mode === '{{ $key }}'
                                        ? 'bg-white text-slate-900 ring-1 ring-slate-200 dark:bg-slate-700 dark:text-slate-50 dark:ring-slate-600'
                                        : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200'"
                                    class="rounded-md px-3 py-1 text-xs font-medium transition-colors {{ $focus }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <select id="visitor-filter" x-ref="filter" class="sr-only" tabindex="-1" aria-hidden="true">
                        <option value="daily" selected>Per Hari</option>
                        <option value="weekly">Per Minggu</option>
                        <option value="monthly">Per Bulan</option>
                    </select>
                </div>
            </div>
            <div class="relative mt-4 h-64 sm:h-72">
                <canvas
                    id="visitor-chart"
                    data-daily='@json($visitors['daily'])'
                    data-weekly='@json($visitors['weekly'])'
                    data-monthly='@json($visitors['monthly'])'
                    aria-label="Grafik pengunjung"
                    role="img"
                ></canvas>
            </div>
        </div>
    </section>

    {{-- Buku Terpopuler & Aktivitas Pengguna --}}
    @php
        $activityAvatarTones = [
            'bg-blue-600 text-white',
            'bg-indigo-600 text-white',
            'bg-violet-600 text-white',
            'bg-sky-600 text-white',
        ];
    @endphp

    <section class="grid gap-5 lg:grid-cols-5">
        {{-- Buku Terpopuler --}}
        <div class="{{ $card }} flex flex-col overflow-hidden lg:col-span-3" aria-labelledby="top-books-heading">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-4 py-3.5 sm:px-5">
                <div>
                    <h2 id="top-books-heading" class="text-base font-semibold text-slate-900 dark:text-slate-50">Buku Terpopuler</h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">Judul yang paling sering dipinjam.</p>
                </div>
                <a href="{{ route('admin.books') }}" class="inline-flex items-center gap-1 rounded-md text-xs font-medium text-blue-600 transition-colors hover:text-blue-700 hover:underline dark:text-blue-400 {{ $focus }}">
                    Kelola Buku
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </a>
            </div>

            @if (count($topBooks) > 0)
                <ol class="divide-y divide-border/70">
                    @foreach ($topBooks as $index => $book)
                        @php $percent = max(4, (int) round(($book['total'] / $maxTopTotal) * 100)); @endphp
                        <li class="flex items-center gap-3 px-4 py-2.5 transition-colors hover:bg-slate-50 dark:hover:bg-slate-700/30 sm:px-5">
                            <span @class([
                                'flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[11px] font-bold tabular-nums',
                                'bg-blue-600 text-white' => $index === 0,
                                'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-200' => $index !== 0,
                            ]) aria-hidden="true">{{ $index + 1 }}</span>

                            <div class="relative h-14 w-10 shrink-0 overflow-hidden rounded-md border border-slate-200 bg-slate-100 dark:border-slate-700 dark:bg-slate-700">
                                <span class="absolute inset-0 flex items-center justify-center text-slate-400 dark:text-slate-500" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" /><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" /></svg>
                                </span>
                                @if (! empty($book['cover']))
                                    <img src="{{ $book['cover'] }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-50">{{ $book['title'] }}</p>
                                        <p class="mt-0.5 truncate text-xs text-muted-foreground">{{ filled($book['author'] ?? null) ? $book['author'] : 'Penulis tidak diketahui' }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-blue-700 dark:border-blue-900/60 dark:bg-blue-900/30 dark:text-blue-300">
                                        {{ number_format($book['total'], 0, ',', '.') }}&times; dipinjam
                                    </span>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-700" aria-hidden="true">
                                    <div class="h-full rounded-full bg-blue-600" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @else
                <div class="flex flex-1 flex-col items-center justify-center gap-2 px-6 py-10 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-300">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" /><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" /></svg>
                    </span>
                    <p class="text-sm font-medium text-slate-900 dark:text-slate-50">Belum ada buku yang dipinjam</p>
                    <p class="text-xs text-muted-foreground">Data akan muncul setelah anggota mulai meminjam buku.</p>
                </div>
            @endif
        </div>

        {{-- Aktivitas Pengguna (live) --}}
        <div class="{{ $card }} flex flex-col overflow-hidden lg:col-span-2" aria-labelledby="activities-heading">
            <div class="flex items-center justify-between gap-3 border-b border-border px-4 py-3.5 sm:px-5">
                <div>
                    <h2 id="activities-heading" class="text-base font-semibold text-slate-900 dark:text-slate-50">Aktivitas Pengguna</h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">Pembaruan terbaru secara otomatis.</p>
                </div>
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-900/30 dark:text-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    Live
                </span>
            </div>

            <div class="relative max-h-[22rem] flex-1 overflow-y-auto px-4 py-2 sm:px-5">
                <span id="activities-line"
                      class="pointer-events-none absolute bottom-[34px] left-8 top-[34px] w-px -translate-x-1/2 bg-slate-200 dark:bg-slate-700 sm:left-9 {{ count($activities) > 0 ? '' : 'hidden' }}"
                      aria-hidden="true"></span>
                <ul id="activities"
                    data-url="{{ route('admin.dashboard.activities') }}">
                    @forelse ($activities as $activity)
                        @php
                            $activityName = $activity['user'] ?? 'Pengguna';
                            $activityInitial = mb_strtoupper(mb_substr($activityName, 0, 1));
                            $activityTone = $activityAvatarTones[array_sum(array_map('mb_ord', mb_str_split($activityName))) % count($activityAvatarTones)];
                        @endphp
                        <li class="relative flex items-start gap-3 py-2.5">
                            <x-user-avatar :name="$activityName" :photo="$activity['photo'] ?? null" size="h-8 w-8" text="text-xs" :tone="$activityTone" class="relative z-10" />
                            <div class="min-w-0 flex-1">
                                <p class="text-sm leading-snug text-slate-700 dark:text-slate-200">
                                    <span class="font-semibold text-slate-900 dark:text-slate-50">{{ $activityName }}</span>
                                    {{ $activity['description'] }}
                                </p>
                                <p class="mt-0.5 text-xs text-muted-foreground">{{ $activity['time'] }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="py-8 text-center text-sm text-muted-foreground">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
