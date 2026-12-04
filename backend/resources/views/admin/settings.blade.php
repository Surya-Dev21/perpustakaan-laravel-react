@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="mx-auto max-w-2xl">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Settings</h1>
        <p class="mt-1 text-sm text-muted-foreground">Perbarui informasi profil akun admin Anda.</p>
    </header>

    @include('partials.flash')

    <form method="POST" action="{{ route('admin.settings.update') }}" class="card p-6 space-y-5">
        @csrf @method('PUT')
        <div>
            <label for="username" class="label">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" autocomplete="username" placeholder="Username admin" class="input" required>
            @error('username')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" placeholder="nama@email.com" class="input" required>
            @error('email')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="label">Password Baru</label>
            <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengubah" class="input">
            @error('password')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Konfirmasi Password Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password baru" class="input">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
