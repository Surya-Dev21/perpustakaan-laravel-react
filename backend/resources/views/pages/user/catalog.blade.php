@extends('layouts.app')

@section('title', 'Katalog Buku - Perpustakaan')

@section('content')
<div class="min-h-screen bg-background">
    @include('partials.user-navbar')

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <header class="mb-6">
            <h1 class="text-2xl font-bold sm:text-3xl">Katalog Buku</h1>
            <p class="mt-1 text-sm text-muted-foreground">Temukan buku yang ingin Anda baca.</p>
        </header>

        <form method="GET" action="{{ route('katalog') }}" class="card mb-6 p-4">
            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul, penulis, penerbit, atau ISBN..."
                        class="input pl-9"
                        aria-label="Cari buku"
                    >
                </div>
                <button type="submit" class="btn-primary">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('katalog') }}" class="btn-outline">Reset</a>
                @endif
            </div>
        </form>

        @if ($books->isEmpty())
            <div class="card p-12 text-center">
                <h3 class="text-lg font-semibold">Buku tidak ditemukan</h3>
                <p class="mt-1 text-sm text-muted-foreground">Coba gunakan kata kunci pencarian yang berbeda.</p>
            </div>
        @else
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold">Daftar Buku</h2>
                <span class="text-sm text-muted-foreground">{{ $books->count() }} buku</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($books as $book)
                    <article class="card flex flex-col overflow-hidden">
                        <div class="flex h-52 items-center justify-center bg-muted/40">
                            @php
                                $coverSrc = $book['cover_url'] ?? null;
                            @endphp
                            @if ($coverSrc)
                                <img src="{{ $coverSrc }}"
                                     alt="{{ $book['judul'] }}"
                                     loading="lazy"
                                     onerror="this.style.display='none'; this.nextElementSibling?.classList.remove('hidden');"
                                     class="h-full w-full object-contain p-2">
                                <span class="hidden text-xs text-muted-foreground">Tidak ada cover</span>
                            @else
                                <span class="text-xs text-muted-foreground">Tidak ada cover</span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-4">
                            <span class="badge-secondary w-fit">{{ $book['kategori'] }}</span>
                            <h3 class="mt-2 line-clamp-2 font-semibold">{{ $book['judul'] }}</h3>
                            <p class="mt-1 text-sm text-muted-foreground">{{ $book['penulis'] ?: 'Penulis tidak diketahui' }}</p>
                            <p class="text-xs text-muted-foreground/70">{{ $book['penerbit'] ?: 'Penerbit tidak diketahui' }}</p>

                            <div class="mt-3 flex items-center justify-between">
                                <span class="badge {{ $book['stok_tersedia'] > 0 ? 'badge-success' : 'badge-destructive' }}">
                                    {{ $book['stok_tersedia'] > 0 ? 'Tersedia' : 'Tidak tersedia' }}
                                </span>
                                <span class="text-xs text-muted-foreground">Stok: {{ $book['stok_tersedia'] }}/{{ $book['stok'] }}</span>
                            </div>

                            @if ($book['sudah_dipinjam'])
                                <p class="mt-2 text-xs font-medium text-blue-600">Sedang Anda pinjam</p>
                            @endif

                            <a href="{{ route('buku.detail', $book['id']) }}" class="btn-outline mt-4 w-full">Detail</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</div>
@endsection
