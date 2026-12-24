<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');
        $path = tempnam(sys_get_temp_dir(), 'avatar').'.png';
        file_put_contents($path, $png);

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    private function makeUser(array $attrs = []): User
    {
        return User::create(array_merge([
            'username' => 'pengguna-uji',
            'email' => 'pengguna@example.test',
            'password' => 'password',
            'role' => 'pengguna',
        ], $attrs));
    }

    public function test_guest_cannot_access_profile_page(): void
    {
        $this->get(route('profil'))->assertRedirect(route('login'));
    }

    public function test_profile_page_renders_forms_labels_and_password_toggles(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->get(route('profil'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Foto Profil')
            ->assertSee('Informasi Akun')
            ->assertSee('Detail Informasi Pribadi')
            ->assertSee('Keamanan &amp; Ubah Password', false)
            ->assertSee('for="username"', false)
            ->assertSee('for="email"', false)
            ->assertSee('for="no_whatsapp"', false)
            ->assertSee('for="alamat"', false)
            ->assertSee('for="current_password"', false)
            ->assertSee('for="password"', false)
            ->assertSee('for="password_confirmation"', false)
            ->assertSee('data-toggle-password="current_password"', false)
            ->assertSee('data-toggle-password="password"', false)
            ->assertSee('data-toggle-password="password_confirmation"', false)
            ->assertSee('id="avatar-initial"', false)
            ->assertSee('role="tablist"', false)
            ->assertSee('role="tab"', false)
            ->assertSee('role="tabpanel"', false);
    }

    public function test_user_can_update_profile_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->put(route('profil.update'), [
                'username' => 'pengguna-baru',
                'email' => 'baru@example.test',
                'no_whatsapp' => '0812-3456-7890',
                'alamat' => 'Jl. Merdeka No. 1, Bandung',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $user->refresh();

        $this->assertSame('pengguna-baru', $user->username);
        $this->assertSame('baru@example.test', $user->email);
        $this->assertSame('0812-3456-7890', $user->no_whatsapp);
        $this->assertSame('Jl. Merdeka No. 1, Bandung', $user->alamat);
        $this->assertNull($user->fotoProfilUrl());
    }

    public function test_profile_validation_errors_keep_old_input(): void
    {
        $user = $this->makeUser();
        $this->makeUser([
            'username' => 'pengguna-lain',
            'email' => 'lain@example.test',
        ]);

        $this->actingAs($user)
            ->put(route('profil.update'), [
                'username' => 'pengguna-baru',
                'email' => 'lain@example.test',
                'no_whatsapp' => '08abc!',
                'alamat' => 'Jl. Merdeka No. 1',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors(['email', 'no_whatsapp'])
            ->assertSessionHasInput('username', 'pengguna-baru')
            ->assertSessionHasInput('no_whatsapp', '08abc!');

        $this->assertSame('pengguna@example.test', $user->fresh()->email);
    }

    public function test_user_can_upload_and_replace_profile_photo(): void
    {
        Storage::fake('public');

        $user = $this->makeUser();

        $this->actingAs($user)
            ->put(route('profil.update'), [
                'username' => $user->username,
                'email' => $user->email,
                'foto_profil' => $this->fakePng('avatar.png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $user->refresh();
        $firstPath = $user->foto_profil;

        $this->assertNotEmpty($firstPath);
        $this->assertStringStartsWith('avatars/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $this->assertSame(asset('storage/'.$firstPath), $user->fotoProfilUrl());

        $this->actingAs($user)
            ->get(route('profil'))
            ->assertOk()
            ->assertSee($firstPath, false);

        $this->actingAs($user)
            ->put(route('profil.update'), [
                'username' => $user->username,
                'email' => $user->email,
                'foto_profil' => $this->fakePng('avatar-baru.png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $user->refresh();

        $this->assertNotSame($firstPath, $user->foto_profil);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($user->foto_profil);
    }

    public function test_profile_update_without_file_keeps_existing_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/lama.jpg', 'isi-foto-lama');

        $user = $this->makeUser(['foto_profil' => 'avatars/lama.jpg']);

        $this->actingAs($user)
            ->put(route('profil.update'), [
                'username' => 'tanpa-foto-baru',
                'email' => $user->email,
                'no_whatsapp' => '0812 3456 7890',
                'alamat' => '',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $user->refresh();

        $this->assertSame('avatars/lama.jpg', $user->foto_profil);
        Storage::disk('public')->assertExists('avatars/lama.jpg');
    }

    public function test_invalid_profile_photo_is_rejected(): void
    {
        Storage::fake('public');

        $user = $this->makeUser();

        $this->actingAs($user)
            ->put(route('profil.update'), [
                'username' => $user->username,
                'email' => $user->email,
                'foto_profil' => UploadedFile::fake()->create('bukan-gambar.txt', 10, 'text/plain'),
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('foto_profil');

        $this->assertNull($user->fresh()->foto_profil);
    }

    public function test_oversized_profile_photo_is_rejected(): void
    {
        Storage::fake('public');

        $user = $this->makeUser();

        $this->actingAs($user)
            ->put(route('profil.update'), [
                'username' => $user->username,
                'email' => $user->email,
                'foto_profil' => UploadedFile::fake()->create('terlalu-besar.jpg', 2049, 'image/jpeg'),
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('foto_profil');

        $this->assertNull($user->fresh()->foto_profil);
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->put(route('profil.password'), [
                'current_password' => 'password',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Password berhasil diperbarui.');

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }

    public function test_password_change_rejects_wrong_current_password(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->put(route('profil.password'), [
                'current_password' => 'bukan-password',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors(['current_password'], null, 'passwordUpdate');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_change_rejects_mismatched_confirmation(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->put(route('profil.password'), [
                'current_password' => 'password',
                'password' => 'password-baru-123',
                'password_confirmation' => 'tidak-sama-123',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors(['password'], null, 'passwordUpdate');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
