<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserAvatarTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $username, ?string $foto = null): User
    {
        return User::create([
            'username' => $username,
            'email' => strtolower(str_replace(' ', '.', $username)).'@example.test',
            'password' => 'password',
            'role' => $role,
            'foto_profil' => $foto,
        ]);
    }

    public function test_admin_users_page_shows_pengguna_profile_photo(): void
    {
        $admin = $this->makeUser('admin', 'Admin Uji');
        $user = $this->makeUser('pengguna', 'Surya Sugiri', 'avatars/surya.jpg');
        $photoUrl = $user->fotoProfilUrl();

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee($photoUrl, false);

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee($photoUrl, false);
    }

    public function test_admin_loans_and_history_show_borrower_profile_photo(): void
    {
        $admin = $this->makeUser('admin', 'Admin Uji');
        $user = $this->makeUser('pengguna', 'Surya Sugiri', 'avatars/surya.jpg');
        $kategori = Kategori::create(['nama_kategori' => 'Fiksi']);
        $buku = Buku::create([
            'isbn' => '9781234567890',
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun_terbit' => 2026,
            'kategori_id' => $kategori->id,
            'stok' => 3,
        ]);
        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tgl_peminjaman' => now()->toDateString(),
            'batas_peminjaman' => now()->addDays(7)->toDateString(),
        ]);
        $photoUrl = $user->fotoProfilUrl();

        $this->actingAs($admin)
            ->get(route('admin.loans'))
            ->assertOk()
            ->assertSee($photoUrl, false);

        $this->actingAs($admin)
            ->get(route('admin.returns'))
            ->assertOk()
            ->assertSee($photoUrl, false);

        $this->actingAs($admin)
            ->get(route('admin.history'))
            ->assertOk()
            ->assertSee($photoUrl, false);
    }

    public function test_activity_feed_includes_pengguna_profile_photo(): void
    {
        $admin = $this->makeUser('admin', 'Admin Uji');
        $user = $this->makeUser('pengguna', 'Surya Sugiri', 'avatars/surya.jpg');

        ActivityLog::create([
            'user_id' => $user->id,
            'description' => 'meminjam buku "Buku Uji"',
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.dashboard.activities'))
            ->assertOk()
            ->assertJsonPath('0.user', 'Surya Sugiri')
            ->assertJsonPath('0.photo', $user->fotoProfilUrl());
    }
}
