<?php

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Kelola Pengguna - Perpustakaan')] class extends Component
{
    public string $search = '';

    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'pengguna';

    public ?int $editingId = null;
    public string $edit_username = '';
    public string $edit_email = '';
    public string $edit_password = '';
    public string $edit_role = 'pengguna';

    public ?int $deletingId = null;

    public string $success = '';
    public string $error = '';

    #[Computed]
    public function users()
    {
        $query = User::query();

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('username', 'like', $term)->orWhere('email', 'like', $term);
            });
        }

        return $query->orderBy('id')->get();
    }

    public function add()
    {
        $validated = $this->validate([
            'username' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,pengguna',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        User::create($validated);

        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'pengguna';
        $this->success = 'Pengguna berhasil ditambahkan.';
        $this->error = '';
    }

    public function edit(int $id): void
    {
        $user = User::find($id);

        if (! $user) {
            $this->error = 'Pengguna tidak ditemukan.';

            return;
        }

        $this->editingId = $user->id;
        $this->edit_username = $user->username;
        $this->edit_email = $user->email;
        $this->edit_password = '';
        $this->edit_role = $user->role;
        $this->success = '';
        $this->error = '';
        $this->resetValidation();
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->edit_username = '';
        $this->edit_email = '';
        $this->edit_password = '';
        $this->edit_role = 'pengguna';
        $this->resetValidation();
    }

    public function update()
    {
        $user = User::find($this->editingId);

        if (! $user) {
            $this->error = 'Pengguna tidak ditemukan.';

            return;
        }

        $validated = $this->validate([
            'edit_username' => 'required|string|min:3|max:100',
            'edit_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'edit_password' => 'nullable|string|min:6',
            'edit_role' => 'required|in:admin,pengguna',
        ], [
            'edit_username.required' => 'Username wajib diisi.',
            'edit_username.min' => 'Username minimal 3 karakter.',
            'edit_email.required' => 'Email wajib diisi.',
            'edit_email.email' => 'Format email tidak valid.',
            'edit_email.unique' => 'Email sudah digunakan.',
            'edit_password.min' => 'Password minimal 6 karakter.',
            'edit_role.required' => 'Role wajib dipilih.',
            'edit_role.in' => 'Role tidak valid.',
        ]);

        $user->username = $validated['edit_username'];
        $user->email = $validated['edit_email'];
        $user->role = $validated['edit_role'];

        if (filled($validated['edit_password'] ?? null)) {
            $user->password = $validated['edit_password'];
        }

        $user->save();

        $this->cancelEdit();
        $this->success = 'Data pengguna berhasil diperbarui.';
        $this->error = '';
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->success = '';
        $this->error = '';
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function delete(): void
    {
        $user = User::find($this->deletingId);

        if (! $user) {
            $this->error = 'Pengguna tidak ditemukan.';
            $this->deletingId = null;

            return;
        }

        if (Peminjaman::where('user_id', $user->id)->whereNull('tgl_pengembalian')->exists()) {
            $this->error = 'Pengguna masih memiliki peminjaman aktif dan tidak dapat dihapus.';
            $this->deletingId = null;

            return;
        }

        if (Peminjaman::where('user_id', $user->id)->exists()) {
            $this->error = 'Pengguna memiliki riwayat peminjaman dan tidak dapat dihapus.';
            $this->deletingId = null;

            return;
        }

        if ($user->id === auth()->id()) {
            $this->error = 'Anda tidak dapat menghapus akun Anda sendiri.';
            $this->deletingId = null;

            return;
        }

        $nama = $user->username;
        $user->delete();

        if ($this->editingId === $user->id) {
            $this->cancelEdit();
        }

        $this->deletingId = null;
        $this->success = "Pengguna \"{$nama}\" berhasil dihapus.";
        $this->error = '';
    }
}; ?>

<div class="min-h-screen bg-background">
    @include('partials.admin-navbar')

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Kelola Pengguna</h1>
            <p class="mt-1 text-sm text-muted-foreground">Kelola informasi dan akun pengguna perpustakaan.</p>
        </header>

        @if ($error)
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $error }}</div>
        @endif
        @if ($success)
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $success }}</div>
        @endif

        <div class="card mb-4 p-4">
            <form wire:submit="add" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <input type="text" wire:model="username" placeholder="Username" class="input">
                    @error('username') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="email" wire:model="email" placeholder="Email" class="input">
                    @error('email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="password" wire:model="password" placeholder="Password" class="input">
                    @error('password') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <select wire:model="role" class="input">
                    <option value="pengguna">Pengguna</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" class="btn-primary">Tambah Pengguna</button>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b p-4">
                <div>
                    <h2 class="font-semibold">Daftar Pengguna</h2>
                    <p class="text-sm text-muted-foreground">Jumlah pengguna: {{ $this->users->count() }}</p>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari username atau email..." class="input w-full max-w-xs">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->users as $index => $user)
                            <tr wire:key="user-{{ $user->id }}" class="border-t">
                                <td class="px-4 py-3">{{ $index + 1 }}</td>
                                @if ($editingId === $user->id)
                                    <td class="px-4 py-3">
                                        <input type="text" wire:model="edit_username" class="input h-8">
                                        @error('edit_username') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="email" wire:model="edit_email" class="input h-8">
                                        @error('edit_email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                                        <input type="password" wire:model="edit_password" placeholder="Password baru (opsional)" class="input mt-1 h-8">
                                        @error('edit_password') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                                    </td>
                                    <td class="px-4 py-3">
                                        <select wire:model="edit_role" class="input h-8">
                                            <option value="pengguna">Pengguna</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end gap-1">
                                            <button type="button" wire:click="update" class="btn-primary btn-sm">Simpan</button>
                                            <button type="button" wire:click="cancelEdit" class="btn-outline btn-sm">Batal</button>
                                        </div>
                                    </td>
                                @else
                                    <td class="px-4 py-3 font-medium">{{ $user->username }}</td>
                                    <td class="px-4 py-3">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        <span class="badge {{ $user->role === 'admin' ? 'badge-success' : 'badge-secondary' }}">{{ $user->role }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end gap-1">
                                            <button type="button" wire:click="edit({{ $user->id }})" class="btn-outline btn-sm">Edit</button>
                                            <button type="button" wire:click="confirmDelete({{ $user->id }})" class="btn-ghost btn-sm text-destructive hover:text-destructive">Hapus</button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-muted-foreground">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    @if ($deletingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="card w-full max-w-md p-6">
                <h2 class="text-lg font-semibold text-destructive">Hapus Pengguna</h2>
                <p class="mt-2 text-sm text-muted-foreground">Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="cancelDelete" class="btn-outline">Batal</button>
                    <button type="button" wire:click="delete" class="btn-destructive">Ya, Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
