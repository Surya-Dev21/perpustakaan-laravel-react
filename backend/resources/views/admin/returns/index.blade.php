@extends('layouts.admin')

@section('title', 'Kelola Pengembalian')

@section('content')
<div class="mx-auto max-w-6xl">
    <header class="mb-6">
        <h1 class="text-2xl font-bold sm:text-3xl">Kelola Pengembalian</h1>
        <p class="mt-1 text-sm text-muted-foreground">Proses pengembalian buku yang sedang dipinjam. Data yang terlambat ditandai merah.</p>
    </header>

    @include('partials.flash')

    <div class="card overflow-hidden">
        <div class="border-b p-4">
            <h2 class="font-semibold">Menunggu Pengembalian</h2>
            <p class="text-sm text-muted-foreground">{{ count($loans) }} buku sedang dipinjam</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Peminjam</th>
                        <th class="px-4 py-3">Buku</th>
                        <th class="px-4 py-3">Tanggal Pinjam</th>
                        <th class="px-4 py-3">Batas Kembali</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium">{{ $loan['user_nama'] }}</td>
                            <td class="px-4 py-3">{{ $loan['judul'] }}</td>
                            <td class="px-4 py-3">{{ $loan['tgl_peminjaman'] }}</td>
                            <td class="px-4 py-3">{{ $loan['batas_peminjaman'] }}</td>
                            <td class="px-4 py-3">
                                @if ($loan['terlambat'])
                                    <span class="badge-destructive">Terlambat {{ abs($loan['hari']) }} hari</span>
                                @else
                                    <span class="badge-success">{{ $loan['hari'] }} hari tersisa</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.returns.process', $loan['id']) }}" class="inline" onsubmit="return confirm('Proses pengembalian buku ini?');">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn-primary btn-sm">Proses Kembali</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-muted-foreground">Tidak ada buku yang menunggu pengembalian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
