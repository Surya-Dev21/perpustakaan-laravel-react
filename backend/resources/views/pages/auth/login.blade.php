@extends('layouts.app')

@section('content')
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

        <div class="w-full border-[#dce4f2] bg-white p-6 shadow-2xl shadow-[#141b33]/25 sm:p-8 rounded-lg">
            <div class="mb-6 space-y-2 text-center">
                <h1 class="text-xl font-bold text-[#141b33]">Selamat datang kembali</h1>
                <p class="text-[#5a6582]">Masuk ke akun Anda untuk menjelajahi koleksi perpustakaan.</p>
            </div>

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-[#141b33] mb-1">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        placeholder="nama@email.com"
                        required
                        class="w-full rounded-lg border border-[#dce4f2] px-3 py-2.5 text-[#141b33] placeholder:text-[#9aa3b8] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30 focus:border-[#2554c7]"
                    />
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-[#141b33] mb-1">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        required
                        class="w-full rounded-lg border border-[#dce4f2] px-3 py-2.5 text-[#141b33] placeholder:text-[#9aa3b8] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30 focus:border-[#2554c7]"
                    />
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-[#141b33] cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#dce4f2] text-[#2554c7] focus:ring-[#2554c7]" />
                    Ingat saya
                </label>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-[#f5c400] text-[#141b33] font-semibold py-2.5 px-4 transition-colors hover:bg-[#ffd84d] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30"
                >
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-[#dce4f2] pt-5 text-center">
                <p class="text-sm text-[#5a6582]">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#2554c7] hover:text-[#0b248a]">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-white/80">
            © {{ date('Y') }} Perpustakaan. Temukan, baca, dan pinjam buku favorit Anda.
        </p>
    </main>
</div>
@endsection