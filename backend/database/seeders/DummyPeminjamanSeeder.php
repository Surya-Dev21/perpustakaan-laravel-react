<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyPeminjamanSeeder extends Seeder
{
    /**
     * Seed 150 transaksi dummy peminjaman dan pengembalian selama 6 bulan terakhir
     * dengan status: dikembalikan tepat waktu, dikembalikan terlambat, dipinjam aktif,
     * dan dipinjam terlambat.
     */
    public function run(): void
    {
        $userIds = User::where('role', 'pengguna')->pluck('id')->all();
        $books = Buku::withCount(['peminjaman as dipinjam_count' => function ($q) {
            $q->whereNull('tgl_pengembalian');
        }])->orderBy('id')->get();

        if (empty($userIds) || $books->isEmpty()) {
            return;
        }

        // Lacak sisa stok tersedia per buku agar pinjaman aktif tidak melebihi stok
        $availableStock = [];
        foreach ($books as $book) {
            $availableStock[$book->id] = max(0, (int) $book->stok - (int) $book->dipinjam_count);
        }

        $bookIds = $books->pluck('id')->all();
        $booksWithStock = array_values(array_filter($bookIds, fn ($id) => $availableStock[$id] > 0));

        $today = now()->startOfDay();
        $now = now();
        $rows = [];
        $userCount = count($userIds);
        $bookCount = count($bookIds);

        // 150 transaksi:
        // - 1..90  : Dikembalikan tepat waktu (tersebar 6 bulan terakhir)
        // - 91..120: Dikembalikan terlambat (tersebar 6 bulan terakhir)
        // - 121..135: Sedang dipinjam aktif (belum jatuh tempo)
        // - 136..150: Sedang dipinjam terlambat (melewati batas_peminjaman)
        for ($i = 1; $i <= 150; $i++) {
            $userId = $userIds[($i * 7) % $userCount];

            if ($i <= 120) {
                // Transaksi sudah dikembalikan dalam 6 bulan terakhir (monthsAgo 5..0)
                $monthsAgo = 5 - (($i - 1) % 6);
                $baseMonth = $today->copy()->subMonths($monthsAgo)->startOfMonth();
                $dayOffset = ($i * 3) % 24;
                $tglPinjam = $baseMonth->copy()->addDays($dayOffset);

                if ($tglPinjam->greaterThan($today->copy()->subDays(2))) {
                    $tglPinjam = $today->copy()->subDays(2 + ($i % 5));
                }

                $batas = $tglPinjam->copy()->addDays(7);

                if ($i <= 90) {
                    // Tepat waktu (2..7 hari)
                    $tglKembali = $tglPinjam->copy()->addDays(2 + ($i % 6));
                } else {
                    // Terlambat (9..14 hari)
                    $tglKembali = $tglPinjam->copy()->addDays(9 + ($i % 6));
                }

                if ($tglKembali->greaterThan($today)) {
                    $tglKembali = $today->copy();
                }

                // Beri bobot sedikit lebih tinggi pada 10 buku pertama agar grafik Top Books terlihat jelas
                $bukuId = ($i % 3 === 0)
                    ? $bookIds[$i % min(10, $bookCount)]
                    : $bookIds[($i * 5) % $bookCount];

                $rows[] = [
                    'user_id' => $userId,
                    'buku_id' => $bukuId,
                    'tgl_peminjaman' => $tglPinjam->toDateString(),
                    'batas_peminjaman' => $batas->toDateString(),
                    'tgl_pengembalian' => $tglKembali->toDateString(),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            } else {
                // Pinjaman masih aktif (tgl_pengembalian = null), pilih buku yang masih punya stok tersedia
                $booksWithStock = array_values(array_filter($bookIds, fn ($id) => $availableStock[$id] > 0));
                if (empty($booksWithStock)) {
                    // Fallback jika semua stok habis: jadikan transaksi sudah dikembalikan
                    $tglPinjam = $today->copy()->subDays(10 + ($i % 15));
                    $rows[] = [
                        'user_id' => $userId,
                        'buku_id' => $bookIds[$i % $bookCount],
                        'tgl_peminjaman' => $tglPinjam->toDateString(),
                        'batas_peminjaman' => $tglPinjam->copy()->addDays(7)->toDateString(),
                        'tgl_pengembalian' => $tglPinjam->copy()->addDays(5)->toDateString(),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    continue;
                }

                $bukuId = $booksWithStock[$i % count($booksWithStock)];
                $availableStock[$bukuId]--;

                if ($i <= 135) {
                    // Sedang dipinjam aktif (belum jatuh tempo: pinjam 1..5 hari lalu)
                    $tglPinjam = $today->copy()->subDays(1 + ($i % 5));
                } else {
                    // Sedang dipinjam terlambat (pinjam 10..24 hari lalu, batas 7 hari sudah lewat)
                    $tglPinjam = $today->copy()->subDays(10 + ($i % 15));
                }

                $rows[] = [
                    'user_id' => $userId,
                    'buku_id' => $bukuId,
                    'tgl_peminjaman' => $tglPinjam->toDateString(),
                    'batas_peminjaman' => $tglPinjam->copy()->addDays(7)->toDateString(),
                    'tgl_pengembalian' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            Peminjaman::insert($chunk);
        }
    }
}
