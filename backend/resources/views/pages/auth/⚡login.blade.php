<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Login - Perpustakaan')] class extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public bool $showPassword = false;

    public function mount()
    {
        if (Auth::check()) {
            return $this->redirectFor(Auth::user()->role);
        }
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Email atau password salah.');

            return;
        }

        session()->regenerate();

        return $this->redirectFor(Auth::user()->role);
    }

    protected function redirectFor(?string $role)
    {
        return redirect()->intended($role === 'admin' ? route('admin.dashboard') : route('katalog'));
    }
}; ?>

<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-100 via-background to-blue-50 px-4 py-10">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-lg shadow-primary/25">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                    <path d="M6 6h10" />
                    <path d="M6 10h10" />
                </svg>
            </span>
            <h1 class="text-2xl font-bold">Selamat Datang</h1>
            <p class="mt-1 text-sm text-muted-foreground">Masuk ke akun Anda untuk mengakses katalog perpustakaan</p>
        </div>

        <div class="card p-6 sm:p-8">
            @error('email')
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                    {{ $message }}
                </div>
            @enderror

            <form wire:submit="login" class="space-y-4">
                <div class="space-y-1.5">
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" wire:model="email" autocomplete="email" placeholder="nama@email.com" class="input">
                    @error('email')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="label">Password</label>
                    <div class="relative">
                        <input id="password" type="{{ $showPassword ? 'text' : 'password' }}" wire:model="password" autocomplete="current-password" placeholder="Masukkan password" class="input pr-10">
                        <button type="button" wire:click="$toggle('showPassword')" class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-1.5 text-muted-foreground hover:bg-muted" aria-label="Tampilkan password">
                            @if ($showPassword)
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" /><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" /><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" /><line x1="2" y1="2" x2="22" y2="22" /></svg>
                            @else
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                            @endif
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-muted-foreground">
                    <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-input">
                    Ingat saya
                </label>

                <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled" wire:target="login">
                    <span wire:loading.remove wire:target="login">Login</span>
                    <span wire:loading wire:target="login">Sedang masuk...</span>
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-muted-foreground">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
