<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Dashboard Admin - Perpustakaan')] class extends Component
{
    public array $stats = [];
    public array $topUsers = [];
    public array $topBooks = [];
    public array $monthlyLoans = [];
    public array $visitorTrend = [];
    public array $browserStats = [];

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

        $this->topUsers = Peminjaman::query()
            ->select('user_id')
            ->selectRaw('COUNT(*) as total')
            ->with('user:id,username')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->user?->username ?? 'Tidak diketahui',
                'total' => (int) $row->total,
            ])
            ->toArray();

        $this->topBooks = Peminjaman::query()
            ->select('buku_id')
            ->selectRaw('COUNT(*) as total')
            ->with('buku:id,judul')
            ->groupBy('buku_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'title' => $row->buku?->judul ?? 'Tidak diketahui',
                'total' => (int) $row->total,
            ])
            ->toArray();

        $this->monthlyLoans = Peminjaman::query()
            ->selectRaw("DATE_FORMAT(tgl_peminjaman, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->bulan,
                'total' => (int) $row->total,
            ])
            ->toArray();

        $this->visitorTrend = DB::table('sessions')
            ->selectRaw('DATE(FROM_UNIXTIME(last_activity)) as tanggal, COUNT(*) as total')
            ->where('last_activity', '>=', now()->subDays(14)->timestamp)
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->tanggal,
                'total' => (int) $row->total,
            ])
            ->toArray();

        $this->browserStats = DB::table('sessions')
            ->whereNotNull('user_agent')
            ->pluck('user_agent')
            ->map(function ($agent) {
                return match (true) {
                    str_contains($agent, 'Edg') => 'Edge',
                    str_contains($agent, 'Chrome') => 'Chrome',
                    str_contains($agent, 'Firefox') => 'Firefox',
                    str_contains($agent, 'Safari') => 'Safari',
                    str_contains($agent, 'Opera') || str_contains($agent, 'OPR') => 'Opera',
                    default => 'Lainnya',
                };
            })
            ->countBy()
            ->sortDesc()
            ->toArray();
    }
}; ?>

<div>
    <div class="mx-auto max-w-7xl">
        <header
            class="mb-7 flex flex-wrap items-center justify-between gap-4"
            x-data="{ time: '' }"
            x-init="time = new Date().toLocaleString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' }); setInterval(() => { time = new Date().toLocaleString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' }); }, 1000)"
        >
            <div>
                <flux:heading size="xl">Halo, {{ auth()->user()->username ?? 'Admin' }}!</flux:heading>
                <flux:text class="mt-1 text-sm" x-text="time || 'Memuat waktu...'">Memuat waktu...</flux:text>
            </div>
        </header>

        <section class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 xl:gap-5">
            @php
                $metricCards = [
                    ['key' => 'total_judul_buku', 'label' => 'Total Judul Buku', 'sub' => 'Katalog judul terdaftar', 'icon' => 'bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400', 'heroicon' => 'book-open'],
                    ['key' => 'total_stok_buku', 'label' => 'Total Eksemplar Stok', 'sub' => 'Fisik buku keseluruhan', 'icon' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-400', 'heroicon' => 'rectangle-stack'],
                    ['key' => 'total_buku_dipinjam', 'label' => 'Sedang Dipinjam', 'sub' => 'Sedang berada di peminjam', 'icon' => 'bg-purple-50 text-purple-600 dark:bg-purple-950/40 dark:text-purple-400', 'heroicon' => 'arrow-up-tray'],
                    ['key' => 'total_kategori', 'label' => 'Total Kategori', 'sub' => 'Klasifikasi subjek buku', 'icon' => 'bg-amber-50 text-amber-600 dark:bg-amber-950/40 dark:text-amber-400', 'heroicon' => 'tag'],
                    ['key' => 'stok_habis', 'label' => 'Stok Habis', 'sub' => 'Perlu penambahan stok fisik', 'icon' => 'bg-red-50 text-red-600 dark:bg-red-950/40 dark:text-red-400', 'heroicon' => 'exclamation-triangle'],
                ];
            @endphp

            @foreach ($metricCards as $metric)
                <flux:card class="p-5 shadow-sm dark:shadow-none sm:p-6">
                    <div class="flex items-center gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $metric['icon'] }}">
                            <flux:icon :icon="$metric['heroicon']" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-muted-foreground">{{ $metric['label'] }}</p>
                            <p class="text-2xl font-bold {{ $metric['key'] === 'stok_habis' ? 'text-red-600 dark:text-red-400' : '' }}">{{ $stats[$metric['key']] }}</p>
                            <p class="truncate text-[11px] text-muted-foreground">{{ $metric['sub'] }}</p>
                        </div>
                    </div>
                </flux:card>
            @endforeach
        </section>

        <section class="mt-6 grid gap-5 lg:grid-cols-2 xl:gap-6">
            <flux:card class="p-5 shadow-sm dark:shadow-none sm:p-6">
                <flux:heading size="lg">Pengguna Paling Aktif</flux:heading>
                <flux:text class="mt-1 text-sm">5 pengguna dengan peminjaman terbanyak.</flux:text>

                <div class="mt-4 space-y-3">
                    @forelse ($topUsers as $index => $user)
                        <div class="flex items-center justify-between gap-3 border-b border-border/60 py-2.5 last:border-0 last:pb-0 first:pt-0">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-semibold text-primary">
                                    {{ $index + 1 }}
                                </span>
                                <span class="truncate text-sm font-medium">{{ $user['name'] }}</span>
                            </div>
                            <flux:badge color="zinc">{{ $user['total'] }} pinjam</flux:badge>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-border/70 bg-muted/20 px-4 py-5 text-center text-sm text-muted-foreground">
                            Belum ada data peminjaman.
                        </div>
                    @endforelse
                </div>
            </flux:card>

            <flux:card class="p-5 shadow-sm dark:shadow-none sm:p-6">
                <flux:heading size="lg">Buku Paling Sering Dipinjam</flux:heading>
                <flux:text class="mt-1 text-sm">5 buku dengan frekuensi peminjaman tertinggi.</flux:text>

                <div class="mt-4 space-y-3">
                    @forelse ($topBooks as $index => $book)
                        <div class="flex items-center justify-between gap-3 border-b border-border/60 py-2.5 last:border-0 last:pb-0 first:pt-0">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-semibold text-primary">
                                    {{ $index + 1 }}
                                </span>
                                <span class="truncate text-sm font-medium">{{ $book['title'] }}</span>
                            </div>
                            <flux:badge color="zinc">{{ $book['total'] }} pinjam</flux:badge>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-border/70 bg-muted/20 px-4 py-5 text-center text-sm text-muted-foreground">
                            Belum ada data peminjaman.
                        </div>
                    @endforelse
                </div>
            </flux:card>
        </section>

        <section class="mt-6 grid gap-5 lg:grid-cols-2 xl:gap-6">
            <flux:card class="p-5 shadow-sm dark:shadow-none sm:p-6">
                <flux:heading size="lg">Peminjaman per Bulan</flux:heading>
                <flux:text class="mt-1 text-xs text-muted-foreground">Total transaksi peminjaman dalam 6 bulan terakhir.</flux:text>
                <div
                    class="mt-5 h-60 xl:h-64"
                    x-data="lineChart({
                        labels: @js(collect($monthlyLoans)->pluck('label')->all()),
                        values: @js(collect($monthlyLoans)->pluck('total')->all()),
                        label: 'Peminjaman'
                    })"
                >
                    <canvas x-ref="canvas"></canvas>
                </div>
            </flux:card>

            <flux:card class="p-5 shadow-sm dark:shadow-none sm:p-6">
                <flux:heading size="lg">Visitors 14 Hari</flux:heading>
                <flux:text class="mt-1 text-xs text-muted-foreground">Jumlah sesi aktif per hari.</flux:text>
                <div
                    class="mt-5 h-60 xl:h-64"
                    x-data="lineChart({
                        labels: @js(collect($visitorTrend)->pluck('label')->all()),
                        values: @js(collect($visitorTrend)->pluck('total')->all()),
                        label: 'Visitors'
                    })"
                >
                    <canvas x-ref="canvas"></canvas>
                </div>
            </flux:card>

            <flux:card class="p-5 shadow-sm dark:shadow-none lg:col-span-2 sm:p-6">
                <flux:heading size="lg">Browser</flux:heading>
                <flux:text class="mt-1 text-xs text-muted-foreground">Distribusi browser dari sesi yang tercatat.</flux:text>
                <div
                    class="mt-5 h-60 xl:h-64"
                    x-data="barChart({
                        labels: @js(array_keys($browserStats)),
                        values: @js(array_values($browserStats)),
                        label: 'Sessions'
                    })"
                >
                    <canvas x-ref="canvas"></canvas>
                </div>
            </flux:card>
        </section>
    </div>
</div>
