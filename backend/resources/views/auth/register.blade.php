@extends('layouts.app')

@section('title', 'Daftar - Perpustakaan')

@section('content')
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
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="username" class="label">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" placeholder="Username Anda" class="input">
                    @error('username')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" class="input">
                    @error('email')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="label">Password</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter" class="input">
                    @error('password')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="label">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password" class="input">
                    @error('password_confirmation')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full">
                    Daftar
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-muted-foreground">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
