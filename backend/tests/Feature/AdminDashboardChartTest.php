<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardChartTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = 'pengguna'): User
    {
        return User::create([
            'username' => $role.'-'.fake()->unique()->numerify('####'),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'role' => $role,
        ]);
    }

    private function makeBook(string $judul): Buku
    {
        $kategori = Kategori::create(['nama_kategori' => 'Kategori '.fake()->unique()->word()]);

        return Buku::create([
            'isbn' => fake()->unique()->isbn13(),
            'judul' => $judul,
            'penulis' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun_terbit' => 2026,
            'kategori_id' => $kategori->id,
            'stok' => 5,
        ]);
    }

    private function makeLoan(User $user, string $daysAgo): Peminjaman
    {
        return Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $this->makeBook('Buku '.$daysAgo)->id,
            'tgl_peminjaman' => now()->subDays($daysAgo)->toDateString(),
            'batas_peminjaman' => now()->subDays($daysAgo)->addDays(7)->toDateString(),
        ]);
    }

    public function test_series_structure_has_three_modes_with_expected_lengths(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('loans', function (array $loans) {
                return array_keys($loans) === ['daily', 'weekly', 'monthly']
                    && count($loans['daily']) === 7
                    && count($loans['weekly']) === 8
                    && count($loans['monthly']) === 12
                    && collect($loans)->every(fn (array $rows) => collect($rows)->every(
                        fn (array $row) => array_keys($row) === ['label', 'total']
                    ));
            })
            ->assertViewHas('visitors', function (array $visitors) {
                return array_keys($visitors) === ['daily', 'weekly', 'monthly']
                    && count($visitors['daily']) === 7
                    && count($visitors['weekly']) === 8
                    && count($visitors['monthly']) === 12
                    && collect($visitors)->every(fn (array $rows) => collect($rows)->every(
                        fn (array $row) => array_keys($row) === ['label', 'total']
                    ));
            })
            ->assertViewHas('loanTotals', function (array $totals) {
                return array_keys($totals) === ['daily', 'weekly', 'monthly']
                    && collect($totals)->every(fn ($total) => is_int($total));
            });
    }

    public function test_loan_series_counts_each_range(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');

        // Hari ini, 3 hari lalu, 10 hari lalu, 60 hari lalu.
        $this->makeLoan($member, 0);
        $this->makeLoan($member, 3);
        $this->makeLoan($member, 10);
        $this->makeLoan($member, 60);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('loans', function (array $loans) {
                return array_sum(array_column($loans['daily'], 'total')) === 2
                    && array_sum(array_column($loans['weekly'], 'total')) === 3
                    && array_sum(array_column($loans['monthly'], 'total')) === 4;
            })
            ->assertViewHas('loanTotals', [
                'daily' => 2,
                'weekly' => 3,
                'monthly' => 4,
            ]);
    }

    public function test_visitor_series_counts_each_range(): void
    {
        $admin = $this->makeUser('admin');

        Visit::create(['visitor_key' => 'uji-1', 'visited_on' => now()->toDateString()]);
        Visit::create(['visitor_key' => 'uji-2', 'visited_on' => now()->subDays(3)->toDateString()]);
        Visit::create(['visitor_key' => 'uji-3', 'visited_on' => now()->subDays(60)->toDateString()]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('visitors', function (array $visitors) {
                return array_sum(array_column($visitors['daily'], 'total')) === 2
                    && array_sum(array_column($visitors['weekly'], 'total')) === 2
                    && array_sum(array_column($visitors['monthly'], 'total')) === 3;
            });
    }

    public function test_guests_and_non_admins_cannot_see_charts(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');

        $user = $this->makeUser('pengguna');
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }
}
