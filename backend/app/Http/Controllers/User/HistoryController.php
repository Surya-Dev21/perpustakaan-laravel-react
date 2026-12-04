<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;

class HistoryController extends Controller
{
    public function index()
    {
        $loans = Peminjaman::with(['buku.kategori'])
            ->where('user_id', auth()->id())
            ->orderByDesc('tgl_peminjaman')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Peminjaman $peminjaman) => [
                'id' => $peminjaman->id,
                'judul' => $peminjaman->buku?->judul ?? '-',
                'penulis' => $peminjaman->buku?->penulis ?? '-',
                'tgl_peminjaman' => Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y'),
                'batas_peminjaman' => Carbon::parse($peminjaman->batas_peminjaman)->format('d M Y'),
                'tgl_pengembalian' => $peminjaman->tgl_pengembalian
                    ? Carbon::parse($peminjaman->tgl_pengembalian)->format('d M Y')
                    : null,
                'aktif' => is_null($peminjaman->tgl_pengembalian),
            ]);

        return view('pages.user.history', compact('loans'));
    }
}
