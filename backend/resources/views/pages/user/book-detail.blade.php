@extends('layouts.user')

@section('title', 'Detail Buku')

@section('content')
<div class="mx-auto max-w-4xl">
        <div class="mb-4">
            <a href="{{ route('katalog') }}" class="btn-outline btn-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7" /><path d="M19 12H5" /></svg>
                Kembali ke Katalog
            </a>
        </div>

        <article class="card overflow-hidden">
            <div class="border-b bg-muted/30 p-6">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-start">
                    @php($coverSrc = $buku->coverUrl('L'))
                    <div class="relative mx-auto h-56 w-40 shrink-0 overflow-hidden rounded-xl border bg-muted sm:mx-0">
                        <span class="flex h-full w-full items-center justify-center p-3 text-center text-xs text-muted-foreground">
                            Tidak ada sampul
                        </span>
                        @if ($coverSrc)
                            <img src="{{ $coverSrc }}"
                                 alt="Sampul {{ $buku->judul }}"
                                 loading="lazy"
                                 onerror="this.remove()"
                                 class="absolute inset-0 h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <span class="badge-secondary">{{ $buku->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
                        <h1 class="mt-2 text-2xl font-bold sm:text-3xl">{{ $buku->judul }}</h1>
                        <p class="mt-1 text-sm text-muted-foreground">Oleh <span class="font-semibold text-foreground">{{ $buku->penulis ?: 'Penulis tidak diketahui' }}</span></p>

                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <span class="badge {{ $buku->status_ketersediaan === 'Tersedia' ? 'badge-success' : 'badge-destructive' }}">
                                {{ $buku->status_ketersediaan }}
                            </span>
                            <span class="text-sm text-muted-foreground">Stok tersedia: {{ $buku->stok_tersedia }} dari {{ $buku->stok }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h2 class="mb-3 text-lg font-semibold">Informasi Buku</h2>
                <div class="overflow-hidden rounded-lg border">
                    <table class="w-full text-sm">
                        <tbody>
                            <tr class="border-b"><th class="w-1/3 bg-muted/40 px-4 py-2 text-left font-medium">Penulis</th><td class="px-4 py-2">{{ $buku->penulis ?: '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">Penerbit</th><td class="px-4 py-2">{{ $buku->penerbit ?: '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">Tahun Terbit</th><td class="px-4 py-2">{{ $buku->tahun_terbit ?: '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">Kategori</th><td class="px-4 py-2">{{ $buku->kategori?->nama_kategori ?? '-' }}</td></tr>
                            <tr class="border-b"><th class="bg-muted/40 px-4 py-2 text-left font-medium">ISBN</th><td class="px-4 py-2">{{ $buku->isbn ?: '-' }}</td></tr>
                            <tr><th class="bg-muted/40 px-4 py-2 text-left font-medium">Stok Buku</th><td class="px-4 py-2">{{ $buku->stok }} buku</td></tr>
                        </tbody>
                    </table>
                </div>

                <h2 class="mb-3 mt-6 text-lg font-semibold">Deskripsi Buku</h2>
                <p class="rounded-lg border bg-muted/40 p-4 text-sm leading-relaxed text-muted-foreground">
                    {{ $buku->deskripsi ?: 'Belum ada deskripsi untuk buku ini.' }}
                </p>

                @if ($sudahDipinjam)
                    <div class="mt-6 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950/40">
                        <strong class="flex items-center gap-2 text-sm text-blue-700 dark:text-blue-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 8h.01" /><path d="M11 12h1v4h1" /></svg>
                            Anda sedang meminjam buku ini
                        </strong>
                        <p class="mt-1 text-sm text-blue-700/80 dark:text-blue-200/80">
                            Buku ini tercatat aktif di peminjaman Anda. Lihat detail dan batas pengembaliannya di halaman Buku Dipinjam.
                        </p>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <a href="{{ route('dipinjam') }}" class="btn-outline">Lihat di Buku Dipinjam</a>
                    </div>
                @else
                    <div class="mt-6 rounded-lg border p-4 {{ $buku->stok_tersedia > 0 ? 'border-emerald-200 bg-emerald-50 dark:border-emerald-800 dark:bg-emerald-950/40' : 'border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-950/40' }}">
                        <strong class="text-sm {{ $buku->stok_tersedia > 0 ? 'text-emerald-700 dark:text-emerald-300' : 'text-red-700 dark:text-red-300' }}">
                            {{ $buku->stok_tersedia > 0 ? 'Buku tersedia' : 'Buku sedang tidak tersedia' }}
                        </strong>
                        <p class="mt-1 text-sm {{ $buku->stok_tersedia > 0 ? 'text-emerald-700/80 dark:text-emerald-200/80' : 'text-red-700/80 dark:text-red-200/80' }}">
                            @if ($buku->stok_tersedia > 0)
                                Buku ini tersedia untuk dipinjam. Jika dipinjam hari ini, batas pengembalian:
                                <strong class="text-emerald-700 dark:text-emerald-300">{{ $estimasiKembali }}</strong> (7 hari).
                            @else
                                Saat ini tidak ada stok buku yang tersedia untuk dipinjam.
                            @endif
                        </p>
                    </div>

                    <form id="pinjam-form" method="POST" action="{{ route('buku.borrow', $buku) }}" class="mt-5 flex justify-end">
                        @csrf
                        <button type="submit" class="btn-primary" @disabled($buku->stok_tersedia <= 0)>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" /><path d="M6 6h10" /></svg>
                            Pinjam Buku
                        </button>
                    </form>

                    @if ($buku->stok_tersedia > 0)
                        <script>
                            document.addEventListener('DOMContentLoaded', () => {
                                const form = document.getElementById('pinjam-form');
                                if (!form) return;

                                form.addEventListener('submit', (event) => {
                                    if (!window.Swal) return;

                                    event.preventDefault();
                                    window.Swal.fire({
                                        title: 'Pinjam buku ini?',
                                        text: 'Batas pengembalian 7 hari ({{ $estimasiKembali }}).',
                                        icon: 'question',
                                        showCancelButton: true,
                                        confirmButtonText: 'Ya, Pinjam',
                                        cancelButtonText: 'Batal',
                                    }).then((result) => {
                                        if (result.isConfirmed) form.submit();
                                    });
                                });
                            });
                        </script>
                    @endif
                @endif
            </div>
        </article>

        @if ($relatedBooks->isNotEmpty())
            <section class="mt-8">
                <h2 class="text-lg font-semibold">Buku Serupa</h2>
                <p class="mt-1 text-sm text-muted-foreground">Buku lain di kategori {{ $buku->kategori?->nama_kategori ?? 'yang sama' }}.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedBooks as $item)
                        <x-user.book-card :book="$item" />
                    @endforeach
                </div>
            </section>
        @endif
</div>
@endsection
