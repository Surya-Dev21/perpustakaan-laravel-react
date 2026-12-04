@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<div class="mx-auto max-w-6xl">
    <header class="mb-6">
        <h1 class="text-2xl font-bold sm:text-3xl">Kelola Peminjaman</h1>
        <p class="mt-1 text-sm text-muted-foreground">Pantau peminjaman aktif, perpanjang batas kembali, atau proses pengembalian buku.</p>
    </header>

    @include('partials.flash')

    <div class="card overflow-hidden">
        <div class="border-b p-4">
            <h2 class="font-semibold">Peminjaman Aktif</h2>
            <p class="text-sm text-muted-foreground">{{ count($loans) }} transaksi sedang berjalan</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Peminjam</th>
                        <th class="px-4 py-3">Buku</th>
                        <th class="px-4 py-3">Tanggal Pinjam</th>
                        <th class="px-4 py-3">Batas Kembali</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $loan['user_nama'] }}</div>
                                <div class="text-xs text-muted-foreground">{{ $loan['user_email'] }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $loan['judul'] }}</div>
                                <div class="text-xs text-muted-foreground">{{ $loan['isbn'] }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $loan['tgl_peminjaman'] }}</td>
                            <td class="px-4 py-3">{{ $loan['batas_peminjaman'] }}</td>
                            <td class="px-4 py-3">
                                @if ($loan['terlambat'])
                                    <span class="badge-destructive">Terlambat {{ abs($loan['hari']) }} hari</span>
                                @elseif ($loan['hari'] <= 2)
                                    <span class="badge bg-amber-100 text-amber-700">{{ $loan['hari'] }} hari lagi</span>
                                @else
                                    <span class="badge-success">{{ $loan['hari'] }} hari lagi</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <form method="POST" action="{{ route('admin.loans.extend', $loan['id']) }}" class="inline" onsubmit="return confirm('Perpanjang batas peminjaman buku ini 7 hari?');">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn-outline btn-sm">Perpanjang</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.loans.return', $loan['id']) }}" class="inline" onsubmit="return confirm('Proses pengembalian buku ini?');">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn-primary btn-sm">Kembalikan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-muted-foreground">Tidak ada peminjaman aktif saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
