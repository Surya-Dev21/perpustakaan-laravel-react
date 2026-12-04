@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="mx-auto max-w-7xl">
    <header class="mb-6">
        <h1 class="text-2xl font-bold sm:text-3xl">Riwayat Transaksi</h1>
        <p class="mt-1 text-sm text-muted-foreground">Seluruh transaksi peminjaman dan pengembalian buku perpustakaan.</p>
    </header>

    @include('partials.flash')

    <div class="card mb-4 p-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[240px] flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari peminjam, judul buku, atau ISBN..." class="input pl-9">
            </div>

            <select name="status" class="input w-[180px]">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Sedang Dipinjam</option>
                <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
            </select>

            <button type="submit" class="btn btn-outline">Terapkan</button>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Peminjam</th>
                        <th class="px-4 py-3">Buku</th>
                        <th class="px-4 py-3">Tanggal Pinjam</th>
                        <th class="px-4 py-3">Batas Kembali</th>
                        <th class="px-4 py-3">Tanggal Kembali</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $loan->user?->username ?? '-' }}</div>
                                <div class="text-xs text-muted-foreground">{{ $loan->user?->email ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $loan->buku?->judul ?? '-' }}</div>
                                <div class="text-xs text-muted-foreground">{{ $loan->buku?->isbn ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">{{ \Illuminate\Support\Carbon::parse($loan->tgl_peminjaman)->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ \Illuminate\Support\Carbon::parse($loan->batas_peminjaman)->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $loan->tgl_pengembalian ? \Illuminate\Support\Carbon::parse($loan->tgl_pengembalian)->format('d M Y') : '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="badge {{ is_null($loan->tgl_pengembalian) ? 'bg-blue-100 text-blue-700' : 'badge-success' }}">
                                    {{ is_null($loan->tgl_pengembalian) ? 'Sedang Dipinjam' : 'Dikembalikan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-muted-foreground">Belum ada transaksi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 flex justify-end">
            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection
