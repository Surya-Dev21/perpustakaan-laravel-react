@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
@php
    $avatarColors = [
        'bg-blue-600', 'bg-violet-700', 'bg-emerald-700', 'bg-teal-700', 'bg-indigo-600', 'bg-amber-700',
    ];

    $field = 'w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none';
    $focus = 'transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40';
    $hasFormError = $errors->hasAny(['username', 'email', 'password', 'role']);

    $adminCount = $users->getCollection()->filter(fn ($u) => strtolower($u->role) === 'admin')->count();
    $penggunaCount = $users->getCollection()->filter(fn ($u) => strtolower($u->role) === 'pengguna')->count();
@endphp

<div x-data="{
        showCreate: {{ $hasFormError ? 'true' : 'false' }},
        showPassword: false,
        roleFilter: 'all',
        submittingCreate: false,
        submittingDelete: false,
        deleteModal: {
            open: false,
            action: '',
            username: '',
            email: ''
        },
        openDelete(action, username, email) {
            this.deleteModal = { open: true, action, username, email };
        },
        closeDelete() {
            if (!this.submittingDelete) {
                this.deleteModal.open = false;
            }
        }
     }"
     @keydown.escape.window="closeDelete()"
     class="mx-auto max-w-7xl">

    {{-- Header --}}
    <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Kelola Pengguna</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola informasi akun, hak akses role, dan pengguna perpustakaan.</p>
        </div>
        <button type="button"
                @click="showCreate = !showCreate; if (showCreate) $nextTick(() => $refs.usernameInput.focus())"
                :aria-expanded="showCreate.toString()"
                aria-controls="create-user-panel"
                class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 inline-flex items-center gap-2 {{ $focus }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19" x-show="!showCreate" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span x-text="showCreate ? 'Tutup Form' : 'Tambah Pengguna'">Tambah Pengguna</span>
        </button>
    </header>

    @include('partials.flash')

    {{-- Panel Form Tambah Pengguna --}}
    <div id="create-user-panel"
         x-show="showCreate"
         x-transition
         @if (!$hasFormError) style="display: none;" @endif
         class="mb-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4">
        <div class="mb-3 flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-50">Tambah Pengguna Baru</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Isi detail akun dan tentukan hak akses pengguna.</p>
            </div>
            <button type="button"
                    @click="showCreate = false"
                    aria-label="Tutup form tambah pengguna"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-700 dark:hover:text-slate-200 {{ $focus }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" /></svg>
            </button>
        </div>

        <form method="POST"
              action="{{ route('admin.users.store') }}"
              @submit="submittingCreate = true"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @csrf
            <div>
                <label for="username" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Username</label>
                <input id="username"
                       x-ref="usernameInput"
                       type="text"
                       name="username"
                       value="{{ old('username') }}"
                       placeholder="Contoh: budi_santoso"
                       required
                       class="{{ $field }}">
                @error('username')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com"
                       required
                       class="{{ $field }}">
                @error('email')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Password</label>
                <div class="relative">
                    <input id="password"
                           :type="showPassword ? 'text' : 'password'"
                           type="password"
                           name="password"
                           placeholder="Minimal 8 karakter"
                           style="padding-right: 2.25rem;"
                           required
                           class="{{ $field }}">
                    <button type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                            title="Tampilkan atau sembunyikan password"
                            style="right: 0.65rem;"
                            class="absolute top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Role</label>
                <select id="role" name="role" class="{{ $field }}">
                    <option value="pengguna" {{ old('role', 'pengguna') === 'pengguna' ? 'selected' : '' }}>Pengguna</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        :disabled="submittingCreate"
                        :style="submittingCreate ? 'opacity: 0.7; cursor: wait;' : ''"
                        class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 inline-flex items-center justify-center gap-2 {{ $focus }}">
                    <span x-text="submittingCreate ? 'Menyimpan...' : 'Simpan Pengguna'">Simpan Pengguna</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Card Tabel Daftar Pengguna --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
        {{-- Toolbar Pencarian & Filter Role --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-700 p-4">
            <div class="flex flex-wrap items-center gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-50">Daftar Pengguna</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Total {{ $users->total() }} akun terdaftar</p>
                </div>

                <div class="flex items-center gap-1.5" role="group" aria-label="Filter role pengguna">
                    <button type="button"
                            @click="roleFilter = 'all'"
                            :class="roleFilter === 'all'
                                ? 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-300'
                                : 'border-transparent bg-slate-100 text-slate-600 hover:bg-slate-200/70 dark:bg-slate-900/50 dark:text-slate-300 dark:hover:bg-slate-700'"
                            class="rounded-lg border text-xs font-medium px-2.5 py-1 transition-colors">
                        Semua
                    </button>
                    <button type="button"
                            @click="roleFilter = 'admin'"
                            :class="roleFilter === 'admin'
                                ? 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-300'
                                : 'border-transparent bg-slate-100 text-slate-600 hover:bg-slate-200/70 dark:bg-slate-900/50 dark:text-slate-300 dark:hover:bg-slate-700'"
                            class="rounded-lg border text-xs font-medium px-2.5 py-1 transition-colors">
                        Admin
                    </button>
                    <button type="button"
                            @click="roleFilter = 'pengguna'"
                            :class="roleFilter === 'pengguna'
                                ? 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-300'
                                : 'border-transparent bg-slate-100 text-slate-600 hover:bg-slate-200/70 dark:bg-slate-900/50 dark:text-slate-300 dark:hover:bg-slate-700'"
                            class="rounded-lg border text-xs font-medium px-2.5 py-1 transition-colors">
                        Pengguna
                    </button>
                </div>
            </div>

            <form method="GET" class="flex w-full sm:w-auto items-center gap-2">
                <div class="relative min-w-[240px] flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           aria-label="Cari pengguna"
                           placeholder="Cari username atau email..."
                           style="padding-right: 2.25rem;"
                           class="{{ $field }} pl-9">
                    @if (!empty($search))
                        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}"
                           title="Hapus pencarian"
                           aria-label="Hapus pencarian"
                           style="right: 0.75rem;"
                           class="absolute top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" /></svg>
                        </a>
                    @endif
                </div>
                <button type="submit" class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium px-3.5 py-2 {{ $focus }}">
                    Cari
                </button>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 w-14">No</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse ($users as $index => $user)
                        @php
                            $isCurrentUser = auth()->id() === $user->id;
                            $roleKey = strtolower($user->role);
                            $isAdmin = $roleKey === 'admin';
                            $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($user->username), 0, 2));
                            $avatarBg = $avatarColors[$user->id % count($avatarColors)];
                        @endphp
                        <tr x-show="roleFilter === 'all' || roleFilter === '{{ $roleKey }}'"
                            class="hover:bg-slate-50/70 dark:hover:bg-slate-700/40 transition-colors">
                            <td class="px-4 py-3 text-slate-500 dark:text-slate-400">
                                {{ (($users->currentPage() - 1) * $users->perPage()) + $index + 1 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="h-8 w-8 shrink-0 rounded-full flex items-center justify-center text-xs font-bold text-white select-none {{ $avatarBg }}" aria-hidden="true">
                                        {{ $initials }}
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-900 dark:text-slate-50">{{ $user->username }}</span>
                                        @if ($isCurrentUser)
                                            <span class="rounded-full bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 text-xs font-medium text-blue-700 dark:text-blue-300">Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <button type="button"
                                        x-data="{ copied: false }"
                                        @click="navigator.clipboard?.writeText({{ json_encode($user->email) }}); copied = true; setTimeout(() => copied = false, 1400)"
                                        title="Klik untuk menyalin email"
                                        class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-xs text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors {{ $focus }}">
                                    <span x-text="copied ? 'Tersalin!' : {{ json_encode($user->email) }}">{{ $user->email }}</span>
                                    <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2" /><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" /></svg>
                                </button>
                            </td>
                            <td class="px-4 py-3">
                                @if ($isAdmin)
                                    <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 px-2.5 py-0.5 text-xs font-medium">
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 px-2.5 py-0.5 text-xs font-medium">
                                        Pengguna
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       aria-label="Edit {{ $user->username }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 {{ $focus }}">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" /></svg>
                                        Edit
                                    </a>

                                    @if ($isCurrentUser)
                                        <button type="button"
                                                disabled
                                                style="opacity: 0.45; cursor: not-allowed;"
                                                title="Anda tidak dapat menghapus akun yang sedang digunakan"
                                                aria-label="Hapus {{ $user->username }} (nonaktif)"
                                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-400 dark:text-slate-500">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /></svg>
                                            Hapus
                                        </button>
                                    @else
                                        <button type="button"
                                                @click="openDelete({{ json_encode(route('admin.users.destroy', $user)) }}, {{ json_encode($user->username) }}, {{ json_encode($user->email) }})"
                                                aria-label="Hapus {{ $user->username }}"
                                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40 {{ $focus }}">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /></svg>
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                                <p class="font-medium text-slate-700 dark:text-slate-200">
                                    {{ !empty($search) ? 'Pengguna tidak ditemukan' : 'Belum ada data pengguna' }}
                                </p>
                                <p class="mt-1 text-xs">
                                    {{ !empty($search) ? 'Tidak ada akun yang cocok dengan kata kunci "' . $search . '".' : 'Klik tombol "Tambah Pengguna" di atas untuk membuat akun baru.' }}
                                </p>
                                @if (!empty($search))
                                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}"
                                       class="mt-3 inline-flex items-center rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 {{ $focus }}">
                                        Reset Pencarian
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                    @if ($users->count() > 0)
                        <tr x-show="(roleFilter === 'admin' && {{ $adminCount }} === 0) || (roleFilter === 'pengguna' && {{ $penggunaCount }} === 0)"
                            style="display: none;">
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                Tidak ada pengguna dengan role tersebut di halaman ini.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Footer & Pagination --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 dark:border-slate-700 px-4 py-3 text-sm text-slate-500 dark:text-slate-400">
            <span>Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna</span>
            <div>{{ $users->links() }}</div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus (Alpine.js) --}}
    <div x-show="deleteModal.open"
         x-transition.opacity
         role="dialog"
         aria-modal="true"
         aria-labelledby="delete-modal-title"
         @click.self="closeDelete()"
         style="display: none; position: fixed; inset: 0; z-index: 50; background-color: rgba(15, 23, 42, 0.55);"
         class="flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" /><line x1="12" y1="9" x2="12" y2="13" /><line x1="12" y1="17" x2="12.01" y2="17" /></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 id="delete-modal-title" class="text-base font-semibold text-slate-900 dark:text-slate-50">Hapus Akun Pengguna?</h3>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Anda akan menghapus akun <strong x-text="deleteModal.username" class="font-semibold text-slate-800 dark:text-slate-200"></strong> (<span x-text="deleteModal.email"></span>). Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <form :action="deleteModal.action"
                  method="POST"
                  @submit="submittingDelete = true"
                  class="mt-5 flex items-center justify-end gap-2">
                @csrf
                @method('DELETE')
                <button type="button"
                        @click="closeDelete()"
                        :disabled="submittingDelete"
                        class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium px-3.5 py-2 {{ $focus }}">
                    Batal
                </button>
                <button type="submit"
                        :disabled="submittingDelete"
                        :style="submittingDelete ? 'opacity: 0.7; cursor: wait;' : ''"
                        class="rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3.5 py-2 {{ $focus }}">
                    <span x-text="submittingDelete ? 'Menghapus...' : 'Ya, Hapus Pengguna'">Ya, Hapus Pengguna</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection