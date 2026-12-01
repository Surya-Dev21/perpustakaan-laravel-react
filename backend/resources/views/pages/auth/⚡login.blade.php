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

<div class="relative isolate flex min-h-svh flex-col items-center justify-center overflow-hidden bg-[#f4f7fc] px-4 py-10 sm:px-6">
    {{-- Real library photo background --}}
    <img
        src="{{ asset('images/library-login.jpg') }}"
        alt=""
        aria-hidden="true"
        loading="eager"
        class="pointer-events-none absolute inset-0 -z-20 h-full w-full object-cover"
    />

    {{-- Navy scrim keeps the form readable on any screen size --}}
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-b from-[#0b248a]/85 via-[#0b248a]/70 to-[#141b33]/92"
    ></div>

    <main class="relative z-10 w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-[#f5c400] text-[#141b33] shadow-lg shadow-[#141b33]/30">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-[#f5c400]">Perpustakaan</p>
        </div>

        <flux:card class="w-full border-[#dce4f2] bg-white p-6 shadow-2xl shadow-[#141b33]/25 sm:p-8">
            <div class="mb-6 space-y-2 text-center">
                <flux:heading size="xl" class="text-[#141b33]">Selamat datang kembali</flux:heading>
                <flux:text class="text-[#5a6582]">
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
                    class="w-full [--color-accent:#f5c400] [--color-accent-foreground:#141b33] hover:[--color-accent:#ffd84d]"
                    wire:loading.attr="disabled"
                    wire:target="login"
                >
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Sedang masuk...</span>
                </flux:button>
            </form>

            <div class="mt-6 border-t border-[#dce4f2] pt-5 text-center">
                <flux:text class="text-sm text-[#5a6582]">
                    Belum punya akun?
                    <flux:link href="{{ route('register') }}" class="font-semibold text-[#2554c7] hover:text-[#0b248a]">
                        Daftar sekarang
                    </flux:link>
                </flux:text>
            </div>
        </flux:card>

        <p class="mt-5 text-center text-xs text-white/80">
            © {{ date('Y') }} Perpustakaan. Temukan, baca, dan pinjam buku favorit Anda.
        </p>
    </main>

    <a
        href="https://unsplash.com/photos/books-on-shelves-1507842217343-583bb7270b66"
        target="_blank"
        rel="noopener noreferrer"
        class="relative z-10 mt-6 text-[0.7rem] text-white/60 hover:text-white/90"
    >
        Foto: Giammarco Boscaro / Unsplash
    </a>
</div>
