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

<div class="relative isolate flex min-h-svh items-center justify-center overflow-hidden bg-[#f7f1e8] px-4 py-10 sm:px-6">
    {{-- Library-themed background --}}
    <img
        src="{{ asset('images/library-login-bg.svg') }}"
        alt=""
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 -z-20 h-full w-full object-cover"
    />

    {{-- Soft cream overlay keeps the form readable on every screen size --}}
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-b from-[#f7f1e8]/20 via-[#f7f1e8]/55 to-[#f7f1e8]/90"
    ></div>

    <main class="relative z-10 w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-[#8a3b2f] text-[#fff8ef] shadow-lg shadow-[#8a3b2f]/20">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-[#8a3b2f]">Perpustakaan</p>
        </div>

        <flux:card class="w-full border-[#e4d9c9] bg-[#fffdf8]/95 p-6 shadow-xl shadow-[#6b4a32]/10 backdrop-blur-sm sm:p-8">
            <div class="mb-6 space-y-2 text-center">
                <flux:heading size="xl" class="text-[#241e17]">Selamat datang kembali</flux:heading>
                <flux:text class="text-[#6b5e4f]">
                    Masuk ke akun Anda untuk menjelajahi koleksi perpustakaan.
                </flux:text>
            </div>

            <form wire:submit="login" class="space-y-5">
                <flux:input
                    label="Email"
                    type="email"
                    wire:model="email"
                    autocomplete="email"
                    placeholder="nama@email.com"
                />

                <flux:input
                    label="Password"
                    type="password"
                    wire:model="password"
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    viewable
                />

                <flux:checkbox wire:model="remember" label="Ingat saya" />

                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full"
                    wire:loading.attr="disabled"
                    wire:target="login"
                >
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Sedang masuk...</span>
                </flux:button>
            </form>

            <div class="mt-6 border-t border-[#e4d9c9] pt-5 text-center">
                <flux:text class="text-sm text-[#6b5e4f]">
                    Belum punya akun?
                    <flux:link href="{{ route('register') }}" class="font-semibold">
                        Daftar sekarang
                    </flux:link>
                </flux:text>
            </div>
        </flux:card>

        <p class="mt-5 text-center text-xs text-[#6b5e4f]">
            © {{ date('Y') }} Perpustakaan. Temukan, baca, dan pinjam buku favorit Anda.
        </p>
    </main>
</div>
