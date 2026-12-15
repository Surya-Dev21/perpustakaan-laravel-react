@extends('layouts.app')

@section('title', 'Katalog Buku - Perpustakaan')

@section('content')
@php
    $hasFilter = $search !== '' || filled($selectedCategory) || $onlyAvailable || $sort !== 'judul_asc';
@endphp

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
                <button type="submit" class="btn-primary cursor-pointer">Cari</button>
                @if ($hasFilter)
                    <a href="{{ route('katalog') }}" class="btn-outline">Reset</a>
                @endif
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-3">
                <label class="sr-only" for="filter-kategori">Kategori</label>
                <select
                    id="filter-kategori"
                    name="kategori"
                    onchange="this.form.submit()"
                    class="input h-10 w-full cursor-pointer sm:w-auto sm:min-w-44"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <label class="sr-only" for="filter-sort">Urutkan</label>
                <select
                    id="filter-sort"
                    name="sort"
                    onchange="this.form.submit()"
                    class="input h-10 w-full cursor-pointer sm:w-auto sm:min-w-40"
                >
                    <option value="judul_asc" @selected($sort === 'judul_asc')>Judul A–Z</option>
                    <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                    <option value="stok_desc" @selected($sort === 'stok_desc')>Stok Terbanyak</option>
                </select>

                <label class="flex cursor-pointer items-center gap-2 text-sm text-muted-foreground transition-colors hover:text-foreground">
                    <input
                        type="checkbox"
                        name="tersedia"
                        value="1"
                        onchange="this.form.submit()"
                        @checked($onlyAvailable)
                        class="h-4 w-4 cursor-pointer rounded border-input"
                    >
                    Hanya yang tersedia
                </label>
            </div>
        </form>

        @if ($books->isEmpty())
            <div class="card p-12 text-center">
                <h3 class="text-lg font-semibold">Buku tidak ditemukan</h3>
                <p class="mt-1 text-sm text-muted-foreground">Coba gunakan kata kunci pencarian atau filter yang berbeda.</p>
                @if ($hasFilter)
                    <a href="{{ route('katalog') }}" class="btn-outline mt-4">Reset Filter</a>
                @endif
            </div>
        @else
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-semibold">Daftar Buku</h2>
                <span class="text-sm text-muted-foreground">
                    Menampilkan {{ $books->firstItem() }}–{{ $books->lastItem() }} dari {{ $books->total() }} buku
                </span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($books as $book)
                    <x-user.book-card :book="$book" />
                @endforeach
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>
        @endif
    </main>
</div>
@endsection
