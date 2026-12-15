<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = $request->query('kategori');
        $onlyAvailable = $request->boolean('tersedia');
        $sort = (string) $request->query('sort', 'judul_asc');

        if (! in_array($sort, ['judul_asc', 'terbaru', 'stok_desc'], true)) {
            $sort = 'judul_asc';
        }

        $query = Buku::with('kategori')
            ->withCount(['peminjaman as dipinjam_count' => function ($q) {
                $q->whereNull('tgl_pengembalian');
            }]);

        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('judul', 'like', $term)
                    ->orWhere('penulis', 'like', $term)
                    ->orWhere('penerbit', 'like', $term)
                    ->orWhere('isbn', 'like', $term);
            });
        }

        if (filled($selectedCategory)) {
            $query->where('kategori_id', $selectedCategory);
        }

        if ($onlyAvailable) {
            $query->whereRaw('(stok - (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.buku_id = buku.id AND peminjaman.tgl_pengembalian IS NULL)) > 0');
        }

        match ($sort) {
            'terbaru' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'stok_desc' => $query->orderByRaw('(stok - (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.buku_id = buku.id AND peminjaman.tgl_pengembalian IS NULL)) DESC')->orderBy('judul'),
            default => $query->orderBy('judul'),
        };

        $dipinjamUser = Peminjaman::where('user_id', auth()->id())
            ->whereNull('tgl_pengembalian')
            ->pluck('buku_id')
            ->all();

        $books = $query->paginate(10)->withQueryString()->through(function (Buku $buku) use ($dipinjamUser) {
            $tersedia = max(0, (int) $buku->stok - (int) $buku->dipinjam_count);

            return [
                'id' => $buku->id,
                'isbn' => $buku->isbn,
                'judul' => $buku->judul,
                'penulis' => $buku->penulis,
                'penerbit' => $buku->penerbit,
                'kategori' => $buku->kategori?->nama_kategori ?? 'Tanpa kategori',
                'cover_id' => $buku->cover_id,
                'cover_url' => $buku->coverUrl('M'),
                'stok' => (int) $buku->stok,
                'stok_tersedia' => $tersedia,
                'sudah_dipinjam' => in_array($buku->id, $dipinjamUser, true),
            ];
        });

        $categories = Kategori::orderBy('nama_kategori')->get();

        return view('pages.user.catalog', compact(
            'books',
            'categories',
            'search',
            'selectedCategory',
            'onlyAvailable',
            'sort'
        ));
    }
}
