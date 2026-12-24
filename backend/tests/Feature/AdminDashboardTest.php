<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_non_admin_users_get_403(): void
    {
        $user = $this->makeUser('pengguna');

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_sees_dashboard_greeting(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Halo, '.$admin->username.'!')
            ->assertSee('Aktivitas Pengguna')
            ->assertSee('Peminjaman')
            ->assertSee('Harian')
            ->assertSee('Mingguan')
            ->assertSee('Bulanan')
            ->assertSee('Pengunjung');
    }

    public function test_placeholder_routes_are_accessible_for_admin(): void
    {
        $admin = $this->makeUser('admin');

        foreach (['books', 'categories', 'users', 'loans', 'returns', 'history', 'settings'] as $name) {
            $this->actingAs($admin)
                ->get(route('admin.'.$name))
                ->assertOk();
        }
    }

    public function test_activities_endpoint_returns_at_most_ten_items(): void
    {
        $admin = $this->makeUser('admin');
        $user = $this->makeUser('pengguna');

        for ($i = 0; $i < 12; $i++) {
            ActivityLog::create([
                'user_id' => $user->id,
                'description' => 'aktivitas '.$i,
            ]);
        }

        $this->actingAs($admin)
            ->getJson(route('admin.dashboard.activities'))
            ->assertOk()
            ->assertJsonCount(10);
    }

    public function test_activities_only_include_pengguna_not_admin(): void
    {
        $admin = $this->makeUser('admin');
        $user = $this->makeUser('pengguna');

        ActivityLog::create([
            'user_id' => $admin->id,
            'description' => 'aktivitas admin',
        ]);
        ActivityLog::create([
            'user_id' => $user->id,
            'description' => 'aktivitas pengguna',
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.dashboard.activities'))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.user', $user->username)
            ->assertJsonPath('0.description', 'aktivitas pengguna');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('aktivitas pengguna')
            ->assertDontSee('aktivitas admin');
    }

    public function test_top_books_are_limited_and_ordered_by_loan_count(): void
    {
        $admin = $this->makeUser('admin');
        $user = $this->makeUser('pengguna');

        for ($i = 1; $i <= 6; $i++) {
            $book = $this->makeBook('Buku '.$i);

            for ($n = 0; $n < $i; $n++) {
                Peminjaman::create([
                    'user_id' => $user->id,
                    'buku_id' => $book->id,
                    'tgl_peminjaman' => now()->toDateString(),
                    'batas_peminjaman' => now()->addDays(7)->toDateString(),
                ]);
            }
        }

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('topBooks', function (array $topBooks) {
                $totals = array_column($topBooks, 'total');
                $sorted = $totals;
                rsort($sorted);

                return count($topBooks) === 5 && $totals === $sorted;
            });
    }
}
