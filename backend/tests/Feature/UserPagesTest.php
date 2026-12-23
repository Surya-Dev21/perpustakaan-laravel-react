<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserPagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        return User::create([
            'username' => 'pengguna-uji',
            'email' => 'pengguna@example.test',
            'password' => 'password',
            'role' => 'pengguna',
        ]);
    }

    private function makeBook(string $judul = 'Buku Uji', int $stok = 2): Buku
    {
        static $isbnSeq = 0;

        $kategori = Kategori::create(['nama_kategori' => 'Fiksi']);

        return Buku::create([
            'isbn' => '978'.str_pad((string) ++$isbnSeq, 10, '0', STR_PAD_LEFT),
            'judul' => $judul,
            'penulis' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun_terbit' => 2026,
            'kategori_id' => $kategori->id,
            'stok' => $stok,
        ]);
    }

    public function test_catalog_renders_without_livewire(): void
    {
        $user = $this->makeUser();
        $this->makeBook();

        $this->actingAs($user)
            ->get(route('katalog'))
            ->assertOk()
            ->assertSee('Katalog Buku')
            ->assertSee('Buku Uji');
    }

    public function test_catalog_search_filters_books(): void
    {
        $user = $this->makeUser();
        $this->makeBook('Buku Alpha');

        $this->actingAs($user)
            ->get(route('katalog', ['q' => 'Alpha']))
            ->assertOk()
            ->assertSee('Buku Alpha');

        $this->actingAs($user)
            ->get(route('katalog', ['q' => 'TidakAda']))
            ->assertOk()
            ->assertSee('Buku tidak ditemukan');
    }

    public function test_book_detail_page_renders(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook();

        $this->actingAs($user)
            ->get(route('buku.detail', $book))
            ->assertOk()
            ->assertSee($book->judul);
    }

    public function test_user_can_borrow_a_book(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook();

        $this->actingAs($user)
            ->post(route('buku.borrow', $book))
            ->assertRedirect(route('dipinjam'));

        $this->assertDatabaseHas('peminjaman', [
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tgl_pengembalian' => null,
        ]);
    }

    public function test_borrowed_and_history_pages_render(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook();

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($user)->get(route('dipinjam'))
            ->assertOk()
            ->assertSee($book->judul)
            ->assertSee('Total Sedang Dipinjam')
            ->assertSee('Mendekati Jatuh Tempo')
            ->assertSee(route('buku.detail', $book), false);

        $this->actingAs($user)->get(route('riwayat'))
            ->assertOk()
            ->assertSee($book->judul)
            ->assertSee('Sedang Dipinjam')
            ->assertSee(route('buku.detail', $book), false);
    }

    public function test_catalog_paginates_ten_books_and_keeps_filters_in_links(): void
    {
        $user = $this->makeUser();
        $kategori = Kategori::create(['nama_kategori' => 'Fiksi']);

        foreach (range(1, 12) as $i) {
            Buku::create([
                'isbn' => '97800000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'judul' => sprintf('Buku %02d', $i),
                'penulis' => 'Penulis Uji',
                'penerbit' => 'Penerbit Uji',
                'tahun_terbit' => 2026,
                'kategori_id' => $kategori->id,
                'stok' => 2,
            ]);
        }

        $this->actingAs($user)
            ->get(route('katalog'))
            ->assertOk()
            ->assertSee('Menampilkan 1–10 dari 12 buku')
            ->assertSee('Buku 01')
            ->assertDontSee('Buku 11');

        $this->actingAs($user)
            ->get(route('katalog', [
                'kategori' => $kategori->id,
                'tersedia' => 1,
                'sort' => 'stok_desc',
                'page' => 2,
            ]))
            ->assertOk()
            ->assertSee('Menampilkan 11–12 dari 12 buku')
            ->assertSee('Buku 12')
            ->assertSee('kategori='.$kategori->id, false)
            ->assertSee('tersedia=1', false);
    }

    public function test_catalog_availability_filter_hides_fully_borrowed_books(): void
    {
        $user = $this->makeUser();
        $available = $this->makeBook('Buku Tersedia');
        $borrowed = $this->makeBook('Buku Habis', 1);

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $borrowed->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('katalog', ['tersedia' => 1]))
            ->assertOk()
            ->assertSee($available->judul)
            ->assertDontSee($borrowed->judul);
    }

    public function test_book_detail_reflects_active_loan_and_suggests_related_books(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook('Buku Utama');
        $related = $this->makeBook('Buku Serupa');
        $related->update(['kategori_id' => $book->kategori_id]);

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('buku.detail', $book))
            ->assertOk()
            ->assertSee('Anda sedang meminjam buku ini')
            ->assertSee('Lihat di Buku Dipinjam')
            ->assertDontSee('id="pinjam-form"', false)
            ->assertSee('Buku Serupa');
    }

    public function test_book_detail_shows_return_deadline_when_not_yet_borrowed(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook();

        $this->actingAs($user)
            ->get(route('buku.detail', $book))
            ->assertOk()
            ->assertSee('Pinjam Buku')
            ->assertSee(now()->addDays(7)->locale('id')->translatedFormat('d M Y'));
    }

    public function test_book_detail_renders_borrow_scheduler_with_date_bounds(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook();
        $today = now()->startOfDay();

        $this->actingAs($user)
            ->get(route('buku.detail', $book))
            ->assertOk()
            ->assertSee('id="pinjam-form"', false)
            ->assertSee('name="batas_peminjaman"', false)
            ->assertSee('min="'.$today->copy()->addDay()->toDateString().'"', false)
            ->assertSee('max="'.$today->copy()->addDays(14)->toDateString().'"', false)
            ->assertSee('value="'.$today->copy()->addDays(7)->toDateString().'"', false)
            ->assertSee('3 Hari')
            ->assertSee('7 Hari')
            ->assertSee('14 Hari')
            ->assertSee('Detail Bibliografi')
            ->assertSee('Sinopsis');
    }

    public function test_user_can_borrow_with_custom_return_date(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook();
        $today = now()->startOfDay();
        $returnDate = $today->copy()->addDays(5)->toDateString();

        $this->actingAs($user)
            ->post(route('buku.borrow', $book), ['batas_peminjaman' => $returnDate])
            ->assertRedirect(route('dipinjam'))
            ->assertSessionHas(
                'success',
                'Buku berhasil dipinjam untuk 5 hari (batas kembali '.$today->copy()->addDays(5)->locale('id')->translatedFormat('d M Y').').'
            );

        $this->assertDatabaseHas('peminjaman', [
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tgl_peminjaman' => $today->toDateString(),
            'batas_peminjaman' => $returnDate,
            'tgl_pengembalian' => null,
        ]);
    }

    public function test_borrow_rejects_out_of_range_return_dates(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook();
        $today = now()->startOfDay();

        $this->actingAs($user)
            ->from(route('buku.detail', $book))
            ->post(route('buku.borrow', $book), ['batas_peminjaman' => $today->toDateString()])
            ->assertRedirect(route('buku.detail', $book))
            ->assertSessionHasErrors('batas_peminjaman');

        $this->actingAs($user)
            ->from(route('buku.detail', $book))
            ->post(route('buku.borrow', $book), ['batas_peminjaman' => $today->copy()->addDays(15)->toDateString()])
            ->assertRedirect(route('buku.detail', $book))
            ->assertSessionHasErrors('batas_peminjaman');

        $this->assertDatabaseCount('peminjaman', 0);
    }

    public function test_history_filters_by_status_and_flags_late_returns(): void
    {
        $user = $this->makeUser();
        $active = $this->makeBook('Buku Aktif');
        $late = $this->makeBook('Buku Telat');

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $active->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $late->id,
            'tgl_peminjaman' => now()->subDays(10)->toDateString(),
            'batas_peminjaman' => now()->subDays(3)->toDateString(),
            'tgl_pengembalian' => now()->subDays(2)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('riwayat', ['status' => 'aktif']))
            ->assertOk()
            ->assertSee($active->judul)
            ->assertDontSee($late->judul);

        $this->actingAs($user)
            ->get(route('riwayat', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee($late->judul)
            ->assertDontSee($active->judul)
            ->assertSee('Terlambat saat kembali');
    }

    public function test_user_dashboard_renders_welcome_and_layout_navigation(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('Halo, '.$user->username.'!')
            ->assertSee('Beranda')
            ->assertSee('Katalog & Cari Buku')
            ->assertSee('Pinjaman Saya')
            ->assertSee('Riwayat Peminjaman')
            ->assertSee('Buku Dipinjam')
            ->assertSee('Tenggat Terdekat')
            ->assertSee('Buku Dikembalikan')
            ->assertSee('Keterlambatan')
            ->assertSee('Pinjam Buku Baru')
            ->assertSee('Rekomendasi Buku')
            ->assertSee('id="theme-toggle"', false)
            ->assertSee('id="website-menu-toggle"', false)
            ->assertSee('id="website-sidebar"', false)
            ->assertSee('id="navbar-search"', false);
    }

    public function test_user_dashboard_shows_loans_and_book_recommendations(): void
    {
        $user = $this->makeUser();

        $dueSoon = $this->makeBook('Biologi Kelas XI');
        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $dueSoon->id,
            'tgl_peminjaman' => now()->subDays(4)->toDateString(),
            'batas_peminjaman' => now()->addDays(2)->toDateString(),
        ]);

        $overdue = $this->makeBook('Laskar Pelangi');
        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $overdue->id,
            'tgl_peminjaman' => now()->subDays(10)->toDateString(),
            'batas_peminjaman' => now()->subDay()->toDateString(),
        ]);

        $returned = $this->makeBook('Fisika Terapan XI');
        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $returned->id,
            'tgl_peminjaman' => now()->subDays(20)->toDateString(),
            'batas_peminjaman' => now()->subDays(13)->toDateString(),
            'tgl_pengembalian' => now()->subDays(15)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('Biologi Kelas XI')
            ->assertSee('Laskar Pelangi')
            ->assertSee('Fisika Terapan XI')
            ->assertSee('Terlambat 1 Hari')
            ->assertSee('Sedang Dipinjam')
            ->assertSee('Pinjam Buku')
            ->assertSee('Pinjaman Lainnya')
            ->assertSee('Kuota pinjam: 2/5 terpakai')
            ->assertSee('33% Dikembalikan');
    }

    public function test_borrow_is_blocked_when_active_loan_limit_is_reached(): void
    {
        $user = $this->makeUser();

        for ($i = 1; $i <= Peminjaman::MAX_ACTIVE_LOANS; $i++) {
            $book = $this->makeBook('Buku Aktif '.$i);

            Peminjaman::create([
                'user_id' => $user->id,
                'buku_id' => $book->id,
                'tgl_peminjaman' => now()->toDateString(),
                'batas_peminjaman' => now()->addDays(7)->toDateString(),
            ]);
        }

        $newBook = $this->makeBook('Buku Baru');

        $this->actingAs($user)
            ->post(route('buku.borrow', $newBook))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('peminjaman', [
            'user_id' => $user->id,
            'buku_id' => $newBook->id,
        ]);
    }

    public function test_user_can_mark_notifications_as_read(): void
    {
        $user = $this->makeUser();

        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\DueSoonNotification',
            'data' => ['message' => 'Batas pengembalian buku mendekat.'],
        ]);

        $this->assertNull($notification->read_at);

        $this->actingAs($user)
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('Batas pengembalian buku mendekat.');

        $this->actingAs($user)
            ->post(route('notifications.read'))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_login_redirects_member_to_beranda(): void
    {
        $user = $this->makeUser();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('beranda'));
    }
}
