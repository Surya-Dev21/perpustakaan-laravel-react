@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="mx-auto max-w-4xl">
    <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold sm:text-3xl">Kelola Kategori Buku</h1>
            <p class="mt-1 text-sm text-muted-foreground">Tambah, ubah, atau hapus kategori. Kategori yang masih dipakai buku tidak dapat dihapus.</p>
        </div>
        <a href="{{ route('admin.books') }}" class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium transition-colors hover:bg-muted focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">Kembali ke Buku</a>
    </header>

    @include('partials.flash')

    <div class="card mb-4 p-4">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="flex flex-wrap items-start gap-2">
            @csrf
            <div class="min-w-[220px] flex-1">
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Nama kategori..." class="input">
                @error('nama_kategori')
                    <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">
                Tambah
            </button>
        </form>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                <tr>
                    <th class="px-4 py-3">Nama Kategori</th>
                    <th class="px-4 py-3">Total Buku</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $kategori)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-medium">{{ $kategori->nama_kategori }}</td>
                        <td class="px-4 py-3">
                            <span class="badge badge-ghost">{{ $kategori->buku_count }} buku</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('admin.categories.edit', $kategori) }}" class="btn btn-ghost btn-sm" title="Edit kategori">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M13 19.5L2 12l10-6 10 6L13 19.5z" />
                                        <path d="M2 12l10-6 10 6" />
                                    </svg>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $kategori) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Kategori yang memiliki relasi buku tidak dapat dihapus.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm text-destructive hover:text-destructive" title="Hapus kategori">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18" />
                                            <path d="M19 6l-5 9L5 6l-5 9" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-10 text-center text-muted-foreground">Belum ada kategori tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 flex justify-end">
        {{ $categories->links() }}
    </div>
</div>
@endsection
