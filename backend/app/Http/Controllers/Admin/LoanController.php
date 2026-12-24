<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LoanController extends Controller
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
                    'tgl_peminjaman' => Carbon::parse($p->tgl_peminjaman)->locale('id')->translatedFormat('d M Y'),
                    'batas_peminjaman' => $batas->copy()->locale('id')->translatedFormat('d M Y'),
                    'hari' => $hari,
                    'terlambat' => $hari < 0,
                ];
            });

        return view('admin.loans.index', compact('loans'));
    }

    public function return(Request $request, Peminjaman $peminjaman)
    {
        if (! $peminjaman || $peminjaman->tgl_pengembalian) {
            return back()->with('error', 'Data peminjaman tidak ditemukan atau sudah dikembalikan.');
        }

        $peminjaman->update(['tgl_pengembalian' => now()->toDateString()]);

        return back()->with('success', "Peminjaman \"{$peminjaman->buku?->judul}\" oleh {$peminjaman->user?->username} berhasil diproses.");
    }

    public function extend(Request $request, Peminjaman $peminjaman)
    {
        if (! $peminjaman || $peminjaman->tgl_pengembalian) {
            return back()->with('error', 'Data peminjaman tidak ditemukan atau sudah dikembalikan.');
        }

        // Perpanjangan menambah 7 hari dari batas yang ada.
        // Buku yang sudah lewat batas tetap mendapat 7 hari penuh (dihitung dari hari ini).
        $batas = Carbon::parse($peminjaman->batas_peminjaman)->startOfDay();
        $hariIni = now()->startOfDay();

        if ($batas->lessThan($hariIni)) {
            $batas = $hariIni;
        }

        $peminjaman->update([
            'batas_peminjaman' => $batas->copy()->modify('+7 day')->toDateString(),
        ]);

        return back()->with('success', 'Batas peminjaman berhasil diperpanjang 7 hari.');
    }
}
