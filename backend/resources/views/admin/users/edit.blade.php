@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
<div class="mx-auto max-w-md">
    <header class="mb-6">
        <a href="{{ route('admin.users') }}" class="btn-outline btn-sm inline-flex items-center gap-1">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7" /><path d="M19 12H5" /></svg>
            Kembali
        </a>
        <h1 class="mt-2 text-2xl font-bold">Edit Pengguna</h1>
    </header>

    @include('partials.flash')

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card p-6 space-y-4">
        @csrf @method('PUT')
        <div>
            <label for="username" class="label">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" placeholder="Username" class="input" required>
            @error('username')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="email" class="label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Email" class="input" required>
            @error('email')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="password" class="label">Password Baru (Opsional)</label>
            <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" class="input">
            @error('password')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Role</label>
            <select name="role" class="input" required>
                <option value="pengguna" {{ old('role', $user->role) === 'pengguna' ? 'selected' : '' }}>Pengguna</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.users') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
