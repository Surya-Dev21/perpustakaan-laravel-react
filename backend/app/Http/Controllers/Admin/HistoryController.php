<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HistoryController extends Controller
{
    /** Status filter yang dikenal halaman riwayat. */
    private const STATUSES = ['all', 'active', 'returned', 'overdue'];

    /** Label filter status untuk ringkasan dokumen cetak. */
    private const STATUS_LABELS = [
        'all' => 'Semua',
        'active' => 'Sedang Dipinjam',
        'returned' => 'Dikembalikan',
        'overdue' => 'Terlambat',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $this->normalizeStatus($request->query('status', 'all'));

        $loans = $this->filteredQuery($search, $status)
            ->orderByDesc('tgl_peminjaman')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.history.index', compact('loans', 'search', 'status'));
    }

    /**
     * Halaman preview PDF (HTML print-friendly) di tab baru.
     */
    public function preview(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $this->normalizeStatus($request->query('status', 'all'));

        $loans = $this->filteredQuery($search, $status)
            ->orderByDesc('tgl_peminjaman')
            ->orderByDesc('id')
            ->get();

        $rows = $loans->map(function (Peminjaman $loan) {
            $statusKey = $this->statusOf($loan);
            $batas = Carbon::parse($loan->batas_peminjaman)->startOfDay();
            $sisa = (int) now()->startOfDay()->diffInDays($batas, false);

            $statusLabel = match ($statusKey) {
                'returned' => 'Dikembalikan',
                'overdue' => 'Terlambat '.abs($sisa).' hari',
                default => 'Sedang Dipinjam',
            };

            return [
                'id' => $loan->id,
                'user_nama' => $loan->user?->username ?? '-',
                'user_email' => $loan->user?->email ?? '-',
                'judul' => $loan->buku?->judul ?? '-',
                'penulis' => $loan->buku?->penulis ?? '-',
                'isbn' => $loan->buku?->isbn ?? '-',
                'kategori' => $loan->buku?->kategori?->nama_kategori ?? '-',
                'tgl_peminjaman' => Carbon::parse($loan->tgl_peminjaman)->locale('id')->translatedFormat('d M Y'),
                'batas_peminjaman' => $batas->copy()->locale('id')->translatedFormat('d M Y'),
                'tgl_pengembalian' => $loan->tgl_pengembalian
                    ? Carbon::parse($loan->tgl_pengembalian)->locale('id')->translatedFormat('d M Y')
                    : '-',
                'status_key' => $statusKey,
                'status_label' => $statusLabel,
            ];
        });

        $filterStatusLabel = self::STATUS_LABELS[$status];
        $generatedAt = now()->locale('id')->translatedFormat('l, d F Y H:i');

        return view('admin.history.print', compact('rows', 'search', 'status', 'filterStatusLabel', 'generatedAt'));
    }

    private function filteredQuery(string $search, string $status): Builder
    {
        $query = Peminjaman::with(['user', 'buku.kategori']);

        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->whereHas('user', function ($u) use ($term) {
                    $u->where('username', 'like', $term)->orWhere('email', 'like', $term);
                })->orWhereHas('buku', function ($b) use ($term) {
                    $b->where('judul', 'like', $term)->orWhere('isbn', 'like', $term);
                });
            });
        }

        if ($status === 'active') {
            $query->whereNull('tgl_pengembalian');
        } elseif ($status === 'returned') {
            $query->whereNotNull('tgl_pengembalian');
        } elseif ($status === 'overdue') {
            $query->whereNull('tgl_pengembalian')
                ->whereDate('batas_peminjaman', '<', now()->toDateString());
        }

        return $query;
    }

    /**
     * Status turunan satu transaksi: returned | overdue | active.
     */
    private function statusOf(Peminjaman $loan): string
    {
        if ($loan->tgl_pengembalian !== null) {
            return 'returned';
        }

        return Carbon::parse($loan->batas_peminjaman)->startOfDay()->lessThan(now()->startOfDay())
            ? 'overdue'
            : 'active';
    }

    private function normalizeStatus(mixed $status): string
    {
        $status = (string) $status;

        return in_array($status, self::STATUSES, true) ? $status : 'all';
    }
}
