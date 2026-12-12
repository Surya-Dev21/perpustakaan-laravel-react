@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $focus = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40';
    $card = 'rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800';

    // Kartu ringkasan. Setiap kartu menjadi tautan ke halaman yang relevan.
    $metricCards = [
        ['key' => 'total_judul_buku', 'label' => 'Total Judul Buku', 'icon' => 'book', 'href' => route('admin.books'),
            'tone' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400'],
        ['key' => 'total_stok_buku', 'label' => 'Total Stok Buku', 'icon' => 'stack', 'href' => route('admin.books'),
            'tone' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400'],
        ['key' => 'total_buku_dipinjam', 'label' => 'Sedang Dipinjam', 'icon' => 'tray', 'href' => route('admin.loans'),
            'tone' => 'bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400'],
        ['key' => 'total_pengguna', 'label' => 'Total Pengguna', 'icon' => 'users', 'href' => route('admin.users'),
            'tone' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400'],
        ['key' => 'stok_habis', 'label' => 'Stok Habis', 'icon' => 'alert', 'href' => route('admin.books', ['status' => 'habis']),
            'tone' => 'bg-rose-50 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400'],
    ];
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    {{-- Sapaan + jam real-time + aksi cepat --}}
    <header>
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50 sm:text-3xl">
                Halo, {{ auth()->user()->username ?? 'Admin' }}!
            </h1>
            <p x-data="{
                    now: new Date(),
                    timer: null,
                    init() { this.timer = setInterval(() => { this.now = new Date(); }, 1000); },
                    destroy() { clearInterval(this.timer); }
                 }"
               class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                <span x-text="now.toLocaleDateString('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })">Memuat waktu...</span>
                <span class="mx-1 text-slate-300 dark:text-slate-600" aria-hidden="true">·</span>
                <span class="font-medium tabular-nums text-slate-700 dark:text-slate-200" x-text="now.toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit' })"></span>
            </p>
        </div>
    </header>

    {{-- Kartu ringkasan --}}
    <section aria-label="Ringkasan" class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-5">
        @foreach ($metricCards as $metric)
            @php
                $value = (int) data_get($stats, $metric['key'], 0);
                $danger = $metric['key'] === 'stok_habis' && $value > 0;
            @endphp
            <a href="{{ $metric['href'] }}"
               @class([
                   $card,
                   'group flex flex-col gap-4 p-4 transition-colors hover:border-slate-300 hover:bg-slate-50/60 dark:hover:border-slate-600 dark:hover:bg-slate-700/30',
                   $focus,
                   'col-span-2 sm:col-span-1' => $loop->last,
               ])>
                <div class="flex items-center justify-between">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $metric['tone'] }}">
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
                    <svg class="h-4 w-4 text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-slate-500 dark:text-slate-600 dark:group-hover:text-slate-300 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg>
                </div>

                <div class="min-w-0">
                    <p @class([
                        'text-2xl font-bold tabular-nums tracking-tight',
                        'text-red-600 dark:text-red-400' => $danger,
                        'text-slate-900 dark:text-slate-50' => ! $danger,
                    ])>{{ number_format($value, 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-xs font-medium leading-snug text-slate-500 dark:text-slate-400">{{ $metric['label'] }}</p>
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
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Peminjaman</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" x-text="ranges[mode]">7 hari terakhir</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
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
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Pengunjung</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400" x-text="ranges[mode]">7 hari terakhir</p>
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
</div>
@endsection