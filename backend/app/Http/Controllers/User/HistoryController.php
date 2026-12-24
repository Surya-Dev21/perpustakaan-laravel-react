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
        $userId = auth()->id();

        $status = (string) $request->query('status', 'semua');
        if (! in_array($status, ['semua', 'aktif', 'selesai'], true)) {
            $status = 'semua';
        }

        $sort = (string) $request->query('sort', 'terbaru');
        if (! in_array($sort, ['terbaru', 'terlama'], true)) {
            $sort = 'terbaru';
        }

        $dari = $this->parseDateInput($request->query('dari'));
        $sampai = $this->parseDateInput($request->query('sampai'));

        if ($dari && $sampai && $dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $totalCount = Peminjaman::where('user_id', $userId)->count();
        $aktifCount = Peminjaman::where('user_id', $userId)->whereNull('tgl_pengembalian')->count();
        $selesaiCount = max(0, $totalCount - $aktifCount);

        $summary = [
            'total' => $totalCount,
            'aktif' => $aktifCount,
            'selesai' => $selesaiCount,
        ];

        $query = Peminjaman::with(['buku.kategori'])
            ->where('user_id', $userId);

        if ($status === 'aktif') {
            $query->whereNull('tgl_pengembalian');
        } elseif ($status === 'selesai') {
            $query->whereNotNull('tgl_pengembalian');
        }

        if ($dari) {
            $query->whereDate('tgl_peminjaman', '>=', $dari);
        }

        if ($sampai) {
            $query->whereDate('tgl_peminjaman', '<=', $sampai);
        }

        if ($sort === 'terlama') {
            $query->orderBy('tgl_peminjaman')->orderBy('id');
        } else {
            $query->orderByDesc('tgl_peminjaman')->orderByDesc('id');
        }

        $loans = $query->paginate(10)->withQueryString()->through(fn (Peminjaman $peminjaman) => [
            'id' => $peminjaman->id,
            'buku_id' => $peminjaman->buku_id,
            'judul' => $peminjaman->buku?->judul ?? '-',
            'penulis' => $peminjaman->buku?->penulis ?: 'Penulis tidak diketahui',
            'cover_url' => $peminjaman->buku?->coverUrl('M'),
            'detail_url' => route('buku.detail', $peminjaman->buku_id),
            'tgl_peminjaman' => Carbon::parse($peminjaman->tgl_peminjaman)->locale('id')->translatedFormat('d M Y'),
            'batas_peminjaman' => Carbon::parse($peminjaman->batas_peminjaman)->locale('id')->translatedFormat('d M Y'),
            'tgl_pengembalian' => $peminjaman->tgl_pengembalian
                ? Carbon::parse($peminjaman->tgl_pengembalian)->locale('id')->translatedFormat('d M Y')
                : null,
            'aktif' => is_null($peminjaman->tgl_pengembalian),
            'pernah_terlambat' => $peminjaman->tgl_pengembalian
                ? Carbon::parse($peminjaman->tgl_pengembalian)->gt(Carbon::parse($peminjaman->batas_peminjaman))
                : false,
        ]);

        return view('pages.user.history', compact('loans', 'status', 'sort', 'dari', 'sampai', 'summary'));
    }

    private function parseDateInput(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($value))->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
