<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PeminjamanSeeder extends Seeder
{
    /**
     * Seed contoh data peminjaman agar dashboard memiliki data untuk ditampilkan.
     */
    public function run(): void
    {
        $users = User::where('role', 'pengguna')->orderBy('id')->get();

        for ($i = $users->count() + 1; $i <= 5; $i++) {
            $users->push(User::firstOrCreate(
                ['email' => "anggota{$i}@perpustakaan.test"],
                [
                    'username' => "anggota{$i}",
                    'password' => Hash::make('password'),
                    'role' => 'pengguna',
                ]
            ));
        }

        $books = Buku::orderBy('id')->get();

        if ($users->isEmpty() || $books->isEmpty()) {
            return;
        }

        $borrowers = array_values(array_filter([
            $users->get(0)?->id,
            $users->get(0)?->id,
            $users->get(0)?->id,
            $users->get(1)?->id,
            $users->get(1)?->id,
            $users->get(2)?->id,
            $users->get(3)?->id,
            $users->get(4)?->id,
        ]));

        $popularBooks = array_values(array_filter([
            $books->get(0)?->id,
            $books->get(0)?->id,
            $books->get(0)?->id,
            $books->get(1)?->id,
            $books->get(1)?->id,
            $books->get(2)?->id,
            $books->get(3)?->id,
            $books->get(4)?->id,
            $books->get(5)?->id,
            $books->get(6)?->id,
        ]));

        foreach (range(5, 0) as $monthsAgo) {
            foreach (range(0, 9) as $index) {
                $tanggal = now()
                    ->subMonths($monthsAgo)
                    ->startOfMonth()
                    ->addDays(1 + ($index % 28));

                $bukuId = $popularBooks[$index] ?? $books->get($index % $books->count())?->id;

                if (! $bukuId) {
                    continue;
                }

                Peminjaman::firstOrCreate(
                    [
                        'user_id' => $borrowers[$index % count($borrowers)],
                        'buku_id' => $bukuId,
                        'tgl_peminjaman' => $tanggal->toDateString(),
                    ],
                    [
                        'batas_peminjaman' => $tanggal->copy()->addDays(7)->toDateString(),
                        'tgl_pengembalian' => ($monthsAgo === 0 && $index < 3)
                            ? null
                            : $tanggal->copy()->addDays(5 + ($index % 3))->toDateString(),
                    ]
                );
            }
        }
    }
}
