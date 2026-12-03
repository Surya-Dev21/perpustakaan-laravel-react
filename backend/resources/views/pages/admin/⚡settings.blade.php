<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Settings - Perpustakaan')] class extends Component
{
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount()
    {
        $user = Auth::user();

        $this->username = $user->username;
        $this->email = $user->email;
    }

    public function save()
    {
        $user = Auth::user();

        $validated = $this->validate([
            'username' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->username = $validated['username'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        $this->reset('password', 'password_confirmation');

        session()->flash('success', 'Profil admin berhasil diperbarui.');
    }
}; ?>

<div>
    <div class="mx-auto max-w-2xl">
        <header class="mb-6">
            <flux:heading size="xl">Settings</flux:heading>
            <flux:text class="mt-1">Perbarui informasi profil akun admin Anda.</flux:text>
        </header>

        <flux:card class="p-6">
            <form wire:submit="save" class="space-y-5">
                <flux:input
                    label="Username"
                    type="text"
                    wire:model="username"
                    autocomplete="username"
                    placeholder="Username admin"
                />
                @error('username')
                    <p class="text-xs text-destructive">{{ $message }}</p>
                @enderror

                <flux:input
                    label="Email"
                    type="email"
                    wire:model="email"
                    autocomplete="email"
                    placeholder="nama@email.com"
                />
                @error('email')
                    <p class="text-xs text-destructive">{{ $message }}</p>
                @enderror

                <flux:input
                    label="Password Baru"
                    type="password"
                    wire:model="password"
                    autocomplete="new-password"
                    placeholder="Kosongkan jika tidak ingin mengubah"
                    viewable
                />
                @error('password')
                    <p class="text-xs text-destructive">{{ $message }}</p>
                @enderror

                <flux:input
                    label="Konfirmasi Password Baru"
                    type="password"
                    wire:model="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                />

                <div class="flex items-center gap-3 pt-2">
                    <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">Simpan Perubahan</span>
                        <span wire:loading wire:target="save">Menyimpan...</span>
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</div>
