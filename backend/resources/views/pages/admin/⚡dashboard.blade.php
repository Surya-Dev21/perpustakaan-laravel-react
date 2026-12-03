<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Carbon\Carbon;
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
    public string $monthlyAria = '';
    public string $visitorAria = '';

    public function mount()
    {
        $books = Buku::withCount(['peminjaman as dipinjam_count' => function ($query) {
            $query->whereNull('tgl_pengembalian');
        }])->get();

        $stokHabis = $books->filter(fn ($b) => max(0, (int) $b->stok - (int) $b->dipinjam_count) <= 0)->count();

        $this->stats = [
            'total_judul_buku' => Buku::count(),
            'total_stok_buku' => (int) Buku::sum('stok'),
            'total_buku_dipinjam' => Peminjaman::whereNull('tgl_pengembalian')->count(),
            'total_kategori' => Kategori::count(),
            'stok_habis' => $stokHabis,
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
                'label' => Carbon::create((int) substr($row->bulan, 0, 4), (int) substr($row->bulan, 5, 2), 1)
                    ->locale('id')
                    ->isoFormat('MMM YYYY'),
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
                'label' => Carbon::parse($row->tanggal)->locale('id')->isoFormat('D MMM'),
                'total' => (int) $row->total,
            ])
            ->toArray();

        $this->monthlyAria = $this->trendSummary('Grafik total peminjaman per bulan', $this->monthlyLoans, 'pinjaman');
        $this->visitorAria = $this->trendSummary('Grafik jumlah visitor 14 hari terakhir', $this->visitorTrend, 'sesi');
    }

    /**
     * Ringkasan tren untuk pembaca layar: rentang periode, total, tertinggi, terendah.
     */
    private function trendSummary(string $title, array $rows, string $unit): string
    {
        if ($rows === []) {
            return "{$title}: belum ada data.";
        }

        $labels = array_column($rows, 'label');
        $totals = array_column($rows, 'total');

        return sprintf(
            '%s. %d periode, %s sampai %s. Total %d %s, tertinggi %d, terendah %d.',
            $title,
            count($rows),
            $labels[0],
            $labels[count($labels) - 1],
            array_sum($totals),
            $unit,
            max($totals),
            min($totals),
        );
    }
}; ?>

<div>
    <div class="mx-auto max-w-7xl space-y-8">
        {{-- Sapaan + jam real-time --}}
        <header class="flex flex-wrap items-center justify-between gap-4" x-data="liveClock">
            <div class="space-y-1">
                <flux:heading size="xl" level="1" class="font-bold tracking-tight">
                    Halo, {{ auth()->user()->username ?? 'Admin' }}!
                </flux:heading>
                <div class="relative h-5 text-sm font-medium text-muted-foreground">
                    <span class="absolute inset-0" x-show="!time" x-transition.opacity.duration.300ms>Memuat waktu...</span>
                    <span class="absolute inset-0" x-show="time" x-transition.opacity.duration.300ms x-text="time"></span>
                </div>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-700 transition-colors duration-200 hover:bg-emerald-500/15 dark:border-emerald-400/20 dark:bg-emerald-400/10 dark:text-emerald-400">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-500 opacity-75 motion-reduce:hidden"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                </span>
                Sistem Aktif
            </span>
        </header>

        {{-- Kartu ringkasan --}}
        <section class="grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3 lg:gap-6 xl:grid-cols-5">
            @php
                $metricCards = [
                    ['key' => 'total_judul_buku', 'label' => 'Total Judul Buku', 'sub' => 'Katalog terdaftar', 'tone' => 'from-blue-500/15 to-blue-500/5 text-blue-600 dark:text-blue-400', 'heroicon' => 'book-open'],
                    ['key' => 'total_stok_buku', 'label' => 'Total Eksemplar Stok', 'sub' => 'Fisik keseluruhan', 'tone' => 'from-emerald-500/15 to-emerald-500/5 text-emerald-600 dark:text-emerald-400', 'heroicon' => 'rectangle-stack'],
                    ['key' => 'total_buku_dipinjam', 'label' => 'Sedang Dipinjam', 'sub' => 'Berada di peminjam', 'tone' => 'from-violet-500/15 to-violet-500/5 text-violet-600 dark:text-violet-400', 'heroicon' => 'arrow-up-tray'],
                    ['key' => 'total_kategori', 'label' => 'Total Kategori', 'sub' => 'Klasifikasi subjek', 'tone' => 'from-amber-500/15 to-amber-500/5 text-amber-600 dark:text-amber-400', 'heroicon' => 'tag'],
                    ['key' => 'stok_habis', 'label' => 'Stok Habis', 'sub' => 'Perlu restock', 'tone' => 'from-rose-500/15 to-rose-500/5 text-rose-600 dark:text-rose-400', 'heroicon' => 'exclamation-triangle'],
                ];
            @endphp

            @foreach ($metricCards as $metric)
                <flux:card
                    class="dash-reveal group relative overflow-hidden p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg motion-reduce:hover:translate-y-0 dark:shadow-none sm:p-6"
                    style="animation-delay: {{ $loop->index * 60 }}ms"
                >
                    <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-gradient-to-br from-primary/10 to-transparent blur-2xl transition-transform duration-500 group-hover:scale-150 dark:from-white/5"></div>

                    <div class="relative flex items-center gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $metric['tone'] }} transition-transform duration-300 group-hover:scale-110 motion-reduce:group-hover:scale-100">
                            <flux:icon :icon="$metric['heroicon']" class="h-6 w-6" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ $metric['label'] }}</p>
                            <p class="text-2xl font-extrabold tracking-tight tabular-nums {{ $metric['key'] === 'stok_habis' ? 'text-red-600 dark:text-red-400' : 'text-foreground' }}">
                                {{ number_format($stats[$metric['key']], 0, ',', '.') }}
                            </p>
                            <p class="truncate text-xs font-medium text-muted-foreground">{{ $metric['sub'] }}</p>
                        </div>
                    </div>
                </flux:card>
            @endforeach
        </section>

        {{-- Top 5 pengguna & buku --}}
        <section class="grid gap-4 sm:gap-5 lg:grid-cols-2 lg:gap-6">
            <flux:card class="dash-reveal p-5 transition-all duration-300 hover:shadow-lg dark:shadow-none sm:p-6" style="animation-delay: 300ms">
                <div class="mb-4 border-b border-border/50 pb-4">
                    <flux:heading size="lg" level="2" class="font-bold">Pengguna Paling Aktif</flux:heading>
                    <flux:text class="mt-0.5 text-xs text-muted-foreground">5 pengguna dengan frekuensi peminjaman tertinggi.</flux:text>
                </div>

                <div class="space-y-1">
                    @forelse ($topUsers as $index => $user)
                        <div class="group flex items-center justify-between gap-3 rounded-xl px-2 py-2.5 transition-colors duration-200 hover:bg-muted/60">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-xs font-bold tabular-nums text-primary transition-transform duration-200 group-hover:scale-110 motion-reduce:group-hover:scale-100">
                                    {{ $index + 1 }}
                                </span>
                                <span class="truncate text-sm font-semibold text-foreground">{{ $user['name'] }}</span>
                            </div>
                            <flux:badge color="zinc" class="font-medium tabular-nums">{{ $user['total'] }} pinjam</flux:badge>
                        </div>
                    @empty
                        <div class="dash-reveal rounded-2xl border border-dashed border-border/80 bg-muted/20 px-4 py-8 text-center text-sm text-muted-foreground">
                            <p class="font-medium">Belum ada data peminjaman.</p>
                            <flux:link href="{{ route('admin.loans') }}" wire:navigate class="mt-2 inline-block rounded font-semibold transition-all duration-200 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none">
                                Lihat halaman peminjaman →
                            </flux:link>
                        </div>
                    @endforelse
                </div>
            </flux:card>

            <flux:card class="dash-reveal p-5 transition-all duration-300 hover:shadow-lg dark:shadow-none sm:p-6" style="animation-delay: 360ms">
                <div class="mb-4 border-b border-border/50 pb-4">
                    <flux:heading size="lg" level="2" class="font-bold">Buku Paling Sering Dipinjam</flux:heading>
                    <flux:text class="mt-0.5 text-xs text-muted-foreground">5 buku dengan frekuensi peminjaman tertinggi.</flux:text>
                </div>

                <div class="space-y-1">
                    @forelse ($topBooks as $index => $book)
                        <div class="group flex items-center justify-between gap-3 rounded-xl px-2 py-2.5 transition-colors duration-200 hover:bg-muted/60">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-xs font-bold tabular-nums text-primary transition-transform duration-200 group-hover:scale-110 motion-reduce:group-hover:scale-100">
                                    {{ $index + 1 }}
                                </span>
                                <span class="truncate text-sm font-semibold text-foreground">{{ $book['title'] }}</span>
                            </div>
                            <flux:badge color="zinc" class="font-medium tabular-nums">{{ $book['total'] }} pinjam</flux:badge>
                        </div>
                    @empty
                        <div class="dash-reveal rounded-2xl border border-dashed border-border/80 bg-muted/20 px-4 py-8 text-center text-sm text-muted-foreground">
                            <p class="font-medium">Belum ada data peminjaman.</p>
                            <flux:link href="{{ route('admin.loans') }}" wire:navigate class="mt-2 inline-block rounded font-semibold transition-all duration-200 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none">
                                Lihat halaman peminjaman →
                            </flux:link>
                        </div>
                    @endforelse
                </div>
            </flux:card>
        </section>

        {{-- Grafik tren --}}
        <section class="grid gap-4 sm:gap-5 lg:grid-cols-2 lg:gap-6">
            <flux:card class="dash-reveal p-5 transition-all duration-300 hover:shadow-lg dark:shadow-none sm:p-6" style="animation-delay: 420ms">
                <div class="mb-4 border-b border-border/50 pb-4">
                    <flux:heading size="lg" level="2" class="font-bold">Tren Peminjaman Buku</flux:heading>
                    <flux:text class="mt-0.5 text-xs text-muted-foreground">Total transaksi peminjaman dalam 6 bulan terakhir.</flux:text>
                </div>
                <div
                    class="h-60 xl:h-64"
                    x-data="lineChart({
                        labels: @js(collect($monthlyLoans)->pluck('label')->all()),
                        values: @js(collect($monthlyLoans)->pluck('total')->all()),
                        label: 'Peminjaman'
                    })"
                >
                    <canvas x-ref="canvas" role="img" aria-label="{{ $monthlyAria }}"></canvas>
                </div>
            </flux:card>

            <flux:card class="dash-reveal p-5 transition-all duration-300 hover:shadow-lg dark:shadow-none sm:p-6" style="animation-delay: 480ms">
                <div class="mb-4 border-b border-border/50 pb-4">
                    <flux:heading size="lg" level="2" class="font-bold">Tren Pengunjung</flux:heading>
                    <flux:text class="mt-0.5 text-xs text-muted-foreground">Jumlah sesi aktif per hari.</flux:text>
                </div>

                @if (count($visitorTrend) >= 4)
                    <div
                        class="h-60 xl:h-64"
                        x-data="lineChart({
                            labels: @js(collect($visitorTrend)->pluck('label')->all()),
                            values: @js(collect($visitorTrend)->pluck('total')->all()),
                            label: 'Visitors'
                        })"
                    >
                        <canvas x-ref="canvas" role="img" aria-label="{{ $visitorAria }}"></canvas>
                    </div>
                @else
                    <div class="dash-reveal flex h-60 flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-border/80 bg-muted/20 px-4 text-center xl:h-64">
                        <flux:icon icon="chart-bar" class="h-8 w-8 text-muted-foreground/60 motion-safe:animate-bounce" />
                        <p class="text-sm font-semibold">Data visitor belum cukup</p>
                        <p class="text-xs text-muted-foreground">Minimal 4 hari data diperlukan agar tren terlihat jelas.</p>
                    </div>
                @endif
            </flux:card>
        </section>
    </div>
</div>
