<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DummyBookSeeder extends Seeder
{
    /**
     * Seed/replace 100 dummy buku menggunakan data asli dari Open Library API
     * (judul, penulis, penerbit, tahun terbit, ISBN-13, dan cover_id).
     */
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/openlibrary_books.json');
        if (! file_exists($jsonPath)) {
            return;
        }

        $items = json_decode(file_get_contents($jsonPath), true) ?: [];
        if (empty($items)) {
            return;
        }

        $kategoriMap = Kategori::pluck('id', 'nama_kategori')->toArray();
        foreach (['Fiksi', 'Sejarah', 'Sains', 'Teknologi', 'Biografi'] as $nama) {
            if (! isset($kategoriMap[$nama])) {
                $kategoriMap[$nama] = Kategori::create(['nama_kategori' => $nama])->id;
            }
        }

        // Ambil buku dummy lama (pola judul "... (#N)") agar bisa di-update in-place
        // tanpa memutus relasi peminjaman yang sudah ada.
        $existingDummy = Buku::where('judul', 'like', '% (#%)')
            ->orderBy('id')
            ->get()
            ->values();

        foreach ($items as $index => $item) {
            $stok = (($index + 1) % 10 === 0) ? 0 : ((($index + 1) % 9) + 1);
            $kategoriId = $kategoriMap[$item['kategori']] ?? reset($kategoriMap);

            $payload = [
                'isbn' => $item['isbn'],
                'judul' => $item['judul'],
                'penulis' => $item['penulis'],
                'penerbit' => $item['penerbit'],
                'tahun_terbit' => (int) $item['tahun_terbit'],
                'deskripsi' => "Buku \"{$item['judul']}\" karya {$item['penulis']} diterbitkan oleh {$item['penerbit']} ({$item['tahun_terbit']}).",
                'cover_id' => (int) $item['cover_id'],
                'kategori_id' => $kategoriId,
                'stok' => $stok,
            ];

            if (isset($existingDummy[$index])) {
                // Pastikan tidak bentrok ISBN jika sudah ada buku lain dengan ISBN yang sama
                $duplicate = Buku::where('isbn', $payload['isbn'])
                    ->where('id', '!=', $existingDummy[$index]->id)
                    ->exists();
                if (! $duplicate) {
                    $existingDummy[$index]->update($payload);
                    continue;
                }
            }

            Buku::updateOrCreate(['isbn' => $payload['isbn']], $payload);
        }
    }
}
