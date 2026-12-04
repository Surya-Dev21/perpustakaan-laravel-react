@extends('layouts.admin')

@section('title', '{{ $isEdit ? 'Ubah Informasi Buku' : 'Tambah Buku Baru' }}')

@section('content')
<div class="mx-auto max-w-4xl">
    <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">{{ $isEdit ? 'Ubah Informasi Buku' : 'Tambah Buku Baru' }}</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                {{ $isEdit ? 'Perbarui metadata buku, kuantitas stok, dan kategori.' : 'Lengkapi informasi metadata buku ke dalam katalog perpustakaan.' }}
            </p>
        </div>
        <a href="{{ route('admin.books') }}" class="btn-outline">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7" /><path d="M19 12H5" /></svg>
            Kembali
        </a>
    </header>

    @include('partials.flash')

    <form method="POST" action="{{ $isEdit ? route('admin.books.update', $buku) : route('admin.books.store') }}" class="space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="card">
            <div class="border-b p-5">
                <h2 class="text-base font-semibold">Metadata Buku</h2>
                <p class="text-sm text-muted-foreground">Informasi identitas publikasi buku perpustakaan.</p>
            </div>
            <div class="grid gap-4 p-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="isbn" class="label">Nomor ISBN <span class="text-destructive">*</span></label>
                    <input id="isbn" type="text" name="isbn" value="{{ old('isbn', $buku?->isbn ?? '') }}" placeholder="Contoh: 978-602-03-8591-4" class="input">
                    @error('isbn')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="judul" class="label">Judul Buku <span class="text-destructive">*</span></label>
                    <input id="judul" type="text" name="judul" value="{{ old('judul', $buku?->judul ?? '') }}" placeholder="Masukkan judul buku lengkap" class="input">
                    @error('judul')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="penulis" class="label">Nama Penulis <span class="text-destructive">*</span></label>
                    <input id="penulis" type="text" name="penulis" value="{{ old('penulis', $buku?->penulis ?? '') }}" placeholder="Contoh: Andrea Hirata" class="input">
                    @error('penulis')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="penerbit" class="label">Penerbit <span class="text-destructive">*</span></label>
                    <input id="penerbit" type="text" name="penerbit" value="{{ old('penerbit', $buku?->penerbit ?? '') }}" placeholder="Contoh: Gramedia Pustaka Utama" class="input">
                    @error('penerbit')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="tahun_terbit" class="label">Tahun Terbit <span class="text-destructive">*</span></label>
                    <input id="tahun_terbit" type="number" name="tahun_terbit" min="1900" max="{{ now()->year + 1 }}" value="{{ old('tahun_terbit', $buku?->tahun_terbit ?? now()->year) }}" placeholder="Contoh: 2024" class="input">
                    @error('tahun_terbit')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="kategori_id" class="label">Kategori Buku <span class="text-destructive">*</span></label>
                    <select id="kategori_id" name="kategori_id" class="input">
                        <option value="">Pilih kategori buku</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku?->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="border-b p-5">
                <h2 class="text-base font-semibold">Stok & Sinopsis</h2>
                <p class="text-sm text-muted-foreground">Kelola jumlah fisik buku yang tersedia dan ringkasan isi buku.</p>
            </div>
            <div class="grid gap-4 p-5 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="stok" class="label">Jumlah Stok Fisik <span class="text-destructive">*</span></label>
                    <input id="stok" type="number" name="stok" min="0" value="{{ old('stok', $buku?->stok ?? 0) }}" placeholder="Jumlah stok eksemplar" class="input">
                    @error('stok')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="cover_id" class="label">Cover ID (Opsional)</label>
                    <input id="cover_id" type="number" name="cover_id" value="{{ old('cover_id', $buku?->cover_id ?? '') }}" placeholder="ID Cover gambar (opsional)" class="input">
                    @error('cover_id')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="deskripsi" class="label">Sinopsis / Ringkasan Buku</label>
                    <textarea id="deskripsi" rows="4" name="deskripsi" placeholder="Tuliskan sinopsis buku secara singkat..." class="input min-h-[110px]">{{ old('deskripsi', $buku?->deskripsi ?? '') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-2 border-t pt-4">
            <a href="{{ route('admin.books') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">
                {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Buku' }}
            </button>
        </div>
    </form>
</div>
@endsection
