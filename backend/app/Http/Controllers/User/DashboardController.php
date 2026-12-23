<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $today = now()->startOfDay();

        $activeLoans = Peminjaman::with(['buku.kategori'])
            ->where('user_id', $user->id)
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

                return [
                    'id' => $peminjaman->id,
                    'buku_id' => $peminjaman->buku_id,
                    'judul' => $peminjaman->buku?->judul ?? '-',
                    'penulis' => $peminjaman->buku?->penulis ?? '-',
                    'kategori' => $peminjaman->buku?->kategori?->nama_kategori ?? 'Tanpa kategori',
                    'cover_url' => $peminjaman->buku?->coverUrl('M'),
                    'tgl_peminjaman' => $mulai->locale('id')->translatedFormat('d M Y'),
                    'batas_peminjaman' => $batas->locale('id')->translatedFormat('d M Y'),
                    'hari' => $hari,
                    'terlambat' => $hari < 0,
                    'progress' => $progress,
                ];
            })
            ->values();

        $activeCount = $activeLoans->count();
        $maxLoans = Peminjaman::MAX_ACTIVE_LOANS;
        $remainingQuota = max(0, $maxLoans - $activeCount);

        $nearestLoan = $activeLoans->first();
        $overdueLoans = $activeLoans->where('terlambat', true)->values();
        $dueSoonLoans = $activeLoans
            ->where('terlambat', false)
            ->where('hari', '<=', 2)
            ->values();

        $returnedCount = Peminjaman::where('user_id', $user->id)
            ->whereNotNull('tgl_pengembalian')
            ->count();

        $totalLoans = Peminjaman::where('user_id', $user->id)->count();
        $returnedPercent = $totalLoans > 0
            ? (int) round(($returnedCount / $totalLoans) * 100)
            : 0;

        $reminders = collect();

        foreach ($overdueLoans as $loan) {
            $reminders->push([
                'level' => 'danger',
                'message' => 'Terlambat '.abs($loan['hari']).' hari: '.$loan['judul'],
                'meta' => 'Batas kembali '.$loan['batas_peminjaman'],
                'action' => 'Rincian',
                'url' => route('dipinjam'),
            ]);
        }

        foreach ($dueSoonLoans as $loan) {
            $reminders->push([
                'level' => 'warning',
                'message' => 'Tenggat '.$loan['hari'].' hari: '.$loan['judul'],
                'meta' => 'Kembali '.$loan['batas_peminjaman'],
                'action' => 'Lihat',
                'url' => route('dipinjam'),
            ]);
        }

        foreach ($user->unreadNotifications()->latest()->limit(3)->get() as $notification) {
            $reminders->push([
                'level' => 'info',
                'message' => $notification->data['message'] ?? 'Notifikasi baru.',
                'meta' => $notification->created_at->locale('id')->diffForHumans(),
                'action' => null,
                'url' => null,
            ]);
        }

        $reminders = $reminders->take(3)->values();
        $unreadCount = $user->unreadNotifications()->count();

        $categories = Kategori::orderBy('nama_kategori')->get();
        $selectedCategory = (int) $request->query('kategori', 0);

        if ($selectedCategory > 0 && ! $categories->contains('id', $selectedCategory)) {
            $selectedCategory = 0;
        }

        $recommendedBooks = Buku::with('kategori')
            ->withCount(['peminjaman as dipinjam_count' => function ($query) {
                $query->whereNull('tgl_pengembalian');
            }])
            ->whereRaw('(stok - (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.buku_id = buku.id AND peminjaman.tgl_pengembalian IS NULL)) > 0')
            ->when($selectedCategory > 0, fn ($query) => $query->where('kategori_id', $selectedCategory))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->map(function (Buku $buku) use ($activeLoans) {
                $pinjamanAktif = $activeLoans->firstWhere('buku_id', $buku->id);

                return [
                    'id' => $buku->id,
                    'judul' => $buku->judul,
                    'penulis' => $buku->penulis,
                    'kategori' => $buku->kategori?->nama_kategori ?? 'Tanpa kategori',
                    'cover_url' => $buku->coverUrl('M'),
                    'stok' => (int) $buku->stok,
                    'stok_tersedia' => max(0, (int) $buku->stok - (int) $buku->dipinjam_count),
                    'sudah_dipinjam' => $pinjamanAktif !== null,
                    'batas_peminjaman' => $pinjamanAktif['batas_peminjaman'] ?? null,
                    'detail_url' => route('buku.detail', $buku->id),
                    'borrow_url' => route('buku.borrow', $buku->id),
                ];
            })
            ->values();

        if ($request->wantsJson() || $request->boolean('ajax')) {
            return response()->json([
                'selectedCategory' => $selectedCategory,
                'books' => $recommendedBooks,
            ]);
        }

        return view('pages.user.dashboard', compact(
            'user',
            'activeLoans',
            'activeCount',
            'maxLoans',
            'remainingQuota',
            'nearestLoan',
            'overdueLoans',
            'returnedCount',
            'totalLoans',
            'returnedPercent',
            'reminders',
            'unreadCount',
            'categories',
            'selectedCategory',
            'recommendedBooks',
        ));
    }
}
