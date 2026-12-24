<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;

class BorrowedController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();

        $loans = Peminjaman::with(['buku.kategori'])
            ->where('user_id', auth()->id())
            ->whereNull('tgl_pengembalian')
            ->orderBy('batas_peminjaman')
            ->orderBy('id')
            ->get()
            ->map(function (Peminjaman $peminjaman) use ($today) {
                $mulai = Carbon::parse($peminjaman->tgl_peminjaman)->startOfDay();
                $batas = Carbon::parse($peminjaman->batas_peminjaman)->startOfDay();
                $hari = (int) $today->diffInDays($batas, false);

                $totalHari = max(1, (int) $mulai->diffInDays($batas));
                $berjalan = max(0, (int) $mulai->diffInDays($today));
                $progress = (int) min(100, round(($berjalan / $totalHari) * 100));

                $statusKey = match (true) {
                    $hari < 0 => 'terlambat',
                    $hari <= 2 => 'segera',
                    default => 'aman',
                };

                return [
                    'id' => $peminjaman->id,
                    'buku_id' => $peminjaman->buku_id,
                    'judul' => $peminjaman->buku?->judul ?? '-',
                    'penulis' => $peminjaman->buku?->penulis ?: 'Penulis tidak diketahui',
                    'kategori' => $peminjaman->buku?->kategori?->nama_kategori ?? 'Tanpa kategori',
                    'cover_url' => $peminjaman->buku?->coverUrl('M'),
                    'detail_url' => route('buku.detail', $peminjaman->buku_id),
                    'tgl_peminjaman' => $mulai->locale('id')->translatedFormat('d M Y'),
                    'batas_peminjaman' => $batas->locale('id')->translatedFormat('d M Y'),
                    'hari' => $hari,
                    'terlambat' => $hari < 0,
                    'progress' => $progress,
                    'status_key' => $statusKey,
                ];
            })
            ->values();

        $maxLoans = Peminjaman::MAX_ACTIVE_LOANS;
        $total = $loans->count();

        $summary = [
            'total' => $total,
            'max' => $maxLoans,
            'remaining' => max(0, $maxLoans - $total),
            'segera' => $loans->where('status_key', 'segera')->count(),
            'terlambat' => $loans->where('status_key', 'terlambat')->count(),
            'aman' => $loans->where('status_key', 'aman')->count(),
        ];

        return view('pages.user.borrowed', compact('loans', 'summary'));
    }
}
