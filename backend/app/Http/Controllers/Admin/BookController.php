<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $kategoriFilter = $request->query('kategori', 'all');
        $statusFilter = $request->query('status', 'all');
        $sortBy = $request->query('sort', 'id');
        $order = $request->query('order', 'desc');

        $query = Buku::with('kategori')
            ->withCount(['peminjaman as dipinjam_count' => function ($q) {
                $q->whereNull('tgl_pengembalian');
            }]);

        if ($search !== '') {
            $term = '%' . $search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('judul', 'like', $term)
                    ->orWhere('penulis', 'like', $term)
                    ->orWhere('isbn', 'like', $term)
                    ->orWhere('penerbit', 'like', $term);
            });
        }

        if ($kategoriFilter !== 'all') {
            $query->where('kategori_id', $kategoriFilter);
        }

        $sortBy = in_array($sortBy, ['judul', 'tahun_terbit', 'stok', 'id'], true) ? $sortBy : 'id';
        $order = $order === 'asc' ? 'asc' : 'desc';

        $books = $query->orderBy($sortBy, $order)->get()->map(function (Buku $b) {
            $tersedia = max(0, (int) $b->stok - (int) $b->dipinjam_count);

            return [
                'id' => $b->id,
                'isbn' => $b->isbn,
                'judul' => $b->judul,
                'penulis' => $b->penulis,
                'penerbit' => $b->penerbit,
                'tahun_terbit' => $b->tahun_terbit,
                'kategori' => $b->kategori?->nama_kategori ?? '-',
                'stok' => (int) $b->stok,
                'stok_tersedia' => $tersedia,
                'status_ketersediaan' => $tersedia > 0 ? 'Tersedia' : 'Habis',
                'cover_id' => $b->cover_id,
                'cover_url' => $b->coverUrl('S'),
            ];
        })->all();

        $statusCounts = [
            'all' => count($books),
            'tersedia' => count(array_filter($books, fn ($b) => $b['stok_tersedia'] > 0)),
            'habis' => count(array_filter($books, fn ($b) => $b['stok_tersedia'] === 0)),
        ];

        if (in_array($statusFilter, ['tersedia', 'habis'], true)) {
            $target = $statusFilter;
            $books = array_values(array_filter($books, fn ($b) => strtolower($b['status_ketersediaan']) === $target));
        }

        $perPage = (int) $request->query('per_page', 10);
        $page = (int) $request->query('page', 1);
        $total = count($books);
        $paginated = array_slice($books, ($page - 1) * $perPage, $perPage);

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginated,
            $total,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $categories = Kategori::orderBy('nama_kategori')->get();

        return view('admin.books.index', compact(
            'paginator', 'categories', 'search', 'kategoriFilter', 'statusFilter',
            'sortBy', 'order', 'perPage', 'statusCounts'
        ));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.books.form', compact('kategoris'))->with('isEdit', false);
    }

    public function store(Request $request)
    {
        $validated = $this->validateBook($request);

        Buku::create($validated);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.books.form', compact('buku', 'kategoris'))->with('isEdit', true);
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $this->validateBook($request, $buku);

        $validated['tahun_terbit'] = (int) $validated['tahun_terbit'];
        $validated['kategori_id'] = (int) $validated['kategori_id'];
        $validated['stok'] = (int) $validated['stok'];
        $validated['cover_id'] = filled($validated['cover_id'] ?? null) ? (int) $validated['cover_id'] : null;
        $validated['isbn'] = trim($validated['isbn']);
        $validated['judul'] = trim($validated['judul']);
        $validated['penulis'] = trim($validated['penulis']);
        $validated['penerbit'] = trim($validated['penerbit']);

        $buku->update($validated);

        return redirect()->route('admin.books')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Request $request, Buku $buku)
    {
        if (Peminjaman::where('buku_id', $buku->id)->whereNull('tgl_pengembalian')->exists()) {
            $message = 'Buku sedang dipinjam dan tidak dapat dihapus.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        if (Peminjaman::where('buku_id', $buku->id)->exists()) {
            $message = 'Buku memiliki riwayat peminjaman dan tidak dapat dihapus.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $judul = $buku->judul;
        $buku->delete();

        $message = "Buku \"{$judul}\" berhasil dihapus.";

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : back()->with('success', $message);
    }

    public function updateStock(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa angka bulat.',
            'stok.min' => 'Jumlah stok tidak boleh negatif.',
        ]);

        $buku->update(['stok' => (int) $validated['stok']]);

        $dipinjam = Peminjaman::where('buku_id', $buku->id)->whereNull('tgl_pengembalian')->count();
        $stokTersedia = max(0, (int) $buku->stok - $dipinjam);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Stok \"{$buku->judul}\" diperbarui menjadi {$buku->stok}.",
                'stok' => (int) $buku->stok,
                'stok_tersedia' => $stokTersedia,
                'dipinjam' => $dipinjam,
                'status_ketersediaan' => $stokTersedia > 0 ? 'Tersedia' : 'Habis',
            ]);
        }

        return back()->with('success', 'Stok berhasil diperbarui.');
    }

    private function validateBook(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'isbn' => ['required', 'string', 'max:25', Rule::unique('buku', 'isbn')->ignore($buku?->id)],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:150'],
            'penerbit' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'cover_id' => ['nullable', 'integer', 'min:1'],
        ], [
            'isbn.required' => 'Nomor ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah terdaftar pada buku lain.',
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min' => 'Tahun terbit minimal 1900.',
            'tahun_terbit.max' => 'Tahun terbit tidak boleh melebihi tahun depan.',
            'kategori_id.required' => 'Kategori buku wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
            'cover_id.integer' => 'Cover ID harus berupa angka.',
        ]);
    }
}
