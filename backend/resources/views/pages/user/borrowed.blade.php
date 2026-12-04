@extends('layouts.app')

@section('title', 'Buku Dipinjam - Perpustakaan')

@section('content')
<div class="min-h-screen bg-background">
    @include('partials.user-navbar')

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Buku Dipinjam</h1>
            <p class="mt-1 text-sm text-muted-foreground">Daftar buku yang sedang Anda pinjam beserta batas pengembaliannya.</p>
        </header>

        <div class="card overflow-hidden">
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
                        @forelse ($loans as $loan)
                            <tr class="border-t">
                                <td class="px-4 py-3">
                                    <div class="font-semibold">{{ $loan['judul'] }}</div>
                                    <div class="text-xs text-muted-foreground">{{ $loan['penulis'] }}</div>
                                </td>
                                <td class="px-4 py-3"><span class="badge-secondary">{{ $loan['kategori'] }}</span></td>
                                <td class="px-4 py-3">{{ $loan['tgl_peminjaman'] }}</td>
                                <td class="px-4 py-3">{{ $loan['batas_peminjaman'] }}</td>
                                <td class="px-4 py-3">
                                    @if ($loan['terlambat'])
                                        <span class="badge-destructive">Terlambat {{ abs($loan['hari']) }} hari</span>
                                    @elseif ($loan['hari'] <= 2)
                                        <span class="badge bg-amber-100 text-amber-700">Segera kembali ({{ $loan['hari'] }} hari)</span>
                                    @else
                                        <span class="badge-success">{{ $loan['hari'] }} hari lagi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-muted-foreground">
                                    Anda belum meminjam buku. <a href="{{ route('katalog') }}" class="font-semibold text-primary hover:underline">Jelajahi katalog</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection
