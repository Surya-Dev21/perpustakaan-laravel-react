@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')
@php
    $initial = mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1));
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<div class="mx-auto max-w-[1400px] space-y-6">
    <div>
        <h1 class="text-xl font-bold tracking-tight sm:text-2xl">Profil Saya</h1>
        <p class="mt-1 text-sm text-muted-foreground">Kelola informasi data diri, foto profil, keamanan akun, dan kontak Anda.</p>
    </div>

    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kolom kiri: foto profil & info akun --}}
            <section class="rounded-xl border border-border bg-card p-6 text-card-foreground lg:col-span-4" aria-labelledby="foto-profil-heading">
                <h2 id="foto-profil-heading" class="text-base font-semibold">Foto Profil &amp; Info Akun</h2>

                <div class="mt-6">
                    <div class="relative mx-auto h-32 w-32">
                        <div class="h-32 w-32 overflow-hidden rounded-full border-2 border-border bg-blue-50 dark:bg-blue-900/30">
                            @if ($user->fotoProfilUrl())
                                <img id="avatar-preview" src="{{ $user->fotoProfilUrl() }}" alt="Foto profil {{ $user->username }}" class="h-full w-full object-cover">
                            @else
                                <span id="avatar-initial" class="flex h-full w-full items-center justify-center text-4xl font-bold text-blue-700 dark:text-blue-300">{{ $initial }}</span>
                                <img id="avatar-preview" alt="" class="hidden h-full w-full object-cover">
                            @endif
                        </div>

                        <label for="foto_profil" aria-label="Ubah foto profil" class="absolute bottom-1 right-1 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-blue-600 text-white ring-4 ring-card transition-colors hover:bg-blue-700 {{ $focusRing }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2Z" />
                                <circle cx="12" cy="13" r="4" />
                            </svg>
                        </label>
                    </div>

                    <div class="mt-5 text-center">
                        <label for="foto_profil" class="btn-outline btn-sm cursor-pointer {{ $focusRing }}">Ubah Foto Profil</label>
                        <input id="foto_profil" name="foto_profil" type="file" accept="image/jpeg,image/png" class="sr-only">

                        <p class="mt-2 text-xs text-muted-foreground">Format JPG atau PNG, maksimal 2 MB</p>
                        <p id="foto-profil-name" class="mx-auto mt-1 max-w-full truncate text-xs font-medium text-foreground" aria-live="polite"></p>

                        @error('foto_profil')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <dl class="mt-6 space-y-3 border-t border-border pt-5 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted-foreground">Username</dt>
                        <dd class="truncate font-medium">{{ $user->username }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted-foreground">Role</dt>
                        <dd>
                            <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">{{ $user->role === 'admin' ? 'Admin Aktif' : 'Anggota Aktif' }}</span>
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted-foreground">Bergabung</dt>
                        <dd class="font-medium">{{ $user->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Kolom kanan: informasi pribadi & kontak --}}
            <div class="lg:col-span-8">
                <section class="h-full rounded-xl border border-border bg-card p-6 text-card-foreground" aria-labelledby="informasi-heading">
                    <h2 id="informasi-heading" class="text-base font-semibold">Informasi Pribadi &amp; Kontak</h2>
                    <p class="mt-1 text-sm text-muted-foreground">Pastikan data diri dan kontak Anda selalu aktif untuk pemberitahuan peminjaman.</p>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="username" class="label">Nama Lengkap</label>
                            <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" autocomplete="username" class="input mt-1.5" required>
                            @error('username')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="email" class="label">Email</label>
                                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" class="input mt-1.5" required>
                                @error('email')
                                    <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="no_whatsapp" class="label">No. WhatsApp</label>
                                <input id="no_whatsapp" name="no_whatsapp" type="text" inputmode="tel" placeholder="0812-3456-7890" value="{{ old('no_whatsapp', $user->no_whatsapp) }}" autocomplete="tel" class="input mt-1.5">
                                @error('no_whatsapp')
                                    <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="alamat" class="label">Alamat Tempat Tinggal</label>
                            <textarea id="alamat" name="alamat" rows="3" autocomplete="street-address" class="input mt-1.5 h-auto py-2">{{ old('alamat', $user->alamat) }}</textarea>
                            @error('alamat')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-5">
                        <a href="{{ route('profil') }}" class="btn-outline cursor-pointer">Batal</a>
                        <button type="submit" class="btn-primary cursor-pointer">Simpan Perubahan</button>
                    </div>
                </section>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('profil.password') }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="hidden lg:col-span-4 lg:block" aria-hidden="true"></div>

            <section class="rounded-xl border border-border bg-card p-6 text-card-foreground lg:col-span-8" aria-labelledby="keamanan-heading">
                <h2 id="keamanan-heading" class="text-base font-semibold">Keamanan &amp; Ubah Password</h2>
                <p class="mt-1 text-sm text-muted-foreground">Perbarui password akun Anda secara berkala agar tetap aman.</p>

                <div class="mt-5 space-y-4">
                    <div>
                        <label for="current_password" class="label">Password Saat Ini</label>
                        <div class="relative mt-1.5">
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input pr-11">
                            <button type="button" data-toggle-password="current_password" aria-label="Tampilkan password saat ini" aria-pressed="false" class="absolute right-1 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}">
                                <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                        @error('current_password', 'passwordUpdate')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="label">Password Baru</label>
                            <div class="relative mt-1.5">
                                <input id="password" name="password" type="password" autocomplete="new-password" class="input pr-11">
                                <button type="button" data-toggle-password="password" aria-label="Tampilkan password baru" aria-pressed="false" class="absolute right-1 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}">
                                    <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                            <p class="mt-1.5 text-xs text-muted-foreground">Minimal 8 karakter.</p>
                            @error('password', 'passwordUpdate')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="label">Konfirmasi Password Baru</label>
                            <div class="relative mt-1.5">
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input pr-11">
                                <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi password baru" aria-pressed="false" class="absolute right-1 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}">
                                    <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                            @error('password_confirmation', 'passwordUpdate')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-5">
                    <button type="submit" class="btn-primary cursor-pointer">Ubah Password</button>
                </div>
            </section>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('foto_profil');
        var preview = document.getElementById('avatar-preview');
        var initial = document.getElementById('avatar-initial');
        var fileName = document.getElementById('foto-profil-name');

        if (input) {
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) {
                    return;
                }

                if (preview) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                }

                if (initial) {
                    initial.classList.add('hidden');
                }

                if (fileName) {
                    fileName.textContent = file.name;
                }
            });
        }

        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                var field = document.getElementById(button.getAttribute('data-toggle-password'));
                if (!field) {
                    return;
                }

                var show = field.type === 'password';
                field.type = show ? 'text' : 'password';
                button.setAttribute('aria-pressed', show ? 'true' : 'false');
                button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');

                var openIcon = button.querySelector('[data-eye-open]');
                var closedIcon = button.querySelector('[data-eye-closed]');

                if (openIcon) {
                    openIcon.classList.toggle('hidden', show);
                }

                if (closedIcon) {
                    closedIcon.classList.toggle('hidden', !show);
                }
            });
        });
    })();
</script>
@endpush
