@extends('layouts.app')

@section('title', 'Daftar - Perpustakaan')

@section('content')
<div x-data="{
        username: @js(old('username', '')),
        email: @js(old('email', '')),
        password: '',
        passwordConfirmation: '',
        showPassword: false,
        capsLock: false,
        submitting: false,
        showErrorAlert: true,
        get passwordStrength() {
            if (!this.password) return null;
            const hasLetter = /[a-zA-Z]/.test(this.password);
            const hasNumber = /\d/.test(this.password);
            const hasSymbol = /[^a-zA-Z0-9]/.test(this.password);

            if (this.password.length < 6) {
                return {
                    label: 'Minimal 6 karakter (' + this.password.length + '/6)',
                    cls: 'text-red-600'
                };
            }
            if (hasLetter && hasNumber && (this.password.length >= 8 || hasSymbol)) {
                return {
                    label: 'Password kuat',
                    cls: 'text-emerald-600'
                };
            }
            return {
                label: 'Password cukup',
                cls: 'text-[#2554c7]'
            };
        },
        get confirmationStatus() {
            if (!this.passwordConfirmation) return null;
            return this.password === this.passwordConfirmation
                ? { match: true, label: 'Password cocok', cls: 'text-emerald-600' }
                : { match: false, label: 'Password belum cocok', cls: 'text-red-600' };
        }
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
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <line x1="19" x2="19" y1="8" y2="14" />
                    <line x1="22" x2="16" y1="11" y2="11" />
                </svg>
            </span>
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-[#f5c400]">Perpustakaan</p>
        </div>

        {{-- Kartu Form Registrasi --}}
        <div class="w-full rounded-xl border border-[#dce4f2] bg-white p-6 shadow-2xl shadow-[#141b33]/25 sm:p-8">
            <div class="mb-6 space-y-1.5 text-center">
                <h1 class="text-xl font-bold tracking-tight text-[#141b33] sm:text-2xl">Buat Akun Baru</h1>
                <p class="text-sm text-[#5a6582]">Daftar untuk mulai meminjam koleksi buku di perpustakaan.</p>
            </div>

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
                  action="{{ route('register') }}"
                  @submit="submitting = true"
                  class="space-y-4">
                @csrf

                {{-- Input Username --}}
                <div>
                    <label for="username" class="mb-1.5 block text-sm font-medium text-[#141b33]">Username</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9aa3b8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            x-model="username"
                            autocomplete="username"
                            placeholder="Minimal 3 karakter"
                            @if (!$errors->any()) autofocus @endif
                            required
                            style="padding-left: 2.4rem;"
                            class="w-full rounded-lg border {{ $errors->has('username') ? 'border-red-400' : 'border-[#dce4f2]' }} bg-white px-3 py-2.5 text-sm text-[#141b33] placeholder:text-[#9aa3b8] transition-colors focus:border-[#2554c7] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30"
                        />
                    </div>
                    @error('username')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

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
                    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-1.5">
                        <label for="password" class="block text-sm font-medium text-[#141b33]">Password</label>
                        <div class="flex items-center gap-2">
                            <span x-show="capsLock"
                                  x-transition.opacity
                                  style="display: none;"
                                  class="rounded border border-amber-200 bg-amber-50 px-1.5 py-0.5 text-xs font-medium text-amber-700">
                                Caps Lock
                            </span>
                            <span x-show="passwordStrength !== null"
                                  x-text="passwordStrength?.label"
                                  :class="passwordStrength?.cls"
                                  style="display: none;"
                                  class="text-xs font-medium"></span>
                        </div>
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
                            autocomplete="new-password"
                            placeholder="Minimal 6 karakter"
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
                            <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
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

                {{-- Input Konfirmasi Password --}}
                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-[#141b33]">Konfirmasi Password</label>
                        <span x-show="confirmationStatus !== null"
                              x-text="confirmationStatus?.label"
                              :class="confirmationStatus?.cls"
                              style="display: none;"
                              class="text-xs font-medium"></span>
                    </div>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9aa3b8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            x-model="passwordConfirmation"
                            autocomplete="new-password"
                            placeholder="Ulangi password Anda"
                            required
                            style="padding-left: 2.4rem;"
                            class="w-full rounded-lg border border-[#dce4f2] bg-white px-3 py-2.5 text-sm text-[#141b33] placeholder:text-[#9aa3b8] transition-colors focus:border-[#2554c7] focus:outline-none focus:ring-2 focus:ring-[#2554c7]/30"
                        />
                    </div>
                </div>

                {{-- Tombol Daftar --}}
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
                    <span x-text="submitting ? 'Memproses...' : 'Daftar Sekarang'">Daftar Sekarang</span>
                </button>
            </form>

            {{-- Footer Login --}}
            <div class="mt-6 border-t border-[#dce4f2] pt-5 text-center">
                <p class="text-sm text-[#5a6582]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#2554c7] transition-colors hover:text-[#0b248a] hover:underline">
                        Login di sini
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