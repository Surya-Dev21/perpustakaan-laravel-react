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

        return view('pages.user.book-detail', compact('buku'));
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

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $buku->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);

        return redirect()->route('dipinjam')->with('success', 'Buku berhasil dipinjam. Batas pengembalian 7 hari.');
    }
}
