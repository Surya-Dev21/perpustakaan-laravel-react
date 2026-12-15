@extends('layouts.user')

@section('title', 'Buku Dipinjam')

@section('content')
<div class="mx-auto max-w-5xl">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Buku Dipinjam</h1>
            <p class="mt-1 text-sm text-muted-foreground">Daftar buku yang sedang Anda pinjam beserta batas pengembaliannya.</p>
        </header>

        <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="card p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Total Sedang Dipinjam</p>
                <p class="mt-2 text-2xl font-bold">{{ $summary['total'] }}</p>
            </div>
            <div class="card p-4 {{ $summary['segera'] > 0 ? 'border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950/30' : '' }}">
                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Mendekati Jatuh Tempo</p>
                <p class="mt-2 text-2xl font-bold {{ $summary['segera'] > 0 ? 'text-amber-700 dark:text-amber-300' : '' }}">{{ $summary['segera'] }}</p>
            </div>
            <div class="card p-4 {{ $summary['terlambat'] > 0 ? 'border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-950/30' : '' }}">
                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Terlambat</p>
                <p class="mt-2 text-2xl font-bold {{ $summary['terlambat'] > 0 ? 'text-red-700 dark:text-red-300' : '' }}">{{ $summary['terlambat'] }}</p>
            </div>
        </div>

        <p class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700 dark:border-blue-800 dark:bg-blue-950/40 dark:text-blue-200">
            Untuk mengembalikan buku, silakan serahkan buku kepada petugas perpustakaan.
        </p>

        @if ($loans->isEmpty())
            <div class="card p-12 text-center text-muted-foreground">
                Anda belum meminjam buku.
                <a href="{{ route('katalog') }}" class="font-semibold text-primary hover:underline">Jelajahi katalog</a>.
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
                        <span class="badge-secondary mt-2">{{ $loan['kategori'] }}</span>

                        <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted-foreground">Tanggal Pinjam</dt>
                                <dd>{{ $loan['tgl_peminjaman'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted-foreground">Batas Kembali</dt>
                                <dd>{{ $loan['batas_peminjaman'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-3">
                            @if ($loan['terlambat'])
                                <span class="badge-destructive">Terlambat {{ abs($loan['hari']) }} hari</span>
                            @elseif ($loan['hari'] <= 2)
                                <span class="badge border-transparent bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">Segera kembali ({{ $loan['hari'] }} hari)</span>
                            @else
                                <span class="badge-success">{{ $loan['hari'] }} hari lagi</span>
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
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Tanggal Pinjam</th>
                                <th class="px-4 py-3">Batas Kembali</th>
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
                                    <td class="px-4 py-3"><span class="badge-secondary">{{ $loan['kategori'] }}</span></td>
                                    <td class="px-4 py-3">{{ $loan['tgl_peminjaman'] }}</td>
                                    <td class="px-4 py-3">{{ $loan['batas_peminjaman'] }}</td>
                                    <td class="px-4 py-3">
                                        @if ($loan['terlambat'])
                                            <span class="badge-destructive">Terlambat {{ abs($loan['hari']) }} hari</span>
                                        @elseif ($loan['hari'] <= 2)
                                            <span class="badge border-transparent bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">Segera kembali ({{ $loan['hari'] }} hari)</span>
                                        @else
                                            <span class="badge-success">{{ $loan['hari'] }} hari lagi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
</div>
@endsection
