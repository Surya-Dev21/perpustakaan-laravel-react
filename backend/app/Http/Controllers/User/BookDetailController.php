<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;

class BookDetailController extends Controller
{
    public function show(Buku $buku)
    {
        $buku->load('kategori');

        $sudahDipinjam = Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $buku->id)
            ->whereNull('tgl_pengembalian')
            ->exists();

        $estimasiKembali = now()->addDays(7)->format('d M Y');

        $dipinjamUser = Peminjaman::where('user_id', auth()->id())
            ->whereNull('tgl_pengembalian')
            ->pluck('buku_id')
            ->all();

        $relatedBooks = collect();

        if ($buku->kategori_id) {
            $relatedBooks = Buku::with('kategori')
                ->withCount(['peminjaman as dipinjam_count' => fn ($q) => $q->whereNull('tgl_pengembalian')])
                ->where('kategori_id', $buku->kategori_id)
                ->where('id', '!=', $buku->id)
                ->orderBy('judul')
                ->limit(4)
                ->get()
                ->map(fn (Buku $item) => [
                    'id' => $item->id,
                    'isbn' => $item->isbn,
                    'judul' => $item->judul,
                    'penulis' => $item->penulis,
                    'penerbit' => $item->penerbit,
                    'kategori' => $item->kategori?->nama_kategori ?? 'Tanpa kategori',
                    'cover_id' => $item->cover_id,
                    'cover_url' => $item->coverUrl('M'),
                    'stok' => (int) $item->stok,
                    'stok_tersedia' => max(0, (int) $item->stok - (int) $item->dipinjam_count),
                    'sudah_dipinjam' => in_array($item->id, $dipinjamUser, true),
                ]);
        }

        return view('pages.user.book-detail', compact('buku', 'sudahDipinjam', 'estimasiKembali', 'relatedBooks'));
    }

    public function borrow(Buku $buku)
    {
        $sudahDipinjam = Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $buku->id)
            ->whereNull('tgl_pengembalian')
            ->exists();

        if ($sudahDipinjam) {
            return back()->with('error', 'Anda sedang meminjam buku ini.');
        }

        if ($buku->stok_tersedia <= 0) {
            return back()->with('error', 'Stok buku ini sedang tidak tersedia.');
        }

        $activeLoanCount = Peminjaman::where('user_id', auth()->id())
            ->whereNull('tgl_pengembalian')
            ->count();

        if ($activeLoanCount >= Peminjaman::MAX_ACTIVE_LOANS) {
            return back()->with('error', 'Batas maksimal '.Peminjaman::MAX_ACTIVE_LOANS.' buku aktif tercapai. Kembalikan buku terlebih dahulu.');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $buku->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);

        return redirect()->route('dipinjam')->with('success', 'Buku berhasil dipinjam. Batas pengembalian 7 hari.');
    }
}
