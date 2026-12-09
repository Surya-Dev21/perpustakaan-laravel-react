<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DummyBookSeeder extends Seeder
{
    /**
     * Seed 100 dummy data buku dengan kategori, ISBN, dan stok bervariasi.
     */
    public function run(): void
    {
        $kategoriIds = Kategori::pluck('id')->all();

        if (empty($kategoriIds)) {
            foreach (['Fiksi', 'Sejarah', 'Sains', 'Teknologi', 'Biografi'] as $nama) {
                $kategoriIds[] = Kategori::create(['nama_kategori' => $nama])->id;
            }
        }

        $faker = fake('id_ID');
        $prefixes = [
            'Pengantar', 'Dasar-Dasar', 'Memahami', 'Panduan Praktis', 'Arsitektur',
            'Sejarah Singkat', 'Misteri', 'Catatan', 'Filosofi', 'Eksplorasi',
            'Algoritma', 'Seni', 'Rahasia', 'Jejak', 'Revolusi',
            'Dinamika', 'Strategi', 'Kisah', 'Logika', 'Kumpulan',
        ];
        $topics = [
            'Pemrograman Web', 'Basis Data', 'Kecerdasan Buatan', 'Nusantara', 'Astronomi',
            'Fisika Kuantum', 'Sastra Modern', 'Ekonomi Digital', 'Desain Antarmuka', 'Biologi Sel',
            'Jaringan Komputer', 'Matematika Diskrit', 'Peradaban Kuno', 'Psikologi Kognitif', 'Kepemimpinan',
            'Etika Profesi', 'Cloud Computing', 'Keamanan Siber', 'Ekosistem Laut', 'Inovasi Produk',
        ];
        $publishers = [
            'Gramedia Pustaka Utama', 'Bentang Pustaka', 'Mizan Pustaka', 'Erlangga',
            'Penerbit Andi', 'Kepustakaan Populer Gramedia', 'Lentera Dipantara', 'Penerbit Buku Kompas',
            'Informatika Bandung', 'O\'Reilly Media',
        ];

        $now = now();
        $rows = [];

        for ($i = 1; $i <= 100; $i++) {
            $prefix = $prefixes[($i - 1) % count($prefixes)];
            $topic = $topics[($i * 3) % count($topics)];
            $seri = $i > 20 ? ' Jilid ' . (($i % 5) + 1) : '';
            $judul = "{$prefix} {$topic}{$seri} (#{$i})";

            $isbn = sprintf(
                '978-602-%03d-%03d-%d',
                100 + (($i * 7) % 899),
                100 + (($i * 13) % 899),
                $i % 10
            );

            $stok = ($i % 10 === 0) ? 0 : (($i % 9) + 1);

            $rows[] = [
                'isbn' => $isbn,
                'judul' => $judul,
                'penulis' => $faker->name(),
                'penerbit' => $publishers[$i % count($publishers)],
                'tahun_terbit' => 1995 + (($i * 3) % 31),
                'deskripsi' => "Buku {$judul} membahas topik {$topic} secara mendalam untuk pembaca umum maupun mahasiswa.",
                'kategori_id' => $kategoriIds[$i % count($kategoriIds)],
                'stok' => $stok,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            Buku::insertOrIgnore($chunk);
        }
    }
}
