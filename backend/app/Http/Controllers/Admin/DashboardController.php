<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Visit;

class DashboardController extends Controller
{
    public function index()
    {
        $books = Buku::withCount(['peminjaman as dipinjam_count' => function ($query) {
            $query->whereNull('tgl_pengembalian');
        }])->get();

        $stokHabis = $books->filter(fn ($b) => max(0, (int) $b->stok - (int) $b->dipinjam_count) <= 0)->count();

        $stats = [
            'total_judul_buku' => Buku::count(),
            'total_stok_buku' => (int) Buku::sum('stok'),
            'total_buku_dipinjam' => Peminjaman::whereNull('tgl_pengembalian')->count(),
            'total_kategori' => Kategori::count(),
            'stok_habis' => $stokHabis,
        ];

        $topUsers = Peminjaman::query()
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

        $topBooks = Peminjaman::query()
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

        $months = collect(range(11, 0))
            ->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        $monthlyLoans = $months->map(function ($month) {
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            return [
                'label' => $start->locale('id')->translatedFormat('M Y'),
                'total' => Peminjaman::whereBetween('tgl_peminjaman', [$start->toDateString(), $end->toDateString()])->count(),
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
            'topUsers',
            'topBooks',
            'monthlyLoans',
            'monthlyVisitors',
            'weeklyVisitors',
        ));
    }

    public function activities()
    {
        return response()->json(
            ActivityLog::with('user')
                ->latest()
                ->limit(10)
                ->get()
                ->map(fn ($activity) => [
                    'user' => $activity->user?->username ?? 'Pengguna',
                    'description' => $activity->description,
                    'time' => $activity->created_at->locale('id')->diffForHumans(),
                ])
        );
    }
}
