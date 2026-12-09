@extends('layouts.app')

@section('content')
<div x-data="{
        email: @js(old('email', '')),
        password: '',
        showPassword: false,
        capsLock: false,
        submitting: false,
        showErrorAlert: true
     }"
     @keydown.window="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
     @keyup.window="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
     class="relative isolate flex min-h-svh flex-col items-center justify-center overflow-hidden bg-[#f4f7fc] px-4 py-10 sm:px-6">

    {{-- Background Foto Perpustakaan --}}
    <img
        src="{{ asset('images/library-login.jpg') }}"
        alt=""
        aria-hidden="true"
        loading="eager"
        class="pointer-events-none absolute inset-0 -z-20 h-full w-full object-cover"
    />

    {{-- Overlay Navy --}}
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-b from-[#0b248a]/85 via-[#0b248a]/70 to-[#141b33]/92"
    ></div>

    <main class="relative z-10 w-full max-w-md">
        {{-- Identitas Brand --}}
        <div class="mb-6 text-center">
            <span class="mx-auto mb-3 flex size-14 items-center justify-center rounded-2xl bg-[#f5c400] text-[#141b33] shadow-lg shadow-[#141b33]/30">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-[#f5c400]">Perpustakaan</p>
        </div>

        {{-- Kartu Form Login --}}
        <div class="w-full rounded-xl border border-[#dce4f2] bg-white p-6 shadow-2xl shadow-[#141b33]/25 sm:p-8">
            <div class="mb-6 space-y-1.5 text-center">
                <h1 class="text-xl font-bold tracking-tight text-[#141b33] sm:text-2xl">Selamat datang kembali</h1>
                <p class="text-sm text-[#5a6582]">Masuk ke akun Anda untuk menjelajahi koleksi perpustakaan.</p>
            </div>

            {{-- Notifikasi Status Sesi (misal: setelah reset password) --}}
            @if (session('status'))
                <div role="status" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Alert Error Validasi (Dismissible) --}}
            @if ($errors->any())
                <div x-show="showErrorAlert"
                     x-transition.opacity
                     role="alert"
                     class="mb-4 flex items-start justify-between gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <div class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button"
                            @click="showErrorAlert = false"
                            aria-label="Tutup peringatan"
                            class="shrink-0 rounded p-0.5 text-red-500 hover:bg-red-100 hover:text-red-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" /></svg>
                    </button>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('login') }}"
                  @submit="submitting = true"
                  class="space-y-4">
                @csrf

                {{-- Input Email --}}
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-[#141b33]">Email</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9aa3b8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            x-model="email"
                            autocomplete="email"
                            placeholder="nama@email.com"
                            @if (!$errors->any()) autofocus @endif
                            required
                            style="padding-left: 2.4rem; padding-right: 2.25rem;"
                            class="w-full rounded-lg border {{ $errors->has('email') ? 'border-red-400' : 'border-[#dce4f2]' }} bg-white py-2.5 text-sm text-[#141b33] placeholder:text-[#9aa3b8] transition-colors focus:border-[#2554c7] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30"
                        />
                        <button type="button"
                                x-show="email.length > 0"
                                x-transition.opacity
                                @click="email = ''; $nextTick(() => document.getElementById('email').focus())"
                                title="Hapus email"
                                aria-label="Hapus email"
                                style="display: none; right: 0.75rem;"
                                class="absolute top-1/2 -translate-y-1/2 text-[#9aa3b8] hover:text-[#141b33]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" /></svg>
                        </button>
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password --}}
                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="password" class="block text-sm font-medium text-[#141b33]">Password</label>
                        <span x-show="capsLock"
                              x-transition.opacity
                              style="display: none;"
                              class="inline-flex items-center gap-1 rounded bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 border border-amber-200">
                            Caps Lock aktif
                        </span>
                    </div>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9aa3b8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            type="password"
                            id="password"
                            name="password"
                            x-model="password"
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            required
                            style="padding-left: 2.4rem; padding-right: 2.5rem;"
                            class="w-full rounded-lg border {{ $errors->has('password') ? 'border-red-400' : 'border-[#dce4f2]' }} bg-white py-2.5 text-sm text-[#141b33] placeholder:text-[#9aa3b8] transition-colors focus:border-[#2554c7] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30"
                        />
                        <button type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                title="Tampilkan atau sembunyikan password"
                                style="right: 0.75rem;"
                                class="absolute top-1/2 -translate-y-1/2 text-[#9aa3b8] transition-colors hover:text-[#141b33]">
                            {{-- Ikon Mata Terbuka --}}
                            <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            {{-- Ikon Mata Dicoret --}}
                            <svg x-show="showPassword" style="display: none;" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                <line x1="2" y1="2" x2="22" y2="22" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Ingat Saya & Lupa Password --}}
                <div class="flex flex-wrap items-center justify-between gap-2 pt-0.5">
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-[#141b33] select-none">
                        <input type="checkbox"
                               name="remember"
                               value="1"
                               {{ old('remember') ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-[#dce4f2] text-[#2554c7] focus:ring-[#2554c7]" />
                        <span>Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#2554c7] transition-colors hover:text-[#0b248a] hover:underline">
                            Lupa password?
                        </a>
                    @endif
                </div>

                {{-- Tombol Submit --}}
                <button
                    type="submit"
                    :disabled="submitting"
                    :style="submitting ? 'opacity: 0.75; cursor: wait;' : ''"
                    class="w-full rounded-lg bg-[#f5c400] px-4 py-2.5 text-sm font-semibold text-[#141b33] shadow-sm transition-colors hover:bg-[#ffd84d] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30 inline-flex items-center justify-center gap-2"
                >
                    <svg x-show="submitting"
                         style="display: none;"
                         class="h-4 w-4 animate-spin text-[#141b33]"
                         viewBox="0 0 24 24"
                         fill="none"
                         aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
                </button>
            </form>

            {{-- Footer Daftar Akun --}}
            <div class="mt-6 border-t border-[#dce4f2] pt-5 text-center">
                <p class="text-sm text-[#5a6582]">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#2554c7] transition-colors hover:text-[#0b248a] hover:underline">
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