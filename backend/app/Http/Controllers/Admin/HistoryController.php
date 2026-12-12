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

    public function export(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $this->normalizeStatus($request->query('status', 'all'));

        $loans = $this->filteredQuery($search, $status)
            ->orderByDesc('tgl_peminjaman')
            ->orderByDesc('id')
            ->get();

        // Cegah CSV injection: nilai yang diawali karakter formula diberi prefix apostrof.
        $safe = fn ($value) => preg_match('/^[=+\-@\t]/', (string) $value) ? "'".$value : $value;

        return response()->streamDownload(function () use ($loans, $safe) {
            $out = fopen('php://output', 'w');

            // BOM UTF-8 agar Excel membaca karakter Indonesia dengan benar.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['ID', 'Peminjam', 'Email', 'Judul Buku', 'Penulis', 'ISBN', 'Kategori', 'Tanggal Pinjam', 'Batas Kembali', 'Tanggal Kembali', 'Status']);

            foreach ($loans as $loan) {
                fputcsv($out, [
                    $loan->id,
                    $safe($loan->user?->username ?? '-'),
                    $safe($loan->user?->email ?? '-'),
                    $safe($loan->buku?->judul ?? '-'),
                    $safe($loan->buku?->penulis ?? '-'),
                    $safe($loan->buku?->isbn ?? '-'),
                    $safe($loan->buku?->kategori?->nama_kategori ?? '-'),
                    Carbon::parse($loan->tgl_peminjaman)->format('Y-m-d'),
                    Carbon::parse($loan->batas_peminjaman)->format('Y-m-d'),
                    $loan->tgl_pengembalian ? Carbon::parse($loan->tgl_pengembalian)->format('Y-m-d') : '-',
                    $this->statusOf($loan),
                ]);
            }

            fclose($out);
        }, 'riwayat-peminjaman-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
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
