@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="mx-auto max-w-6xl">
    <header class="mb-6">
        <h1 class="text-2xl font-bold sm:text-3xl">Kelola Pengguna</h1>
        <p class="mt-1 text-sm text-muted-foreground">Kelola informasi dan akun pengguna perpustakaan.</p>
    </header>

    @include('partials.flash')

    <div class="card mb-4 p-4">
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-5">
            @csrf
            <div>
                <label class="block text-xs font-medium mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" class="input">
                @error('username')
                    <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="input">
                @error('email')
                    <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Password</label>
                <input type="password" name="password" placeholder="Password" class="input">
                @error('password')
                    <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-end">
                <select name="role" class="input">
                    <option value="pengguna">Pengguna</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Tambah Pengguna</button>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b p-4">
            <div>
                <h2 class="font-semibold">Daftar Pengguna</h2>
                <p class="text-sm text-muted-foreground">Jumlah pengguna: {{ $users->total() }}</p>
            </div>
            <form method="GET" class="flex gap-2">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari username atau email..." class="input input-bordered w-full max-w-xs">
            </form>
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
                    @forelse ($users as $index => $user)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ (($users->currentPage() - 1) * $users->perPage()) + $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $user->username }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="badge badge-ghost">{{ $user->role }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-destructive hover:text-destructive">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-muted-foreground">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 flex justify-end">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
