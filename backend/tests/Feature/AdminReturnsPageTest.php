<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReturnsPageTest extends TestCase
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

    private function makeLoan(User $user, Buku $book, int $dueInDays): Peminjaman
    {
        return Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tgl_peminjaman' => now()->subDays(3)->toDateString(),
            'batas_peminjaman' => now()->addDays($dueInDays)->toDateString(),
        ]);
    }

    public function test_returns_page_shows_status_badges_and_filter_toolbar(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');

        $this->makeLoan($member, $this->makeBook('Buku Terlambat'), -3);
        $this->makeLoan($member, $this->makeBook('Buku Hari Ini'), 0);
        $this->makeLoan($member, $this->makeBook('Buku Aman'), 10);

        $this->actingAs($admin)
            ->get(route('admin.returns'))
            ->assertOk()
            ->assertSee('Kelola Pengembalian')
            ->assertSee('Terlambat 3 hari')
            ->assertSee('Jatuh tempo hari ini')
            ->assertSee('Sisa 10 hari')
            ->assertSee('data-return-status="all"', false)
            ->assertSee('data-return-status="overdue"', false)
            ->assertSee('data-return-status="due-soon"', false)
            ->assertSee('data-return-status="normal"', false)
            ->assertSee('data-confirm="return"', false)
            ->assertSee('data-search=', false);
    }

    public function test_returns_page_renders_an_empty_state_without_active_loans(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get(route('admin.returns'))
            ->assertOk()
            ->assertSee('Semua buku sudah kembali');
    }

    public function test_processing_a_return_stores_the_return_date(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');
        $loan = $this->makeLoan($member, $this->makeBook('Buku Dipinjam'), 4);

        $this->actingAs($admin)
            ->put(route('admin.returns.process', $loan))
            ->assertRedirect();

        $this->assertNotNull($loan->fresh()->tgl_pengembalian);
    }

    public function test_processing_an_already_returned_loan_is_rejected(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');
        $loan = $this->makeLoan($member, $this->makeBook('Buku Sudah Kembali'), 4);

        $loan->update(['tgl_pengembalian' => now()->toDateString()]);

        $this->actingAs($admin)
            ->put(route('admin.returns.process', $loan))
            ->assertRedirect()
            ->assertSessionHas('error');
    }
}
