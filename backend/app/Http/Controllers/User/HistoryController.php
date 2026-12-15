<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'semua');

        if (! in_array($status, ['semua', 'aktif', 'selesai'], true)) {
            $status = 'semua';
        }

        $query = Peminjaman::with(['buku.kategori'])
            ->where('user_id', auth()->id())
            ->orderByDesc('tgl_peminjaman')
            ->orderByDesc('id');

        if ($status === 'aktif') {
            $query->whereNull('tgl_pengembalian');
        } elseif ($status === 'selesai') {
            $query->whereNotNull('tgl_pengembalian');
        }

        $loans = $query->paginate(10)->withQueryString()->through(fn (Peminjaman $peminjaman) => [
            'id' => $peminjaman->id,
            'buku_id' => $peminjaman->buku_id,
            'judul' => $peminjaman->buku?->judul ?? '-',
            'penulis' => $peminjaman->buku?->penulis ?? '-',
            'tgl_peminjaman' => Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y'),
            'batas_peminjaman' => Carbon::parse($peminjaman->batas_peminjaman)->format('d M Y'),
            'tgl_pengembalian' => $peminjaman->tgl_pengembalian
                ? Carbon::parse($peminjaman->tgl_pengembalian)->format('d M Y')
                : null,
            'aktif' => is_null($peminjaman->tgl_pengembalian),
            'pernah_terlambat' => $peminjaman->tgl_pengembalian
                ? Carbon::parse($peminjaman->tgl_pengembalian)->gt(Carbon::parse($peminjaman->batas_peminjaman))
                : false,
        ]);

        return view('pages.user.history', compact('loans', 'status'));
    }
}
