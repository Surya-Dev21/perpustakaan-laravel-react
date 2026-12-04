@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<div class="mx-auto max-w-md">
    <header class="mb-6">
        <a href="{{ route('admin.categories') }}" class="btn-outline btn-sm inline-flex items-center gap-1">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7" /><path d="M19 12H5" /></svg>
            Kembali
        </a>
        <h1 class="mt-2 text-2xl font-bold">Edit Kategori</h1>
    </header>

    @include('partials.flash')

    <form method="POST" action="{{ route('admin.categories.update', $kategori) }}" class="card p-6 space-y-4">
        @csrf @method('PUT')
        <div>
            <label for="nama_kategori" class="label">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" placeholder="Nama kategori" class="input" required>
            @error('nama_kategori')
                <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.categories') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
