<?php

use App\Models\Peminjaman;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Riwayat Peminjaman - Perpustakaan')] class extends Component
{
    #[Computed]
    public function loans()
    {
        return Peminjaman::with(['buku.kategori'])
            ->where('user_id', auth()->id())
            ->orderByDesc('tgl_peminjaman')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Peminjaman $p) => [
                'id' => $p->id,
                'judul' => $p->buku?->judul ?? '-',
                'penulis' => $p->buku?->penulis ?? '-',
                'tgl_peminjaman' => Carbon::parse($p->tgl_peminjaman)->format('d M Y'),
                'batas_peminjaman' => Carbon::parse($p->batas_peminjaman)->format('d M Y'),
                'tgl_pengembalian' => $p->tgl_pengembalian ? Carbon::parse($p->tgl_pengembalian)->format('d M Y') : null,
                'aktif' => is_null($p->tgl_pengembalian),
            ]);
    }
}; ?>

<div class="min-h-screen bg-background">
    @include('partials.user-navbar')

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Riwayat Peminjaman</h1>
            <p class="mt-1 text-sm text-muted-foreground">Seluruh transaksi peminjaman yang pernah Anda lakukan.</p>
        </header>

        <div class="card overflow-hidden">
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
                        @forelse ($this->loans as $loan)
                            <tr wire:key="riwayat-{{ $loan['id'] }}" class="border-t">
                                <td class="px-4 py-3">
                                    <div class="font-semibold">{{ $loan['judul'] }}</div>
                                    <div class="text-xs text-muted-foreground">{{ $loan['penulis'] }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $loan['tgl_peminjaman'] }}</td>
                                <td class="px-4 py-3">{{ $loan['batas_peminjaman'] }}</td>
                                <td class="px-4 py-3">{{ $loan['tgl_pengembalian'] ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="badge {{ $loan['aktif'] ? 'bg-blue-100 text-blue-700' : 'badge-success' }}">
                                        {{ $loan['aktif'] ? 'Sedang Dipinjam' : 'Dikembalikan' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-muted-foreground">Belum ada riwayat peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
