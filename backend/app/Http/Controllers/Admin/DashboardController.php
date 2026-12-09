<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

        $months = collect(range(11, 0))
            ->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        $monthlyLoans = $months->map(function ($month) {
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            return [
                'label' => $start->locale('id')->translatedFormat('M Y'),
                // Carbon (bukan toDateString) agar hari terakhir bulan tetap terhitung
                // jika kolom tgl_peminjaman bertipe datetime.
                'total' => Peminjaman::whereBetween('tgl_peminjaman', [$start, $end])->count(),
            ];
        })->values()->toArray();

        $monthlyVisitors = $months->map(function ($month) {
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            return [
                'label' => $start->locale('id')->translatedFormat('M Y'),
                'total' => Visit::whereBetween('visited_on', [$start->toDateString(), $end->toDateString()])->count(),
            ];
        })->values()->toArray();

        $weeklyVisitors = collect(range(7, 0))->map(function ($i) {
            $start = now()->startOfWeek()->subWeeks($i);
            $end = $start->copy()->endOfWeek();

            return [
                'label' => $start->format('d/m'),
                'total' => Visit::whereBetween('visited_on', [$start->toDateString(), $end->toDateString()])->count(),
            ];
        })->values()->toArray();

        return view('admin.dashboard', compact(
            'stats',
            'monthlyLoans',
            'monthlyVisitors',
            'weeklyVisitors',
        ));
    }
}