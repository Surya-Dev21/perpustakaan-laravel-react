<?php

use App\Models\Peminjaman;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Kelola Pengembalian - Perpustakaan')] class extends Component
{
    public string $success = '';
    public string $error = '';

    #[Computed]
    public function loans()
    {
        return Peminjaman::with(['user', 'buku'])
            ->whereNull('tgl_pengembalian')
            ->orderBy('batas_peminjaman')
            ->get()
            ->map(function (Peminjaman $p) {
                $batas = Carbon::parse($p->batas_peminjaman);
                $hari = now()->startOfDay()->diffInDays($batas, false);

                return [
                    'id' => $p->id,
                    'user_nama' => $p->user?->username ?? '-',
                    'judul' => $p->buku?->judul ?? '-',
                    'tgl_peminjaman' => Carbon::parse($p->tgl_peminjaman)->format('d M Y'),
                    'batas_peminjaman' => $batas->format('d M Y'),
                    'hari' => $hari,
                    'terlambat' => $hari < 0,
                ];
            });
    }

    public function processReturn(int $id): void
    {
        $loan = Peminjaman::find($id);

        if (! $loan || $loan->tgl_pengembalian) {
            $this->error = 'Data peminjaman tidak ditemukan atau sudah dikembalikan.';

            return;
        }

        $loan->update(['tgl_pengembalian' => now()->toDateString()]);

        $this->success = "Buku \"{$loan->buku?->judul}\" telah dikembalikan oleh {$loan->user?->username}.";
        $this->error = '';
    }
}; ?>

<div class="min-h-screen bg-background">
    @include('partials.admin-navbar')

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Kelola Pengembalian</h1>
            <p class="mt-1 text-sm text-muted-foreground">Proses pengembalian buku yang sedang dipinjam. Data yang terlambat ditandai merah.</p>
        </header>

        @if ($error)
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $error }}</div>
        @endif
        @if ($success)
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $success }}</div>
        @endif

        <div class="card overflow-hidden">
            <div class="border-b p-4">
                <h2 class="font-semibold">Menunggu Pengembalian</h2>
                <p class="text-sm text-muted-foreground">{{ $this->loans->count() }} buku sedang dipinjam</p>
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
                        @forelse ($this->loans as $loan)
                            <tr wire:key="return-{{ $loan['id'] }}" class="border-t">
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
                                    <button type="button" wire:click="processReturn({{ $loan['id'] }})" class="btn-primary btn-sm" wire:confirm="Proses pengembalian buku ini?">Proses Kembali</button>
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
    </main>
</div>
