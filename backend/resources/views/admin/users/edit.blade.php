@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
@php
    $avatarColors = [
        'bg-blue-600', 'bg-violet-700', 'bg-emerald-700', 'bg-teal-700', 'bg-indigo-600', 'bg-amber-700',
    ];

    $field = 'w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none';
    $focus = 'transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40';

    $isCurrentUser = auth()->id() === $user->id;
    $isAdmin = strtolower($user->role) === 'admin';
    $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($user->username), 0, 2));
    $avatarBg = $avatarColors[$user->id % count($avatarColors)];

    $alpineState = [
        'username' => old('username', $user->username),
        'email' => old('email', $user->email),
        'password' => '',
        'role' => old('role', $user->role),
        'initial' => [
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ],
    ];
@endphp

<div x-data="{
        ...@js($alpineState),
        showPassword: false,
        submitting: false,
        get isDirty() {
            return this.username !== this.initial.username
                || this.email !== this.initial.email
                || this.password !== ''
                || this.role !== this.initial.role;
        },
        get strength() {
            if (!this.password) return null;
            const hasLetter = /[a-zA-Z]/.test(this.password);
            const hasNumber = /\d/.test(this.password);
            const hasSymbol = /[^a-zA-Z0-9]/.test(this.password);

            if (this.password.length < 8) {
                return {
                    label: 'Terlalu pendek (' + this.password.length + '/8)',
                    cls: 'text-red-600 dark:text-red-400'
                };
            }
            if (hasLetter && hasNumber && (this.password.length >= 10 || hasSymbol)) {
                return {
                    label: 'Password kuat',
                    cls: 'text-emerald-700 dark:text-emerald-300'
                };
            }
            return {
                label: 'Password cukup',
                cls: 'text-blue-700 dark:text-blue-300'
            };
        }
     }"
     @beforeunload.window="if (isDirty && !submitting) { $event.preventDefault(); $event.returnValue = ''; }"
     class="mx-auto w-full"
     style="max-width: 36rem;">

    {{-- Header & Navigasi Kembali --}}
    <header class="mb-6">
        <a href="{{ route('admin.users') }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 {{ $focus }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7" /><path d="M19 12H5" /></svg>
            Kembali ke Daftar Pengguna
        </a>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Edit Pengguna</h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Perbarui informasi akun, kata sandi, atau hak akses pengguna.</p>
            </div>
            <span x-show="isDirty"
                  x-transition.opacity
                  style="display: none;"
                  class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 px-2.5 py-0.5 text-xs font-medium">
                Belum disimpan
            </span>
        </div>
    </header>

    @include('partials.flash')

    <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
        {{-- Ringkasan Identitas Akun --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 px-5 py-4">
            <div class="flex min-w-0 items-center gap-3">
                <span class="h-10 w-10 shrink-0 rounded-full flex items-center justify-center text-sm font-bold text-white select-none {{ $avatarBg }}" aria-hidden="true">
                    {{ $initials }}
                </span>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-50" x-text="username || {{ json_encode($user->username) }}">{{ $user->username }}</p>
                        @if ($isCurrentUser)
                            <span class="rounded-full bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 text-xs font-medium text-blue-700 dark:text-blue-300">Akun Anda</span>
                        @endif
                    </div>
                    <p class="truncate text-xs text-slate-500 dark:text-slate-400" x-text="email || {{ json_encode($user->email) }}">{{ $user->email }}</p>
                </div>
            </div>

            @if ($isAdmin)
                <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 px-2.5 py-0.5 text-xs font-medium">
                    Admin
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 px-2.5 py-0.5 text-xs font-medium">
                    Pengguna
                </span>
            @endif
        </div>

        {{-- Form Edit Pengguna --}}
        <form method="POST"
              action="{{ route('admin.users.update', $user) }}"
              @submit="submitting = true"
              class="p-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="username" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                        Username <span class="text-red-600 dark:text-red-400">*</span>
                    </label>
                    <input type="text"
                           id="username"
                           name="username"
                           x-model="username"
                           placeholder="Contoh: budi_santoso"
                           required
                           class="{{ $field }}">
                    @error('username')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                        Email <span class="text-red-600 dark:text-red-400">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           x-model="email"
                           placeholder="nama@email.com"
                           required
                           class="{{ $field }}">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <div class="mb-1 flex items-center justify-between gap-2">
                    <label for="password" class="block text-xs font-medium text-slate-700 dark:text-slate-300">
                        Password Baru <span class="font-normal text-slate-400 dark:text-slate-500">(Opsional)</span>
                    </label>
                    <span x-show="strength !== null"
                          x-text="strength?.label"
                          :class="strength?.cls"
                          style="display: none;"
                          class="text-xs font-medium"></span>
                </div>
                <div class="relative">
                    <input :type="showPassword ? 'text' : 'password'"
                           type="password"
                           id="password"
                           name="password"
                           x-model="password"
                           placeholder="Kosongkan jika tidak ingin mengubah password"
                           style="padding-right: 2.25rem;"
                           class="{{ $field }}">
                    <button type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                            title="Tampilkan atau sembunyikan password"
                            style="right: 0.75rem;"
                            class="absolute top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                    </button>
                </div>
                <p class="mt-1 text-xs text-slate-400 dark:text-slate-500">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
                @error('password')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                    Role Akses <span class="text-red-600 dark:text-red-400">*</span>
                </label>

                @if ($isCurrentUser)
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <select id="role"
                            disabled
                            style="opacity: 0.65; cursor: not-allowed;"
                            class="{{ $field }}">
                        <option value="pengguna" {{ $user->role === 'pengguna' ? 'selected' : '' }}>Pengguna</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Role akun yang sedang Anda gunakan tidak dapat diubah untuk mencegah kehilangan akses admin.
                    </p>
                @else
                    <select id="role"
                            name="role"
                            x-model="role"
                            required
                            class="{{ $field }}">
                        <option value="pengguna">Pengguna — Akses peminjaman &amp; katalog buku</option>
                        <option value="admin">Admin — Akses penuh pengelolaan sistem</option>
                    </select>
                @endif

                @error('role')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Footer Aksi --}}
            <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 dark:border-slate-700 pt-4">
                <a href="{{ route('admin.users') }}"
                   class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium px-4 py-2 {{ $focus }}">
                    Batal
                </a>
                <button type="submit"
                        :disabled="submitting"
                        :style="submitting ? 'opacity: 0.7; cursor: wait;' : ''"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 inline-flex items-center gap-2 {{ $focus }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5" /></svg>
                    <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection