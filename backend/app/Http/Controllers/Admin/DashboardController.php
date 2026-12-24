<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Visit;

class DashboardController extends Controller
{
    public function index()
    {
        // Buku "habis" = stok <= jumlah peminjaman aktif (definisi sama dengan filter di Kelola Buku).
        // Dihitung langsung di database, tanpa memuat seluruh buku ke memori.
        $bukuTable = (new Buku)->getTable();
        $pinjamTable = (new Peminjaman)->getTable();

        $stokHabis = Buku::whereRaw(
            "{$bukuTable}.stok <= (select count(*) from {$pinjamTable} where {$pinjamTable}.buku_id = {$bukuTable}.id and {$pinjamTable}.tgl_pengembalian is null)"
        )->count();

        $stats = [
            'total_judul_buku' => Buku::count(),
            'total_stok_buku' => (int) Buku::sum('stok'),
            'total_buku_dipinjam' => Peminjaman::whereNull('tgl_pengembalian')->count(),
            'total_pengguna' => User::count(),
            'stok_habis' => $stokHabis,
        ];

        $topBooks = Peminjaman::query()
            ->select('buku_id')
            ->selectRaw('COUNT(*) as total')
            ->with('buku:id,judul,penulis,cover_id,isbn')
            ->groupBy('buku_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'title' => $row->buku?->judul ?? 'Tidak diketahui',
                'author' => $row->buku?->penulis,
                'cover' => $row->buku?->coverUrl('S'),
                'total' => (int) $row->total,
            ])
            ->toArray();

        $loans = [
            'daily' => $this->loanSeries('daily'),
            'weekly' => $this->loanSeries('weekly'),
            'monthly' => $this->loanSeries('monthly'),
        ];

        $visitors = [
            'daily' => $this->visitorSeries('daily'),
            'weekly' => $this->visitorSeries('weekly'),
            'monthly' => $this->visitorSeries('monthly'),
        ];

        $loanTotals = collect($loans)
            ->map(fn (array $rows) => array_sum(array_column($rows, 'total')))
            ->all();

        $activities = $this->latestActivities();

        return view('admin.dashboard', compact('stats', 'topBooks', 'loans', 'visitors', 'loanTotals', 'activities'));
    }

    public function activities()
    {
        return response()->json($this->latestActivities());
    }

    private function latestActivities()
    {
        // Hanya aktivitas pengguna (role pengguna), aktivitas admin tidak ditampilkan.
        return ActivityLog::with('user:id,username,role,foto_profil')
            ->whereHas('user', fn ($query) => $query->where('role', 'pengguna'))
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($activity) => [
                'user' => $activity->user?->username ?? 'Pengguna',
                'photo' => $activity->user?->fotoProfilUrl(),
                'description' => $activity->description,
                'time' => $activity->created_at->locale('id')->diffForHumans(),
            ])
            ->all();
    }

    /**
     * Bucket waktu per mode. daily = 7 hari, weekly = 8 minggu, monthly = 12 bulan.
     *
     * @return array<int, array{start: \Illuminate\Support\Carbon, end: \Illuminate\Support\Carbon, label: string}>
     */
    private function buckets(string $mode): array
    {
        if ($mode === 'daily') {
            return collect(range(6, 0))->map(function (int $i) {
                $day = now()->startOfDay()->subDays($i);

                return ['start' => $day, 'end' => $day->copy()->endOfDay(), 'label' => $day->format('d/m')];
            })->all();
        }

        if ($mode === 'weekly') {
            return collect(range(7, 0))->map(function (int $i) {
                $start = now()->startOfWeek()->subWeeks($i);

                return ['start' => $start->copy()->startOfDay(), 'end' => $start->copy()->endOfWeek(), 'label' => $start->format('d/m')];
            })->all();
        }

        return collect(range(11, 0))->map(function (int $i) {
            $start = now()->startOfMonth()->subMonths($i);

            return ['start' => $start, 'end' => $start->copy()->endOfMonth(), 'label' => $start->locale('id')->translatedFormat('M Y')];
        })->all();
    }

    private function loanSeries(string $mode): array
    {
        return array_map(fn (array $bucket) => [
            'label' => $bucket['label'],
            // Kolom tgl_peminjaman bertipe date, jadi batas bawah harus string tanggal
            // (pembanding string 'Y-m-d' vs 'Y-m-d 00:00:00' di SQLite menghapus hari pertama).
            // Batas atas tetap Carbon agar hari terakhir bucket selalu ikut terhitung.
            'total' => Peminjaman::whereBetween('tgl_peminjaman', [$bucket['start']->toDateString(), $bucket['end']])->count(),
        ], $this->buckets($mode));
    }

    private function visitorSeries(string $mode): array
    {
        return array_map(fn (array $bucket) => [
            'label' => $bucket['label'],
            'total' => Visit::whereBetween('visited_on', [$bucket['start']->toDateString(), $bucket['end']->toDateString()])->count(),
        ], $this->buckets($mode));
    }
}