@extends('layouts.app')

@section('title', 'Riwayat Peminjaman - Perpustakaan')

@section('content')
@php
    $tabs = [
        ['status' => 'semua', 'label' => 'Semua'],
        ['status' => 'aktif', 'label' => 'Sedang Dipinjam'],
        ['status' => 'selesai', 'label' => 'Dikembalikan'],
    ];
@endphp

<div class="min-h-screen bg-background">
    @include('partials.user-navbar')

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Riwayat Peminjaman</h1>
            <p class="mt-1 text-sm text-muted-foreground">Seluruh transaksi peminjaman yang pernah Anda lakukan.</p>
        </header>

        <nav class="mb-4 flex flex-wrap gap-2" aria-label="Filter status peminjaman">
            @foreach ($tabs as $tab)
                <a href="{{ $tab['status'] === 'semua' ? route('riwayat') : route('riwayat', ['status' => $tab['status']]) }}"
                   class="filter-chip"
                   @if ($status === $tab['status']) aria-current="page" @endif>
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </nav>

        @if ($loans->isEmpty())
            <div class="card p-12 text-center text-muted-foreground">
                @if ($status === 'aktif')
                    Tidak ada peminjaman yang sedang aktif.
                @elseif ($status === 'selesai')
                    Belum ada buku yang dikembalikan.
                @else
                    Belum ada riwayat peminjaman.
                @endif
            </div>
        @else
            <!-- Mobile: card list -->
            <div class="space-y-3 sm:hidden">
                @foreach ($loans as $loan)
                    <article class="card p-4">
                        <a href="{{ route('buku.detail', $loan['buku_id']) }}" class="font-semibold transition-colors hover:text-primary">
                            {{ $loan['judul'] }}
                        </a>
                        <p class="mt-1 text-sm text-muted-foreground">{{ $loan['penulis'] }}</p>

                        <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted-foreground">Tanggal Pinjam</dt>
                                <dd>{{ $loan['tgl_peminjaman'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted-foreground">Batas Kembali</dt>
                                <dd>{{ $loan['batas_peminjaman'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted-foreground">Tanggal Kembali</dt>
                                <dd>{{ $loan['tgl_pengembalian'] ?? '-' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="badge {{ $loan['aktif'] ? 'border-transparent bg-blue-100 text-blue-700' : 'badge-success' }}">
                                {{ $loan['aktif'] ? 'Sedang Dipinjam' : 'Dikembalikan' }}
                            </span>
                            @if ($loan['pernah_terlambat'])
                                <span class="badge-destructive">Terlambat saat kembali</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Desktop: table -->
            <div class="card hidden overflow-hidden sm:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                            <tr>
                                <th class="px-4 py-3">Buku</th>
                                <th class="px-4 py-3">Tanggal Pinjam</th>
                                <th class="px-4 py-3">Batas Kembali</th>
                                <th class="px-4 py-3">Tanggal Kembali</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loans as $loan)
                                <tr class="border-t">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('buku.detail', $loan['buku_id']) }}" class="font-semibold transition-colors hover:text-primary">{{ $loan['judul'] }}</a>
                                        <div class="text-xs text-muted-foreground">{{ $loan['penulis'] }}</div>
                                    </td>
                                    <td class="px-4 py-3">{{ $loan['tgl_peminjaman'] }}</td>
                                    <td class="px-4 py-3">{{ $loan['batas_peminjaman'] }}</td>
                                    <td class="px-4 py-3">{{ $loan['tgl_pengembalian'] ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <span class="badge {{ $loan['aktif'] ? 'border-transparent bg-blue-100 text-blue-700' : 'badge-success' }}">
                                                {{ $loan['aktif'] ? 'Sedang Dipinjam' : 'Dikembalikan' }}
                                            </span>
                                            @if ($loan['pernah_terlambat'])
                                                <span class="badge-destructive">Terlambat saat kembali</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $loans->links() }}
            </div>
        @endif
    </main>
</div>
@endsection
