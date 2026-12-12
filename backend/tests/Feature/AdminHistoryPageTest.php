<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminHistoryPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Notifikasi peminjaman tidak relevan di test ini dan bisa mencemari assertDontSee.
        Notification::fake();
    }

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

    private function makeLoan(User $user, Buku $book, int $dueInDays, ?string $returnedAt = null): Peminjaman
    {
        return Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tgl_peminjaman' => now()->subDays(3)->toDateString(),
            'batas_peminjaman' => now()->addDays($dueInDays)->toDateString(),
            'tgl_pengembalian' => $returnedAt,
        ]);
    }

    public function test_admin_sees_history_page_with_borrower_and_book(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');
        $this->makeLoan($member, $this->makeBook('Buku Riwayat Uji'), 4);

        $this->actingAs($admin)
            ->get(route('admin.history'))
            ->assertOk()
            ->assertSee('Riwayat Transaksi')
            ->assertSee($member->username)
            ->assertSee('Buku Riwayat Uji')
            ->assertSee('filter-chip', false)
            ->assertSee('x-data', false)
            ->assertSee('Export CSV');
    }

    public function test_guests_are_redirected_and_non_admins_are_forbidden(): void
    {
        $this->get(route('admin.history'))->assertRedirect('/login');

        $user = $this->makeUser('pengguna');
        $this->actingAs($user)->get(route('admin.history'))->assertForbidden();
    }

    public function test_overdue_filter_only_shows_active_loans_past_due(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');

        $this->makeLoan($member, $this->makeBook('Buku Terlambat Uji'), -3);
        $this->makeLoan($member, $this->makeBook('Buku Aktif Uji'), 5);
        $this->makeLoan($member, $this->makeBook('Buku Kembali Uji'), -3, now()->toDateString());

        $this->actingAs($admin)
            ->get(route('admin.history', ['status' => 'overdue']))
            ->assertOk()
            ->assertSee('Buku Terlambat Uji')
            ->assertSee('Terlambat 3 hari')
            ->assertDontSee('Buku Aktif Uji')
            ->assertDontSee('Buku Kembali Uji');
    }

    public function test_returned_filter_only_shows_returned_loans(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');

        $this->makeLoan($member, $this->makeBook('Buku Masih Dipinjam Uji'), 5);
        $this->makeLoan($member, $this->makeBook('Buku Sudah Kembali Uji'), 5, now()->toDateString());

        $this->actingAs($admin)
            ->get(route('admin.history', ['status' => 'returned']))
            ->assertOk()
            ->assertSee('Buku Sudah Kembali Uji')
            ->assertSee('Dikembalikan')
            ->assertDontSee('Buku Masih Dipinjam Uji');
    }

    public function test_search_matches_book_title_and_username(): void
    {
        $admin = $this->makeUser('admin');
        $budi = User::create([
            'username' => 'budi-unic',
            'email' => 'budi-unic@example.com',
            'password' => 'password',
            'role' => 'pengguna',
        ]);
        $siti = User::create([
            'username' => 'siti-unic',
            'email' => 'siti-unic@example.com',
            'password' => 'password',
            'role' => 'pengguna',
        ]);

        $this->makeLoan($budi, $this->makeBook('Algoritma Unik'), 5);
        $this->makeLoan($siti, $this->makeBook('Basis Data Unik'), 5);

        $this->actingAs($admin)
            ->get(route('admin.history', ['search' => 'Algoritma']))
            ->assertOk()
            ->assertSee('Algoritma Unik')
            ->assertDontSee('Basis Data Unik');

        $this->actingAs($admin)
            ->get(route('admin.history', ['search' => 'budi-unic']))
            ->assertOk()
            ->assertSee('Algoritma Unik')
            ->assertDontSee('Basis Data Unik');
    }

    public function test_unknown_status_is_treated_as_all(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');
        $this->makeLoan($member, $this->makeBook('Buku Status Asing'), 5);

        $this->actingAs($admin)
            ->get(route('admin.history', ['status' => 'bogus']))
            ->assertOk()
            ->assertSee('Buku Status Asing');
    }

    public function test_export_streams_filtered_csv_with_headers_and_data(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');

        $this->makeLoan($member, $this->makeBook('Buku Export Aktif'), 5);
        $this->makeLoan($member, $this->makeBook('Buku Export Kembali'), 5, now()->toDateString());

        $response = $this->actingAs($admin)
            ->get(route('admin.history.export', ['status' => 'returned']));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString('.csv', $response->headers->get('content-disposition'));

        $content = $response->streamedContent();

        $this->assertStringContainsString('ID,Peminjam,Email', $content);
        $this->assertStringContainsString('Judul Buku', $content);
        $this->assertStringContainsString('Tanggal Kembali', $content);
        $this->assertStringContainsString('Buku Export Kembali', $content);
        $this->assertStringContainsString('returned', $content);
        $this->assertStringNotContainsString('Buku Export Aktif', $content);
    }

    public function test_export_escapes_csv_injection_values(): void
    {
        $admin = $this->makeUser('admin');
        $member = $this->makeUser('pengguna');

        $this->makeLoan($member, $this->makeBook('=SUM(1,1)'), 5);

        $response = $this->actingAs($admin)->get(route('admin.history.export'));

        $response->assertOk();
        $this->assertStringContainsString("'=SUM(1,1)", $response->streamedContent());
    }
}
