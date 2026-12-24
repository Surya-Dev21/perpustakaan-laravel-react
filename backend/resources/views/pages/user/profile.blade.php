@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')
@php
    $initial = mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1));
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<div class="mx-auto max-w-[1400px] space-y-6">
    {{-- Header Hero Profil --}}
    <div class="overflow-hidden rounded-xl border border-border bg-card p-6 text-card-foreground sm:p-8">
        <div class="flex flex-col items-center gap-6 md:flex-row md:items-center md:gap-8">
            <div class="relative">
                <div class="h-28 w-28 overflow-hidden rounded-xl border-2 border-primary/20 bg-primary/10 sm:h-32 sm:w-32">
                    @if ($user->fotoProfilUrl())
                        <img id="avatar-preview" src="{{ $user->fotoProfilUrl() }}" alt="Foto profil {{ $user->username }}" class="h-full w-full object-cover">
                    @else
                        <span id="avatar-initial" class="flex h-full w-full items-center justify-center text-4xl font-bold text-primary">{{ $initial }}</span>
                        <img id="avatar-preview" alt="" class="hidden h-full w-full object-cover">
                    @endif
                </div>

                <label for="foto_profil" aria-label="Ubah foto profil" class="absolute -bottom-2 -right-2 flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl bg-primary text-primary-foreground ring-4 ring-card transition-colors hover:bg-primary/90 {{ $focusRing }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2Z" />
                        <circle cx="12" cy="13" r="4" />
                    </svg>
                </label>
            </div>

            <div class="flex-1 text-center md:text-left">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-2.5">
                    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $user->username }}</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        {{ $user->role === 'admin' ? 'Admin Aktif' : 'Anggota Aktif' }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-muted-foreground">{{ $user->email }}</p>

                <div class="mt-4 flex flex-wrap items-center justify-center md:justify-start gap-4 text-xs font-medium text-muted-foreground">
                    <div class="flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Bergabung sejak {{ $user->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                    </div>
                    @if($user->no_whatsapp)
                    <div class="flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        {{ $user->no_whatsapp }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Tab Modern --}}
    <div class="-mb-px flex gap-2 overflow-x-auto border-b border-border" role="tablist" aria-label="Menu Pengaturan Profil">
        <button type="button" role="tab" aria-selected="true" aria-controls="tab-profil" id="btn-tab-profil" class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap border-b-2 border-primary px-4 py-3 text-sm font-semibold text-primary transition-colors cursor-pointer {{ $focusRing }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Informasi Pribadi &amp; Kontak
        </button>
        <button type="button" role="tab" aria-selected="false" aria-controls="tab-keamanan" id="btn-tab-keamanan" class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap border-b-2 border-transparent px-4 py-3 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors cursor-pointer {{ $focusRing }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Keamanan &amp; Password
        </button>
    </div>

    {{-- Panel Tab 1: Informasi Pribadi & Kontak --}}
    <div id="tab-profil" role="tabpanel" aria-labelledby="btn-tab-profil" class="space-y-6">
        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                {{-- Foto upload info card --}}
                <div class="lg:col-span-4 space-y-6">
                    <section class="rounded-xl border border-border bg-card p-6 text-card-foreground">
                        <h2 class="text-base font-semibold">Foto Profil</h2>
                        <p class="mt-1 text-xs text-muted-foreground">Format JPG atau PNG, maksimal 2 MB.</p>

                        <div class="mt-4">
                            <input id="foto_profil" name="foto_profil" type="file" accept="image/jpeg,image/png" class="sr-only">
                            <label for="foto_profil" class="btn-primary w-full justify-center cursor-pointer {{ $focusRing }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                Pilih Foto Baru
                            </label>
                            <p id="foto-profil-name" class="mt-2 text-center text-xs font-medium text-foreground truncate" aria-live="polite"></p>

                            @error('foto_profil')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </section>

                    <section class="rounded-xl border border-border bg-card p-6 text-card-foreground">
                        <h2 class="text-base font-semibold">Informasi Akun</h2>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-3 border-b border-border pb-2.5">
                                <dt class="text-muted-foreground">Username</dt>
                                <dd class="font-medium truncate">{{ $user->username }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 border-b border-border pb-2.5">
                                <dt class="text-muted-foreground">Peran</dt>
                                <dd><span class="badge-success">{{ ucfirst($user->role) }}</span></dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-muted-foreground">Terdaftar</dt>
                                <dd class="font-medium">{{ $user->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>

                {{-- Form Utama --}}
                <div class="lg:col-span-8">
                    <section class="rounded-xl border border-border bg-card p-6 sm:p-8 text-card-foreground">
                        <h2 class="text-lg font-semibold">Detail Informasi Pribadi</h2>
                        <p class="mt-1 text-sm text-muted-foreground">Perbarui informasi nama, alamat email, nomor WhatsApp, dan alamat tempat tinggal Anda.</p>

                        <div class="mt-6 space-y-5">
                            <div>
                                <label for="username" class="label">Nama Lengkap / Username</label>
                                <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" autocomplete="username" class="input mt-1.5" required>
                                @error('username')
                                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="email" class="label">Alamat Email</label>
                                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" class="input mt-1.5" required>
                                    @error('email')
                                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="no_whatsapp" class="label">No. WhatsApp</label>
                                    <input id="no_whatsapp" name="no_whatsapp" type="text" inputmode="tel" placeholder="081234567890" value="{{ old('no_whatsapp', $user->no_whatsapp) }}" autocomplete="tel" class="input mt-1.5">
                                    @error('no_whatsapp')
                                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="alamat" class="label">Alamat Tempat Tinggal</label>
                                <textarea id="alamat" name="alamat" rows="3" autocomplete="street-address" class="input mt-1.5 h-auto py-2.5" placeholder="Masukkan alamat lengkap...">{{ old('alamat', $user->alamat) }}</textarea>
                                @error('alamat')
                                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-8 flex items-center justify-end gap-3 pt-5 border-t border-border">
                            <a href="{{ route('profil') }}" class="btn-primary cursor-pointer">Batal</a>
                            <button type="submit" class="btn-primary cursor-pointer">Simpan Perubahan</button>
                        </div>
                    </section>
                </div>
            </div>
        </form>
    </div>

    {{-- Panel Tab 2: Keamanan & Password --}}
    <div id="tab-keamanan" role="tabpanel" aria-labelledby="btn-tab-keamanan" class="space-y-6 hidden">
        <form method="POST" action="{{ route('profil.password') }}">
            @csrf
            @method('PUT')

            <div class="mx-auto max-w-3xl">
                <section class="rounded-xl border border-border bg-card p-6 sm:p-8 text-card-foreground">
                    <h2 class="text-lg font-semibold">Keamanan &amp; Ubah Password</h2>
                    <p class="mt-1 text-sm text-muted-foreground">Pastikan akun Anda menggunakan password yang kuat dan unik.</p>

                    <div class="mt-6 space-y-5">
                        <div>
                            <label for="current_password" class="label">Password Saat Ini</label>
                            <div class="relative mt-1.5">
                                <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input pr-11">
                                <button type="button" data-toggle-password="current_password" aria-label="Tampilkan password saat ini" aria-pressed="false" class="absolute right-1 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}">
                                    <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                </button>
                            </div>
                            @error('current_password', 'passwordUpdate')
                                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="password" class="label">Password Baru</label>
                                <div class="relative mt-1.5">
                                    <input id="password" name="password" type="password" autocomplete="new-password" class="input pr-11">
                                    <button type="button" data-toggle-password="password" aria-label="Tampilkan password baru" aria-pressed="false" class="absolute right-1 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}">
                                        <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                    </button>
                                </div>
                                <p class="mt-1.5 text-xs text-muted-foreground">Minimal 8 karakter.</p>
                                @error('password', 'passwordUpdate')
                                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="label">Konfirmasi Password Baru</label>
                                <div class="relative mt-1.5">
                                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input pr-11">
                                    <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi password baru" aria-pressed="false" class="absolute right-1 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}">
                                        <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                    </button>
                                </div>
                                @error('password_confirmation', 'passwordUpdate')
                                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end pt-5 border-t border-border">
                        <button type="submit" class="btn-primary cursor-pointer">Perbarui Password</button>
                    </div>
                </section>
            </div>
        </form>
    </div>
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

        // Tab switching
        var btnProfil = document.getElementById('btn-tab-profil');
        var btnKeamanan = document.getElementById('btn-tab-keamanan');
        var tabProfil = document.getElementById('tab-profil');
        var tabKeamanan = document.getElementById('tab-keamanan');

        function selectTab(target) {
            if (!btnProfil || !btnKeamanan || !tabProfil || !tabKeamanan) {
                return;
            }

            var isProfil = target === 'profil';
            var active = isProfil ? btnProfil : btnKeamanan;
            var inactive = isProfil ? btnKeamanan : btnProfil;

            active.setAttribute('aria-selected', 'true');
            active.className = 'inline-flex shrink-0 items-center gap-2 whitespace-nowrap border-b-2 border-primary px-4 py-3 text-sm font-semibold text-primary transition-colors cursor-pointer {{ $focusRing }}';
            inactive.setAttribute('aria-selected', 'false');
            inactive.className = 'inline-flex shrink-0 items-center gap-2 whitespace-nowrap border-b-2 border-transparent px-4 py-3 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors cursor-pointer {{ $focusRing }}';

            tabProfil.classList.toggle('hidden', !isProfil);
            tabKeamanan.classList.toggle('hidden', isProfil);
        }

        if (btnProfil && btnKeamanan) {
            btnProfil.addEventListener('click', function () { selectTab('profil'); });
            btnKeamanan.addEventListener('click', function () { selectTab('keamanan'); });

            [btnProfil, btnKeamanan].forEach(function (btn) {
                btn.addEventListener('keydown', function (event) {
                    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
                        return;
                    }
                    event.preventDefault();
                    var next = btn === btnProfil ? btnKeamanan : btnProfil;
                    selectTab(next === btnProfil ? 'profil' : 'keamanan');
                    next.focus();
                });
            });

            @if ($errors->passwordUpdate->any())
                selectTab('keamanan');
                var firstPasswordError = tabKeamanan.querySelector('input[type="password"]');
                if (firstPasswordError) {
                    firstPasswordError.focus();
                }
            @endif
        }

        // Password toggles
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
