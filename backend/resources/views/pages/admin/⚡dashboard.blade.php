<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Dashboard Admin - Perpustakaan')] class extends Component
{
    public array $stats = [];

    public function mount()
    {
        $books = Buku::withCount(['peminjaman as dipinjam_count' => function ($query) {
            $query->whereNull('tgl_pengembalian');
        }])->get();

        $stokHabis = $books->filter(fn ($b) => max(0, (int) $b->stok - (int) $b->dipinjam_count) <= 0)->count();
        $stokMenipis = $books->filter(function ($b) {
            $tersedia = max(0, (int) $b->stok - (int) $b->dipinjam_count);

            return $tersedia > 0 && $tersedia <= 2;
        })->count();

        $this->stats = [
            'total_judul_buku' => Buku::count(),
            'total_stok_buku' => (int) Buku::sum('stok'),
            'total_buku_dipinjam' => Peminjaman::whereNull('tgl_pengembalian')->count(),
            'total_kategori' => Kategori::count(),
            'stok_habis' => $stokHabis,
            'stok_menipis' => $stokMenipis,
        ];
    }
}; ?>

<div>

    <div class="mx-auto max-w-7xl">
        <header class="mb-8 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold sm:text-3xl">Dashboard Perpustakaan</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Ringkasan statistik koleksi buku, sirkulasi peminjaman, dan status persediaan katalog.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.books.create') }}" wire:navigate class="btn-primary">
                    <flux:icon.plus class="h-4 w-4" />
                    Tambah Buku
                </a>
                <a href="{{ route('admin.categories') }}" wire:navigate class="btn-outline">
                    <flux:icon.tag class="h-4 w-4" />
                    Kelola Kategori
                </a>
            </div>
        </header>

        <section class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            @php
                $metricCards = [
                    ['key' => 'total_judul_buku', 'label' => 'Total Judul Buku', 'sub' => 'Katalog judul terdaftar', 'icon' => 'bg-blue-50 text-blue-600', 'heroicon' => 'book-open'],
                    ['key' => 'total_stok_buku', 'label' => 'Total Eksemplar Stok', 'sub' => 'Fisik buku keseluruhan', 'icon' => 'bg-emerald-50 text-emerald-600', 'heroicon' => 'rectangle-stack'],
                    ['key' => 'total_buku_dipinjam', 'label' => 'Sedang Dipinjam', 'sub' => 'Sedang berada di peminjam', 'icon' => 'bg-purple-50 text-purple-600', 'heroicon' => 'arrow-up-tray'],
                    ['key' => 'total_kategori', 'label' => 'Total Kategori', 'sub' => 'Klasifikasi subjek buku', 'icon' => 'bg-amber-50 text-amber-600', 'heroicon' => 'tag'],
                    ['key' => 'stok_habis', 'label' => 'Stok Habis / Kritis', 'sub' => 'Perlu penambahan stok fisik', 'icon' => 'bg-red-50 text-red-600', 'heroicon' => 'exclamation-triangle'],
                ];
            @endphp

            @foreach ($metricCards as $metric)
                <div class="card">
                    <div class="flex items-center gap-4 p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $metric['icon'] }}">
                            <flux:icon :icon="$metric['heroicon']" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-muted-foreground">{{ $metric['label'] }}</p>
                            <p class="text-2xl font-bold {{ $metric['key'] === 'stok_habis' ? 'text-red-600' : '' }}">{{ $stats[$metric['key']] }}</p>
                            <p class="truncate text-[11px] text-muted-foreground/80">{{ $metric['sub'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            @php
                $quickNav = [
                    ['title' => 'Kelola Katalog Buku', 'desc' => 'Lihat seluruh koleksi buku, atur stok, filter kategori, atau ubah metadata buku.', 'url' => route('admin.books'), 'heroicon' => 'book-open'],
                    ['title' => 'Klasifikasi Kategori', 'desc' => 'Tambah kategori baru atau perbarui nama kategori untuk pengelompokan buku yang rapi.', 'url' => route('admin.categories'), 'heroicon' => 'tag'],
                    ['title' => 'Manajemen Pengguna', 'desc' => 'Pantau akun anggota perpustakaan dan atur izin akses pengguna aplikasi.', 'url' => route('admin.users'), 'heroicon' => 'users'],
                ];
            @endphp

            @foreach ($quickNav as $item)
                <a href="{{ $item['url'] }}" wire:navigate class="card group block p-6 transition hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                            <flux:icon :icon="$item['heroicon']" class="h-4 w-4" />
                        </span>
                        <flux:icon.arrow-right class="h-4 w-4 text-primary transition-transform group-hover:translate-x-1" />
                    </div>
                    <h3 class="text-base font-semibold">{{ $item['title'] }}</h3>
                    <p class="mt-1.5 text-sm text-muted-foreground">{{ $item['desc'] }}</p>
                </a>
            @endforeach
        </section>
    </div>
</div>
