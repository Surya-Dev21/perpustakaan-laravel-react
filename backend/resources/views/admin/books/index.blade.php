@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')
<div class="mx-auto max-w-7xl">
    <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold sm:text-3xl">Kelola Buku Perpustakaan</h1>
            <p class="mt-1 text-sm text-muted-foreground">Kelola katalog buku, stok eksemplar, dan pantau status ketersediaan buku secara langsung.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories') }}" class="btn-outline">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z" /><circle cx="7" cy="7" r="1" /></svg>
                Kelola Kategori
            </a>
            <a href="{{ route('admin.books.create') }}" class="btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                Tambah Buku
            </a>
        </div>
    </header>

    @include('partials.flash')

    <div class="card mb-4 p-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="hidden" name="kategori" value="{{ $kategoriFilter }}">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <input type="hidden" name="sort" value="{{ $sortBy }}">
            <input type="hidden" name="order" value="{{ $order }}">
            <input type="hidden" name="per_page" value="{{ $perPage }}">

            <div class="relative min-w-[240px] flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul, penulis, penerbit, atau ISBN..." class="input pl-9">
            </div>

            <select name="kategori" class="input w-[180px]">
                <option value="all" {{ $kategoriFilter === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                @foreach ($categories as $kategori)
                    <option value="{{ $kategori->id }}" {{ $kategoriFilter == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>

            <select name="status" class="input w-[150px]">
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="tersedia" {{ $statusFilter === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ $statusFilter === 'habis' ? 'selected' : '' }}>Habis</option>
            </select>

            <select name="sort" class="input w-[170px]">
                <option value="id" {{ $sortBy === 'id' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                <option value="judul" {{ $sortBy === 'judul' ? 'selected' : '' }}>Judul</option>
                <option value="tahun_terbit" {{ $sortBy === 'tahun_terbit' ? 'selected' : '' }}>Tahun Terbit</option>
                <option value="stok" {{ $sortBy === 'stok' ? 'selected' : '' }}>Stok</option>
            </select>

            <select name="order" class="input w-[120px]">
                <option value="desc" {{ $order === 'desc' ? 'selected' : '' }}>Menurun</option>
                <option value="asc" {{ $order === 'asc' ? 'selected' : '' }}>Menaik</option>
            </select>

            <button type="submit" class="btn btn-outline">Terapkan</button>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Informasi Buku</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">ISBN</th>
                        <th class="px-4 py-3">Tahun</th>
                        <th class="px-4 py-3">Stok & Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paginator as $book)
                        <tr class="border-t">
                            <td class="max-w-[320px] px-4 py-3">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-semibold">{{ $book['judul'] }}</span>
                                    <span class="text-xs text-muted-foreground">oleh {{ $book['penulis'] }}</span>
                                    <span class="text-xs text-muted-foreground/70">{{ $book['penerbit'] }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge-secondary">{{ $book['kategori'] }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <code class="rounded border bg-muted/50 px-1.5 py-0.5 text-xs text-muted-foreground">{{ $book['isbn'] }}</code>
                            </td>
                            <td class="px-4 py-3">{{ $book['tahun_terbit'] }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.books.update-stock', $book['id']) }}" class="inline flex items-center gap-1">
                                    @csrf @method('PUT')
                                    <input type="number" name="stok" value="{{ $book['stok'] }}" min="0" class="input h-8 w-16 px-2 py-1" required>
                                    <button type="submit" class="btn h-7 w-7 bg-emerald-600 p-0 text-white hover:bg-emerald-700" title="Simpan stok">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5" /></svg>
                                    </button>
                                </form>
                                <span class="badge {{ $book['stok_tersedia'] > 0 ? 'badge-success' : 'badge-destructive' }} block mt-1 text-xs">
                                    {{ $book['stok_tersedia'] > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                                <span class="text-xs text-muted-foreground block">{{ $book['stok_tersedia'] }}/{{ $book['stok'] }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.books.edit', $book['id']) }}" class="btn-outline btn-sm">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 19.5L2 12l10-6 10 6L13 19.5z" /><path d="M2 12l10-6 10 6" /></svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.books.destroy', $book['id']) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini? Buku yang sedang memiliki peminjaman aktif atau riwayat peminjaman tidak dapat dihapus.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-ghost btn-sm text-destructive hover:text-destructive">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-muted-foreground">Tidak ada buku yang sesuai dengan filter atau pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t px-4 py-3 text-sm text-muted-foreground">
            <span>Menampilkan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} buku</span>
            <div>{{ $paginator->links() }}</div>
        </div>
    </div>
</div>
@endsection
