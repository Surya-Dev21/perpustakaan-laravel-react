@extends('layouts.user')

@section('title', 'Detail Buku')

@section('content')
@php
    $coverSrc = $buku->coverUrl('L');
    $kategoriNama = $buku->kategori?->nama_kategori ?? 'Tanpa kategori';
    $todayLabel = $today->copy()->locale('id')->translatedFormat('d M Y');
    $minLabel = $today->copy()->addDay()->locale('id')->translatedFormat('d M Y');
    $maxLabel = $today->copy()->addDays(14)->locale('id')->translatedFormat('d M Y');
    $defaultReturnLabel = $today->copy()->addDays(7)->locale('id')->translatedFormat('D, d M Y');
    $initialReturnDate = old('batas_peminjaman', $defaultReturnDate);
    $focusRing = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600';
@endphp

<div class="mx-auto max-w-6xl space-y-6 sm:space-y-8">
    {{-- Breadcrumb & navigasi kembali --}}
    <nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Breadcrumb">
        <ol class="flex min-w-0 max-w-full items-center gap-1.5 text-sm text-muted-foreground">
            <li>
                <a href="{{ route('katalog') }}" class="inline-flex cursor-pointer items-center rounded-md px-1 py-0.5 transition-colors hover:text-blue-600 dark:hover:text-blue-400 {{ $focusRing }}">
                    Katalog Buku
                </a>
            </li>
            <li aria-hidden="true">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6" /></svg>
            </li>
            <li class="min-w-0">
                @if ($buku->kategori_id)
                    <a href="{{ route('katalog', ['kategori' => $buku->kategori_id]) }}" class="inline-flex cursor-pointer items-center rounded-md px-1 py-0.5 transition-colors hover:text-blue-600 dark:hover:text-blue-400 {{ $focusRing }}">
                        {{ $kategoriNama }}
                    </a>
                @else
                    <span class="px-1 py-0.5">{{ $kategoriNama }}</span>
                @endif
            </li>
            <li aria-hidden="true">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6" /></svg>
            </li>
            <li class="min-w-0" aria-current="page">
                <span class="inline-block max-w-full truncate px-1 py-0.5 align-bottom font-medium text-foreground sm:max-w-xs">{{ $buku->judul }}</span>
            </li>
        </ol>

        <a href="{{ route('katalog') }}" class="btn-primary h-10 shrink-0 gap-1.5 px-3 text-sm {{ $focusRing }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 19-7-7 7-7" />
                <path d="M19 12H5" />
            </svg>
            Kembali ke katalog
        </a>
    </nav>

    {{-- Tata letak utama: 1 kolom di mobile, 2 kolom di desktop --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom kiri: sampul & status cepat --}}
        <div class="lg:sticky lg:top-24 lg:col-span-4 lg:self-start">
            <section class="rounded-2xl border border-border bg-card p-4 text-card-foreground sm:p-6" aria-labelledby="sampul-buku-heading">
                <h2 id="sampul-buku-heading" class="sr-only">Sampul buku {{ $buku->judul }}</h2>

                <div class="group relative mx-auto aspect-[3/4] w-full max-w-[180px] overflow-hidden rounded-xl bg-muted sm:max-w-[240px]">
                    <span class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-4 text-center text-xs text-muted-foreground">
                        <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                            <path d="M6 6h10" />
                        </svg>
                        Sampul tidak tersedia
                    </span>

                    @if ($coverSrc)
                        <img src="{{ $coverSrc }}"
                             alt="Sampul {{ $buku->judul }}"
                             loading="lazy"
                             onerror="this.remove()"
                             class="absolute inset-0 h-full w-full object-contain p-2 transition-transform duration-300 group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100">
                    @endif
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                    @if ($buku->stok_tersedia > 0)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/70 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:border-emerald-800/60 dark:bg-emerald-900/30 dark:text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400" aria-hidden="true"></span>
                            Tersedia {{ $buku->stok_tersedia }} dari {{ $buku->stok }} stok
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200/70 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 dark:border-red-800/60 dark:bg-red-900/30 dark:text-red-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-500 dark:bg-red-400" aria-hidden="true"></span>
                            Stok habis
                        </span>
                    @endif

                    <span class="badge-secondary max-w-full truncate">{{ $kategoriNama }}</span>

                    @if ($buku->tahun_terbit)
                        <span class="inline-flex items-center rounded-full border border-border bg-muted/40 px-2.5 py-1 text-xs font-medium text-muted-foreground">
                            Tahun {{ $buku->tahun_terbit }}
                        </span>
                    @endif
                </div>

                <p class="mt-4 text-center text-xs text-muted-foreground">
                    Peminjaman maksimal 14 hari. Tanggal mulai selalu tercatat hari ini.
                </p>

                {{-- Pintasan ke form pinjam (ponsel & tablet) --}}
                @if (! $sudahDipinjam && $buku->stok_tersedia > 0)
                    <a href="#pinjam-heading" class="btn mt-4 w-full bg-primary text-primary-foreground hover:bg-primary/90 lg:hidden {{ $focusRing }}">Pinjam buku ini</a>
                @endif
            </section>
        </div>

        {{-- Kolom kanan: detail buku & panel peminjaman interaktif --}}
        <div class="min-w-0 space-y-6 lg:col-span-8">
            <section
                class="rounded-2xl border border-border bg-card p-4 text-card-foreground sm:p-6"
                aria-labelledby="judul-buku-heading"
                x-data="{ tab: 'sinopsis' }"
            >
                <header>
                    <h1 id="judul-buku-heading" class="break-words text-2xl font-semibold tracking-tight text-foreground sm:text-3xl">{{ $buku->judul }}</h1>
                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted-foreground">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            Oleh <strong class="font-medium text-foreground">{{ $buku->penulis ?: 'Penulis tidak diketahui' }}</strong>
                        </span>
                        @if ($buku->penerbit)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                    <path d="M6 6h10" />
                                </svg>
                                {{ $buku->penerbit }}
                            </span>
                        @endif
                    </div>
                </header>

                {{-- Tab interaktif --}}
                <div class="mt-6 flex gap-4 border-b border-border sm:gap-6" role="tablist" aria-label="Informasi buku">
                    <button
                        type="button"
                        id="tab-sinopsis"
                        role="tab"
                        aria-controls="panel-sinopsis"
                        :aria-selected="tab === 'sinopsis' ? 'true' : 'false'"
                        :tabindex="tab === 'sinopsis' ? 0 : -1"
                        x-ref="tabSinopsis"
                        x-on:click="tab = 'sinopsis'"
                        x-on:keydown.arrow-right.prevent="tab = 'bibliografi'; $nextTick(() => $refs.tabBibliografi.focus())"
                        x-on:keydown.arrow-left.prevent="tab = 'bibliografi'; $nextTick(() => $refs.tabBibliografi.focus())"
                        :class="tab === 'sinopsis'
                            ? 'border-blue-600 text-foreground'
                            : 'border-transparent text-muted-foreground hover:text-foreground'"
                        class="-mb-px inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 border-b-2 px-1 py-2 text-sm font-medium transition-colors motion-reduce:transition-none {{ $focusRing }}"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                            <path d="M8 7h8M8 11h8M8 15h5" />
                        </svg>
                        Sinopsis
                    </button>
                    <button
                        type="button"
                        id="tab-bibliografi"
                        role="tab"
                        aria-controls="panel-bibliografi"
                        :aria-selected="tab === 'bibliografi' ? 'true' : 'false'"
                        :tabindex="tab === 'bibliografi' ? 0 : -1"
                        x-ref="tabBibliografi"
                        x-on:click="tab = 'bibliografi'"
                        x-on:keydown.arrow-right.prevent="tab = 'sinopsis'; $nextTick(() => $refs.tabSinopsis.focus())"
                        x-on:keydown.arrow-left.prevent="tab = 'sinopsis'; $nextTick(() => $refs.tabSinopsis.focus())"
                        :class="tab === 'bibliografi'
                            ? 'border-blue-600 text-foreground'
                            : 'border-transparent text-muted-foreground hover:text-foreground'"
                        class="-mb-px inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 border-b-2 px-1 py-2 text-sm font-medium transition-colors motion-reduce:transition-none {{ $focusRing }}"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Detail bibliografi
                    </button>
                </div>

                <div id="panel-sinopsis" role="tabpanel" aria-labelledby="tab-sinopsis" tabindex="0" x-show="tab === 'sinopsis'" x-transition:enter="transition-opacity duration-200 motion-reduce:transition-none" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="mt-5 rounded-xl {{ $focusRing }}">
                    <h2 class="sr-only">Sinopsis</h2>
                    <p class="max-w-prose whitespace-pre-line break-words text-sm leading-7 text-muted-foreground">{{ $buku->deskripsi ?: 'Belum ada deskripsi untuk buku ini.' }}</p>
                </div>

                <div id="panel-bibliografi" role="tabpanel" aria-labelledby="tab-bibliografi" tabindex="0" x-show="tab === 'bibliografi'" x-cloak x-transition:enter="transition-opacity duration-200 motion-reduce:transition-none" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="mt-5 rounded-xl {{ $focusRing }}">
                    <h2 class="sr-only">Detail bibliografi</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 sm:gap-x-8">
                        <div class="border-b border-border py-3">
                            <dt class="text-xs text-muted-foreground">Penulis</dt>
                            <dd class="mt-1 break-words text-sm font-medium text-foreground">{{ $buku->penulis ?: '-' }}</dd>
                        </div>
                        <div class="border-b border-border py-3">
                            <dt class="text-xs text-muted-foreground">Penerbit</dt>
                            <dd class="mt-1 break-words text-sm font-medium text-foreground">{{ $buku->penerbit ?: '-' }}</dd>
                        </div>
                        <div class="border-b border-border py-3">
                            <dt class="text-xs text-muted-foreground">Tahun terbit</dt>
                            <dd class="mt-1 text-sm font-medium tabular-nums text-foreground">{{ $buku->tahun_terbit ?: '-' }}</dd>
                        </div>
                        <div class="border-b border-border py-3">
                            <dt class="text-xs text-muted-foreground">Kategori</dt>
                            <dd class="mt-1 break-words text-sm font-medium text-foreground">{{ $kategoriNama }}</dd>
                        </div>
                        <div class="border-b border-border py-3">
                            <dt class="text-xs text-muted-foreground">ISBN</dt>
                            <dd class="mt-1 break-all text-sm font-medium tabular-nums text-foreground">{{ $buku->isbn ?: '-' }}</dd>
                        </div>
                        <div class="border-b border-border py-3">
                            <dt class="text-xs text-muted-foreground">Total stok</dt>
                            <dd class="mt-1 text-sm font-medium tabular-nums text-foreground">{{ $buku->stok }} buku</dd>
                        </div>
                    </dl>
                </div>
            </section>

            {{-- Panel peminjaman --}}
            <section class="rounded-2xl border border-border bg-card p-4 text-card-foreground sm:p-6" aria-labelledby="pinjam-heading">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-muted text-muted-foreground">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M16 3v4M8 3v4M3 11h18" />
                        </svg>
                    </span>
                    <div>
                        <h2 id="pinjam-heading" class="scroll-mt-24 text-lg font-semibold tracking-tight">Peminjaman</h2>
                        <p class="mt-0.5 text-sm text-muted-foreground">Tentukan tanggal pengembalian buku sebelum meminjam.</p>
                    </div>
                </div>

                <div class="mt-5">
                    @if ($sudahDipinjam)
                        {{-- Kondisi A: sedang dipinjam --}}
                        <div class="rounded-xl border border-blue-200/80 bg-blue-50 p-4 dark:border-blue-800/70 dark:bg-blue-950/30">
                            <strong class="flex items-center gap-2 text-sm text-blue-700 dark:text-blue-300">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8h.01" />
                                    <path d="M11 12h1v4h1" />
                                </svg>
                                Anda sedang meminjam buku ini
                            </strong>
                            <p class="mt-1.5 text-sm text-blue-700/80 dark:text-blue-200/80">
                                Buku ini tercatat aktif di peminjaman Anda. Lihat detail dan batas pengembaliannya di halaman Buku Dipinjam.
                            </p>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <a href="{{ route('dipinjam') }}" class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
                                Lihat di Buku Dipinjam
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                            </a>
                        </div>
                    @elseif ($buku->stok_tersedia <= 0)
                        {{-- Kondisi B: stok habis --}}
                        <div class="rounded-xl border border-red-200/80 bg-red-50 p-4 dark:border-red-800/70 dark:bg-red-950/30">
                            <strong class="flex items-center gap-2 text-sm text-red-700 dark:text-red-300">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8v4M12 16h.01" />
                                </svg>
                                Stok sedang habis
                            </strong>
                            <p class="mt-1.5 text-sm text-red-700/80 dark:text-red-200/80">
                                Saat ini tidak ada stok buku yang tersedia untuk dipinjam. Silakan periksa kembali nanti atau pilih buku lain di katalog.
                            </p>
                        </div>

                        <button type="button" disabled class="mt-4 inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center gap-2 rounded-lg border border-border bg-muted/50 px-4 py-2.5 text-sm font-medium text-muted-foreground opacity-70 sm:w-auto">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                <path d="M6 6h10" />
                            </svg>
                            Stok tidak tersedia
                        </button>
                    @else
                        {{-- Kondisi C: tersedia & belum dipinjam --}}
                        <form
                            id="pinjam-form"
                            method="POST"
                            action="{{ route('buku.borrow', $buku) }}"
                            novalidate
                            x-data="borrowScheduler({
                                todayStr: @js($today->toDateString()),
                                todayLabel: @js($todayLabel),
                                minDate: @js($minReturnDate),
                                maxDate: @js($maxReturnDate),
                                initialDate: @js($initialReturnDate),
                                bookTitle: @js($buku->judul),
                                showServerError: @js($errors->has('batas_peminjaman')),
                            })"
                            x-on:submit.prevent="handleSubmit($event)"
                            x-on:pageshow.window="submitting = false; confirming = false"
                        >
                            @csrf

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                {{-- Tanggal mulai: terkunci hari ini --}}
                                <div>
                                    <p class="text-sm font-medium text-foreground">Tanggal mulai</p>
                                    <div class="mt-1.5 flex min-h-11 items-center justify-between gap-2 rounded-lg border border-border bg-muted/40 px-3.5 py-2 text-sm text-foreground">
                                        <span class="truncate">
                                            <span class="text-muted-foreground">Hari ini,</span>
                                            <span class="font-medium">{{ $todayLabel }}</span>
                                        </span>
                                        <svg class="h-4 w-4 shrink-0 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="11" width="18" height="11" rx="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                    </div>
                                </div>

                                {{-- Tanggal kembali: dapat dipilih --}}
                                <div>
                                    <label for="batas_peminjaman" class="block text-sm font-medium text-foreground">Tanggal kembali</label>
                                    <input
                                        type="date"
                                        id="batas_peminjaman"
                                        name="batas_peminjaman"
                                        value="{{ $initialReturnDate }}"
                                        min="{{ $minReturnDate }}"
                                        max="{{ $maxReturnDate }}"
                                        required
                                        x-model="returnDate"
                                        x-ref="returnDateInput"
                                        x-on:change="onDateChange()"
                                        x-on:input="onDateChange()"
                                        x-on:click="$el.showPicker?.()"
                                        aria-describedby="batas_peminjaman_hint batas_peminjaman_error batas_peminjaman_server_error"
                                        :aria-invalid="(errorMessage || showServerError) ? 'true' : 'false'"
                                        :class="(errorMessage || showServerError) ? 'border-red-400 focus-visible:border-red-500 focus-visible:ring-red-500/20 dark:border-red-500' : ''"
                                        class="input mt-1.5 h-11 cursor-pointer dark:[color-scheme:dark]"
                                    >
                                </div>
                            </div>

                            <p id="batas_peminjaman_hint" class="mt-2 text-xs text-muted-foreground">
                                Pilih tanggal antara {{ $minLabel }} sampai {{ $maxLabel }} (1&ndash;14 hari dari hari ini).
                            </p>

                            @error('batas_peminjaman')
                                <p id="batas_peminjaman_server_error" x-show="showServerError" class="mt-1.5 flex items-start gap-1.5 text-sm text-red-600 dark:text-red-400" role="alert">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4M12 16h.01" />
                                    </svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror

                            <p id="batas_peminjaman_error" x-show="errorMessage" x-cloak x-text="errorMessage" class="mt-1.5 flex items-start gap-1.5 text-sm text-red-600 dark:text-red-400" role="alert"></p>

                            {{-- Preset cepat --}}
                            <div class="mt-4">
                                <p class="text-sm font-medium text-foreground">Pilih cepat</p>
                                <div class="mt-2 grid grid-cols-3 gap-2 sm:flex" role="group" aria-label="Pilih durasi peminjaman cepat">
                                    @foreach ([3, 7, 14] as $days)
                                        <button
                                            type="button"
                                            x-on:click="setPreset({{ $days }})"
                                            :aria-pressed="activePreset === {{ $days }} ? 'true' : 'false'"
                                            :class="activePreset === {{ $days }}
                                                ? 'border-primary bg-primary text-primary-foreground'
                                                : 'border-border bg-card text-muted-foreground hover:border-blue-300 hover:text-foreground dark:hover:border-blue-700'"
                                            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg border px-4 py-2 text-sm font-medium transition-colors {{ $focusRing }}"
                                        >
                                            {{ $days }} Hari
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Ringkasan live --}}
                            <div class="mt-4 flex items-start gap-3 rounded-xl bg-muted px-4 py-3 text-sm text-foreground" role="status" aria-live="polite">
                                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                                <div class="min-w-0 flex-1">
                                <p class="leading-relaxed">
                                    Durasi pinjam:
                                    <strong class="font-semibold" x-text="durationLabel">7 hari</strong>
                                    <span class="block" aria-hidden="true"></span>
                                    Batas kembali:
                                    <strong class="font-semibold" x-text="formattedReturnDate">{{ $defaultReturnLabel }}</strong>
                                </p>
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-card" aria-hidden="true">
                                    <div class="h-full rounded-full bg-blue-600 transition-all duration-300 motion-reduce:transition-none" :style="`width: ${Math.max(0, Math.min(100, durationDays / 14 * 100))}%`"></div>
                                </div>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs text-muted-foreground">
                                    Pastikan tanggal kembali sudah sesuai sebelum mengonfirmasi peminjaman.
                                </p>
                                <button
                                    type="submit"
                                    class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center gap-2 rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                                    :disabled="!isValid || submitting || confirming"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                        <path d="M6 6h10" />
                                    </svg>
                                    <span x-text="submitting ? 'Memproses...' : 'Pinjam Buku'">Pinjam Buku</span>
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </section>
        </div>
    </div>

    {{-- Buku serupa --}}
    @if ($relatedBooks->isNotEmpty())
        <section class="border-t border-border pt-6 sm:pt-8" aria-labelledby="buku-serupa-heading">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 id="buku-serupa-heading" class="text-lg font-semibold tracking-tight">Buku serupa di kategori ini</h2>
                    <p class="mt-1 text-sm text-muted-foreground">Buku lain di kategori {{ $kategoriNama }} yang mungkin Anda sukai.</p>
                </div>

                @if ($buku->kategori_id)
                    <a href="{{ route('katalog', ['kategori' => $buku->kategori_id]) }}" class="inline-flex w-fit cursor-pointer items-center gap-1 rounded-md text-sm font-medium text-blue-600 transition-colors hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300 {{ $focusRing }}">
                        Lihat semua kategori
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                    </a>
                @endif
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedBooks as $item)
                    <x-user.book-card :book="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function borrowScheduler(config) {
        return {
            returnDate: config.initialDate,
            errorMessage: '',
            showServerError: Boolean(config.showServerError),
            submitting: false,
            confirming: false,
            todayStr: config.todayStr,
            todayLabel: config.todayLabel,
            minDate: config.minDate,
            maxDate: config.maxDate,
            bookTitle: config.bookTitle,

            init() {
                if (!this.showServerError) {
                    this.validateDate();
                }
            },

            parseDate(value) {
                if (!value) return null;

                const parts = String(value).split('-').map(Number);
                if (parts.length !== 3 || parts.some((part) => Number.isNaN(part))) return null;

                const [year, month, day] = parts;
                const date = new Date(year, month - 1, day);
                date.setHours(0, 0, 0, 0);

                return Number.isNaN(date.getTime()) ? null : date;
            },

            toDateString(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');

                return `${year}-${month}-${day}`;
            },

            get durationDays() {
                const start = this.parseDate(this.todayStr);
                const end = this.parseDate(this.returnDate);
                if (!start || !end) return 0;

                return Math.round((end - start) / 86400000);
            },

            get durationLabel() {
                if (!this.parseDate(this.returnDate)) return '-';

                return `${this.durationDays} hari`;
            },

            get formattedReturnDate() {
                const end = this.parseDate(this.returnDate);
                if (!end) return '-';

                return new Intl.DateTimeFormat('id-ID', {
                    weekday: 'short',
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                }).format(end);
            },

            get activePreset() {
                const days = this.durationDays;

                return [3, 7, 14].includes(days) ? days : null;
            },

            get isValid() {
                const days = this.durationDays;

                return Boolean(this.parseDate(this.returnDate)) && days >= 1 && days <= 14;
            },

            setPreset(days) {
                const base = this.parseDate(this.todayStr) || new Date();
                base.setDate(base.getDate() + days);

                this.returnDate = this.toDateString(base);
                this.showServerError = false;
                this.validateDate();
            },

            onDateChange() {
                this.showServerError = false;
                this.validateDate();
            },

            validateDate() {
                if (this.isValid) {
                    this.errorMessage = '';
                    return true;
                }

                const end = this.parseDate(this.returnDate);
                if (!end) {
                    this.errorMessage = 'Pilih tanggal pengembalian yang valid.';
                } else if (this.durationDays < 1) {
                    this.errorMessage = 'Tanggal pengembalian minimal besok (1 hari peminjaman).';
                } else {
                    this.errorMessage = 'Durasi peminjaman maksimal 14 hari dari hari ini.';
                }

                return false;
            },

            escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                }[char]));
            },

            handleSubmit(event) {
                this.showServerError = false;

                if (!this.validateDate()) {
                    this.$nextTick(() => this.$refs.returnDateInput?.focus());
                    return;
                }

                const form = event.target;
                const submitForm = () => {
                    this.submitting = true;
                    form.submit();
                };

                if (!window.Swal) {
                    submitForm();
                    return;
                }

                this.confirming = true;

                window.Swal.fire({
                    title: 'Konfirmasi Peminjaman',
                    html: `
                        <div style="text-align:left;font-size:0.875rem;line-height:1.7">
                            <p style="margin:0 0 10px;font-weight:600">${this.escapeHtml(this.bookTitle)}</p>
                            <p style="margin:0">Tanggal mulai: <strong>Hari ini, ${this.escapeHtml(this.todayLabel)}</strong></p>
                            <p style="margin:0">Tanggal kembali: <strong>${this.escapeHtml(this.formattedReturnDate)}</strong></p>
                            <p style="margin:0">Durasi pinjam: <strong>${this.durationDays} hari</strong></p>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Pinjam',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                    focusCancel: true,
                }).then((result) => {
                    this.confirming = false;

                    if (result.isConfirmed) {
                        submitForm();
                    }
                }).catch(() => {
                    this.confirming = false;
                });
            },
        };
    }
</script>
@endpush