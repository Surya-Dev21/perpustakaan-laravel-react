<?php

use App\Models\Buku;
use App\Models\Peminjaman;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Detail Buku - Perpustakaan')] class extends Component
{
    public Buku $buku;

    public function borrow()
    {
        $sudahDipinjam = Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $this->buku->id)
            ->whereNull('tgl_pengembalian')
            ->exists();

        if ($sudahDipinjam) {
            session()->flash('error', 'Anda sedang meminjam buku ini.');

            return;
        }

        if ($this->buku->stok_tersedia <= 0) {
            session()->flash('error', 'Stok buku ini sedang tidak tersedia.');

            return;
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $this->buku->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);

        session()->flash('success', 'Buku berhasil dipinjam. Batas pengembalian 7 hari.');

        return redirect()->route('dipinjam');
    }
}; ?>

<div class="min-h-screen bg-background">
    @include('partials.user-navbar')

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <div class="mb-4">
            <a href="{{ route('katalog') }}" wire:navigate class="btn-outline btn-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7" /><path d="M19 12H5" /></svg>
                Kembali ke Katalog
            </a>
        </div>

        <article class="card overflow-hidden">
            <div class="border-b bg-muted/30 p-6">
                <span class="badge-secondary">{{ $buku->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">{{ $buku->judul }}</h1>
                <p class="mt-1 text-sm text-muted-foreground">Oleh <span class="font-semibold text-foreground">{{ $buku->penulis ?: 'Penulis tidak diketahui' }}</span></p>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <span class="badge {{ $buku->status_ketersediaan === 'Tersedia' ? 'badge-success' : 'badge-destructive' }}">
                        {{ $buku->status_ketersediaan }}
                    </span>
                    <span class="text-sm text-muted-foreground">Stok tersedia: {{ $buku->stok_tersedia }} dari {{ $buku->stok }}</span>
                </div>
            </div>

            <div class="p-6">
                <h2 class="mb-3 text-lg font-semibold">Informasi Buku</h2>
                <div class="overflow-hidden rounded-lg border">
                    <table class="w-full text-sm">
                        <tbody>
                            <tr class="border-b"><th class="w-1/3 bg-muted/40 px-4 py-2 text-left font-medium">Penulis</th><td class="px-4 py-2">{{ $buku->penulis ?: '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">Penerbit</th><td class="px-4 py-2">{{ $buku->penerbit ?: '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">Tahun Terbit</th><td class="px-4 py-2">{{ $buku->tahun_terbit ?: '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">Kategori</th><td class="px-4 py-2">{{ $buku->kategori?->nama_kategori ?? '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">ISBN</th><td class="px-4 py-2">{{ $buku->isbn ?: '-' }}</td></tr>
                            <tr><th class="bg-muted/40 px-4 py-2 text-left font-medium">Stok Buku</th><td class="px-4 py-2">{{ $buku->stok }} buku</td></tr>
                        </tbody>
                    </table>
                </div>

                <h2 class="mb-3 mt-6 text-lg font-semibold">Deskripsi Buku</h2>
                <p class="rounded-lg border bg-muted/40 p-4 text-sm leading-relaxed text-muted-foreground">
                    {{ $buku->deskripsi ?: 'Belum ada deskripsi untuk buku ini.' }}
                </p>

                <div class="mt-6 rounded-lg border p-4 {{ $buku->stok_tersedia > 0 ? 'border-emerald-200 bg-emerald-50' : 'border-red-200 bg-red-50' }}">
                    <strong class="text-sm {{ $buku->stok_tersedia > 0 ? 'text-emerald-700' : 'text-red-700' }}">
                        {{ $buku->stok_tersedia > 0 ? 'Buku tersedia' : 'Buku sedang tidak tersedia' }}
                    </strong>
                    <p class="mt-1 text-sm {{ $buku->stok_tersedia > 0 ? 'text-emerald-700/80' : 'text-red-700/80' }}">
                        {{ $buku->stok_tersedia > 0 ? 'Buku ini tersedia untuk dipinjam. Batas peminjaman 7 hari.' : 'Saat ini tidak ada stok buku yang tersedia untuk dipinjam.' }}
                    </p>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="button" wire:click="borrow" class="btn-primary" @disabled($buku->stok_tersedia <= 0) wire:loading.attr="disabled" wire:target="borrow">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" /><path d="M6 6h10" /></svg>
                        <span wire:loading.remove wire:target="borrow">Pinjam Buku</span>
                        <span wire:loading wire:target="borrow">Memproses...</span>
                    </button>
                </div>
            </div>
        </article>
    </main>
</div>
