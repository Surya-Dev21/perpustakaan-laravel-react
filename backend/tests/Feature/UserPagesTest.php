<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    private function makeBook(string $judul = 'Buku Uji'): Buku
    {
        $kategori = Kategori::create(['nama_kategori' => 'Fiksi']);

        return Buku::create([
            'isbn' => '9780000000001',
            'judul' => $judul,
            'penulis' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun_terbit' => 2026,
            'kategori_id' => $kategori->id,
            'stok' => 2,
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

        $this->actingAs($user)->get(route('dipinjam'))->assertOk()->assertSee($book->judul);
        $this->actingAs($user)->get(route('riwayat'))->assertOk()->assertSee($book->judul);
    }
}
