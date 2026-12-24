<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRoleSwitchTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'username' => $role === 'admin' ? 'admin-uji' : 'anggota-uji',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
        ]);
    }

    public function test_member_can_open_login_form_to_switch_account(): void
    {
        $member = $this->makeUser('pengguna', 'anggota@example.test');

        $this->actingAs($member)
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Selamat datang kembali');
    }

    public function test_switching_from_member_to_admin_after_borrowing_lands_on_admin_dashboard(): void
    {
        $member = $this->makeUser('pengguna', 'anggota@example.test');
        $admin = $this->makeUser('admin', 'admin@example.test');

        // Simulasikan sesi anggota yang baru saja selesai meminjam buku.
        $this->actingAs($member)->get(route('dipinjam'))->assertOk();

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_login_ignores_stale_intended_user_url(): void
    {
        $admin = $this->makeUser('admin', 'admin@example.test');

        $this->withSession(['url.intended' => route('dipinjam')])
            ->post(route('login'), [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_member_login_ignores_stale_intended_admin_url(): void
    {
        $member = $this->makeUser('pengguna', 'anggota@example.test');

        $this->withSession(['url.intended' => route('admin.dashboard')])
            ->post(route('login'), [
                'email' => $member->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('beranda'));
    }

    public function test_admin_always_lands_on_admin_dashboard_even_with_intended_url(): void
    {
        $admin = $this->makeUser('admin', 'admin@example.test');

        $this->withSession(['url.intended' => route('admin.loans')])
            ->post(route('login'), [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_cannot_access_user_pages(): void
    {
        $admin = $this->makeUser('admin', 'admin@example.test');

        foreach (['beranda', 'katalog', 'dipinjam', 'riwayat', 'profil'] as $route) {
            $this->actingAs($admin)
                ->get(route($route))
                ->assertRedirect(route('admin.dashboard'));
        }
    }

    public function test_root_redirects_admin_to_admin_dashboard(): void
    {
        $admin = $this->makeUser('admin', 'admin@example.test');

        $this->actingAs($admin)
            ->get('/')
            ->assertRedirect(route('admin.dashboard'));
    }
}
