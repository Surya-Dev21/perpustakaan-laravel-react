<?php

use App\Models\Peminjaman;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Riwayat Transaksi - Perpustakaan')] class extends Component
{
    public string $search = '';
    public string $status = 'all';

    #[Computed]
    public function loans()
    {
        $query = Peminjaman::with(['user', 'buku']);

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereHas('user', function ($u) use ($term) {
                    $u->where('username', 'like', $term)->orWhere('email', 'like', $term);
                })->orWhereHas('buku', function ($b) use ($term) {
                    $b->where('judul', 'like', $term)->orWhere('isbn', 'like', $term);
                });
            });
        }

        if ($this->status === 'active') {
            $query->whereNull('tgl_pengembalian');
        } elseif ($this->status === 'returned') {
            $query->whereNotNull('tgl_pengembalian');
        }

        return $query->orderByDesc('tgl_peminjaman')->orderByDesc('id')->get()->map(fn (Peminjaman $p) => [
            'id' => $p->id,
            'user_nama' => $p->user?->username ?? '-',
            'user_email' => $p->user?->email ?? '-',
            'judul' => $p->buku?->judul ?? '-',
            'isbn' => $p->buku?->isbn ?? '-',
            'tgl_peminjaman' => Carbon::parse($p->tgl_peminjaman)->format('d M Y'),
            'batas_peminjaman' => Carbon::parse($p->batas_peminjaman)->format('d M Y'),
            'tgl_pengembalian' => $p->tgl_pengembalian ? Carbon::parse($p->tgl_pengembalian)->format('d M Y') : null,
            'aktif' => is_null($p->tgl_pengembalian),
        ]);
    }
}; ?>

<div class="min-h-screen bg-background">
    @include('partials.admin-navbar')

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Riwayat Transaksi</h1>
            <p class="mt-1 text-sm text-muted-foreground">Seluruh transaksi peminjaman dan pengembalian buku perpustakaan.</p>
        </header>

        <div class="card mb-4 p-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[240px] flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari peminjam, judul buku, atau ISBN..." class="input pl-9">
                </div>

                <select wire:model.live="status" class="input w-[180px]">
                    <option value="all">Semua Status</option>
                    <option value="active">Sedang Dipinjam</option>
                    <option value="returned">Dikembalikan</option>
                </select>
            </div>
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
                        @forelse ($this->loans as $loan)
                            <tr wire:key="history-{{ $loan['id'] }}" class="border-t">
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
                                <td class="px-4 py-3">{{ $loan['tgl_pengembalian'] ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="badge {{ $loan['aktif'] ? 'bg-blue-100 text-blue-700' : 'badge-success' }}">
                                        {{ $loan['aktif'] ? 'Sedang Dipinjam' : 'Dikembalikan' }}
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
        </div>
    </main>
</div>
