<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;

class BorrowedController extends Controller
{
    public function index()
    {
        $loans = Peminjaman::with(['buku.kategori'])
            ->where('user_id', auth()->id())
            ->whereNull('tgl_pengembalian')
            ->orderBy('batas_peminjaman')
            ->get()
            ->map(function (Peminjaman $peminjaman) {
                $batas = Carbon::parse($peminjaman->batas_peminjaman)->startOfDay();
                $hari = (int) now()->startOfDay()->diffInDays($batas, false);

                return [
                    'id' => $peminjaman->id,
                    'buku_id' => $peminjaman->buku_id,
                    'judul' => $peminjaman->buku?->judul ?? '-',
                    'penulis' => $peminjaman->buku?->penulis ?? '-',
                    'kategori' => $peminjaman->buku?->kategori?->nama_kategori ?? '-',
                    'tgl_peminjaman' => Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y'),
                    'batas_peminjaman' => $batas->format('d M Y'),
                    'hari' => $hari,
                    'terlambat' => $hari < 0,
                ];
            });

        $summary = [
            'total' => $loans->count(),
            'segera' => $loans->where('terlambat', false)->where('hari', '<=', 2)->count(),
            'terlambat' => $loans->where('terlambat', true)->count(),
        ];

        return view('pages.user.borrowed', compact('loans', 'summary'));
    }
}
