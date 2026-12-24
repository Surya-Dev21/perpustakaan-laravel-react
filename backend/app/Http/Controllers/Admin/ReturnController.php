<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReturnController extends Controller
{
    public function index()
    {
        $loans = Peminjaman::with(['user', 'buku'])
            ->whereNull('tgl_pengembalian')
            ->orderBy('batas_peminjaman')
            ->get()
            ->map(function (Peminjaman $p) {
                $batas = Carbon::parse($p->batas_peminjaman);
                $hari = (int) now()->startOfDay()->diffInDays($batas, false);

                return [
                    'id' => $p->id,
                    'user_nama' => $p->user?->username ?? '-',
                    'user_email' => $p->user?->email ?? '-',
                    'user_foto' => $p->user?->fotoProfilUrl(),
                    'judul' => $p->buku?->judul ?? '-',
                    'isbn' => $p->buku?->isbn ?? '-',
                    'penulis' => $p->buku?->penulis ?? '-',
                    'tgl_peminjaman' => Carbon::parse($p->tgl_peminjaman)->locale('id')->translatedFormat('d M Y'),
                    'batas_peminjaman' => $batas->copy()->locale('id')->translatedFormat('d M Y'),
                    'hari' => $hari,
                    'terlambat' => $hari < 0,
                ];
            });

        return view('admin.returns.index', compact('loans'));
    }

    public function process(Request $request, Peminjaman $peminjaman)
    {
        if (! $peminjaman || $peminjaman->tgl_pengembalian) {
            return back()->with('error', 'Data peminjaman tidak ditemukan atau sudah dikembalikan.');
        }

        $peminjaman->update(['tgl_pengembalian' => now()->toDateString()]);

        return back()->with('success', "Buku \"{$peminjaman->buku?->judul}\" telah dikembalikan oleh {$peminjaman->user?->username}.");
    }
}
