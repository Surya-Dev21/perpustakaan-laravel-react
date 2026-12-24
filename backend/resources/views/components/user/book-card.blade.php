@props(['book'])

@php
    $detailUrl = route('buku.detail', $book['id']);
@endphp

<article class="card flex flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ $detailUrl }}"
       class="group relative block aspect-[3/4] w-full cursor-pointer overflow-hidden bg-muted/40"
       aria-label="Lihat detail {{ $book['judul'] }}">
        <span class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-3 text-center text-xs text-muted-foreground">
            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                <path d="M6 6h10" />
            </svg>
            Sampul tidak tersedia
        </span>

        @if ($book['cover_url'])
            <img src="{{ $book['cover_url'] }}"
                 alt="Sampul {{ $book['judul'] }}"
                 loading="lazy"
                 onerror="this.remove()"
                 class="absolute inset-0 h-full w-full object-contain p-3 transition duration-200 group-hover:scale-[1.02]">
        @endif

        @if ($book['sudah_dipinjam'])
            <span class="badge absolute left-2.5 top-2.5 border-transparent bg-blue-100 text-blue-700 shadow-sm dark:bg-blue-900/40 dark:text-blue-200">Sedang Dipinjam</span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-4">
        <span class="badge-secondary w-fit">{{ $book['kategori'] }}</span>

        <h3 class="mt-2 line-clamp-2 font-semibold">
            <a href="{{ $detailUrl }}" class="cursor-pointer transition-colors hover:text-primary">{{ $book['judul'] }}</a>
        </h3>

        <p class="mt-1 text-sm text-muted-foreground">{{ $book['penulis'] ?: 'Penulis tidak diketahui' }}</p>
        <p class="text-xs text-muted-foreground/70">{{ $book['penerbit'] ?: 'Penerbit tidak diketahui' }}</p>

        <div class="mt-3 flex items-center justify-between">
            <span class="badge {{ $book['stok_tersedia'] > 0 ? 'badge-success' : 'badge-destructive' }}">
                {{ $book['stok_tersedia'] > 0 ? 'Tersedia' : 'Tidak tersedia' }}
            </span>
            <span class="text-xs text-muted-foreground">Stok: {{ $book['stok_tersedia'] }}/{{ $book['stok'] }}</span>
        </div>

        <a href="{{ $detailUrl }}" class="btn-primary btn-sm mt-4 w-full">Lihat Detail</a>
    </div>
</article>
