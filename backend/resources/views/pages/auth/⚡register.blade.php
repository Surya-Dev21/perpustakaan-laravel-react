<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Daftar - Perpustakaan')] class extends Component
{
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $showPassword = false;

    public function mount()
    {
        if (Auth::check()) {
            return $this->redirect(route('katalog'));
        }
    }

    public function register()
    {
        $validated = $this->validate([
            'username' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'pengguna',
        ]);

        Auth::login($user);
        session()->regenerate();

        session()->flash('success', 'Registrasi berhasil. Selamat datang!');

        return $this->redirect(route('katalog'));
    }
}; ?>

<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-100 via-background to-blue-50 px-4 py-10">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-lg shadow-primary/25">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <line x1="19" x2="19" y1="8" y2="14" />
                    <line x1="22" x2="16" y1="11" y2="11" />
                </svg>
            </span>
            <h1 class="text-2xl font-bold">Buat Akun Baru</h1>
            <p class="mt-1 text-sm text-muted-foreground">Daftar untuk mulai meminjam buku di perpustakaan</p>
        </div>

        <div class="card p-6 sm:p-8">
            <form wire:submit="register" class="space-y-4">
                <div class="space-y-1.5">
                    <label for="username" class="label">Username</label>
                    <input id="username" type="text" wire:model="username" autocomplete="username" placeholder="Username Anda" class="input">
                    @error('username') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" wire:model="email" autocomplete="email" placeholder="nama@email.com" class="input">
                    @error('email') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="label">Password</label>
                    <div class="relative">
                        <input id="password" type="{{ $showPassword ? 'text' : 'password' }}" wire:model="password" autocomplete="new-password" placeholder="Minimal 6 karakter" class="input pr-10">
                        <button type="button" wire:click="$toggle('showPassword')" class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1.5 text-muted-foreground hover:bg-muted" aria-label="Tampilkan password">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                        </button>
                    </div>
                    @error('password') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="label">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" placeholder="Ulangi password" class="input">
                </div>

                <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled" wire:target="register">
                    <span wire:loading.remove wire:target="register">Daftar</span>
                    <span wire:loading wire:target="register">Memproses...</span>
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-muted-foreground">
                Sudah punya akun?
                <a href="{{ route('login') }}" wire:navigate class="font-semibold text-primary hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</div>
