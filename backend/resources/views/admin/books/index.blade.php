@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')
@php
    $coverColors = [
        'bg-blue-600', 'bg-amber-700', 'bg-emerald-700', 'bg-violet-700', 'bg-teal-700', 'bg-indigo-600',
    ];

    $field = 'rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none';
    $focus = 'transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40';

    $hasActiveFilter = !empty($search)
        || $kategoriFilter !== 'all'
        || $statusFilter !== 'all'
        || $sortBy !== 'id'
        || $order !== 'desc';
@endphp

<div class="mx-auto max-w-7xl" x-data="bookManager()" @keydown.window="handleShortcut($event)">
    <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Kelola Buku Perpustakaan</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola katalog buku, stok eksemplar, dan pantau ketersediaan secara langsung.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.categories') }}" class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium px-4 py-2 inline-flex items-center gap-2 {{ $focus }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z" /><circle cx="7" cy="7" r="1" /></svg>
                Kelola Kategori
            </a>
            <a href="{{ route('admin.books.create') }}" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 inline-flex items-center gap-2 {{ $focus }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                Tambah Buku
            </a>
        </div>
    </header>

    @include('partials.flash')

    <div class="mb-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4">
        <form x-ref="filterForm" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="hidden" name="per_page" value="{{ $perPage }}">

            <div class="relative min-w-[240px] flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                <input x-ref="searchInput"
                       type="text"
                       name="search"
                       value="{{ $search }}"
                       @input.debounce.450ms="$refs.filterForm.submit()"
                       aria-label="Cari buku"
                       placeholder="Cari judul, penulis, penerbit, atau ISBN... (tekan /)"
                       style="padding-right: 2.25rem;"
                       class="{{ $field }} w-full pl-9">
                @if (!empty($search))
                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}"
                       title="Hapus kata kunci pencarian"
                       aria-label="Hapus pencarian"
                       style="right: 0.75rem;"
                       class="absolute top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" /></svg>
                    </a>
                @endif
            </div>

            <select name="kategori" onchange="this.form.submit()" aria-label="Filter kategori" class="{{ $field }} w-full sm:w-[180px]">
                <option value="all" {{ $kategoriFilter === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                @foreach ($categories as $kategori)
                    <option value="{{ $kategori->id }}" {{ $kategoriFilter == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" aria-label="Filter status" class="{{ $field }} w-full sm:w-[150px]">
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="tersedia" {{ $statusFilter === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ $statusFilter === 'habis' ? 'selected' : '' }}>Habis</option>
            </select>

            <select name="sort" onchange="this.form.submit()" aria-label="Urutkan berdasarkan" class="{{ $field }} w-full sm:w-[170px]">
                <option value="id" {{ $sortBy === 'id' ? 'selected' : '' }}>Urut: Terbaru</option>
                <option value="judul" {{ $sortBy === 'judul' ? 'selected' : '' }}>Urut: Judul</option>
                <option value="tahun_terbit" {{ $sortBy === 'tahun_terbit' ? 'selected' : '' }}>Urut: Tahun Terbit</option>
                <option value="stok" {{ $sortBy === 'stok' ? 'selected' : '' }}>Urut: Stok</option>
            </select>

            <select name="order" onchange="this.form.submit()" aria-label="Arah urutan" class="{{ $field }} w-full sm:w-[120px]">
                <option value="desc" {{ $order === 'desc' ? 'selected' : '' }}>Menurun</option>
                <option value="asc" {{ $order === 'asc' ? 'selected' : '' }}>Menaik</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 {{ $focus }}">
                    Cari
                </button>

                @if ($hasActiveFilter)
                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'kategori' => null, 'status' => null, 'sort' => null, 'order' => null, 'page' => null]) }}"
                       class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium px-3.5 py-2 {{ $focus }}">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3">Informasi Buku</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">ISBN</th>
                        <th class="px-4 py-3">Tahun</th>
                        <th class="px-4 py-3">Stok &amp; Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse ($paginator as $book)
                        @php
                            $stokTotal = (int) $book['stok'];
                            $stokTersedia = (int) $book['stok_tersedia'];
                            $dipinjam = max(0, $stokTotal - $stokTersedia);
                        @endphp
                        <tr x-show="!removedIds.includes({{ $book['id'] }})"
                            x-transition.opacity.duration.200ms
                            class="hover:bg-slate-50/70 dark:hover:bg-slate-700/40 transition-colors">
                            <td class="min-w-[240px] max-w-[320px] px-4 py-3">
                                <div class="flex items-center gap-3.5">
                                    @php
                                        $coverSrc = $book['cover_url'] ?? null;
                                    @endphp
                                    <div class="relative h-14 w-10 shrink-0 overflow-hidden rounded-lg {{ $coverColors[$book['id'] % count($coverColors)] }}">
                                        <span class="flex h-full w-full items-center justify-center p-1 text-center text-[9px] font-bold uppercase leading-tight text-white select-none" aria-hidden="true">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit(\Illuminate\Support\Str::before(trim($book['judul']), ' '), 7, '')) }}
                                        </span>
                                        @if ($coverSrc)
                                            <img src="{{ $coverSrc }}"
                                                 alt="Sampul {{ $book['judul'] }}"
                                                 loading="lazy"
                                                 onerror="this.remove()"
                                                 class="absolute inset-0 h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex min-w-0 flex-col gap-0.5">
                                        <span class="font-semibold text-slate-900 dark:text-slate-50">{{ $book['judul'] }}</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">oleh {{ $book['penulis'] }}</span>
                                        <span class="text-xs text-slate-400 dark:text-slate-500">{{ $book['penerbit'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-300">{{ $book['kategori'] }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <button type="button"
                                        @click="copyIsbn('{{ e($book['isbn']) }}')"
                                        title="Klik untuk menyalin ISBN"
                                        class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-700 px-2 py-1 font-mono text-xs text-slate-600 dark:text-slate-300 transition-colors {{ $focus }}">
                                    <span>{{ $book['isbn'] }}</span>
                                    <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2" /><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" /></svg>
                                </button>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700 dark:text-slate-300">{{ $book['tahun_terbit'] }}</td>
                            <td class="px-4 py-3" x-data="stockEditor({{ $book['id'] }}, {{ $stokTotal }}, {{ $stokTersedia }}, '{{ route('admin.books.update-stock', $book['id']) }}')">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                          :class="tersedia > 0 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300'"
                                          x-text="tersedia > 0 ? 'Tersedia' : 'Habis'"></span>
                                    <button type="button"
                                            @click="editing = !editing"
                                            title="Klik untuk ubah stok cepat"
                                            class="inline-flex items-center gap-1 rounded-md px-1.5 py-0.5 text-xs text-slate-500 hover:bg-slate-100 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-slate-200 transition-colors">
                                        <span x-text="`${tersedia}/${stok}`"></span>
                                        <svg class="h-3 w-3 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" /></svg>
                                    </button>
                                </div>
                                <form x-show="editing" x-cloak @submit.prevent="save($dispatch)" class="mt-2 flex items-center gap-1.5">
                                    <input type="number"
                                           x-model.number="draft"
                                           min="0"
                                           aria-label="Stok {{ $book['judul'] }}"
                                           class="h-7 w-16 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-2 text-center text-xs text-slate-900 dark:text-slate-100 focus:border-blue-500 outline-none">
                                    <button type="submit"
                                            :disabled="saving"
                                            title="Simpan stok"
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 transition-colors">
                                        <svg x-show="!saving" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                                        <svg x-show="saving" x-cloak class="h-3.5 w-3.5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56" /></svg>
                                    </button>
                                    <button type="button"
                                            @click="editing = false; draft = stok"
                                            title="Batal"
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-slate-200 dark:border-slate-700 text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-700">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" /></svg>
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.books.edit', $book['id']) }}" aria-label="Edit {{ $book['judul'] }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 {{ $focus }}">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" /></svg>
                                        Edit
                                    </a>
                                    @if ($dipinjam > 0)
                                        <button type="button"
                                                disabled
                                                style="opacity: 0.45; cursor: not-allowed;"
                                                title="Tidak dapat dihapus karena {{ $dipinjam }} eksemplar sedang dipinjam"
                                                aria-label="Hapus {{ $book['judul'] }} (nonaktif)"
                                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-400 dark:text-slate-500">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /></svg>
                                            Hapus
                                        </button>
                                    @else
                                        <button type="button"
                                                @click="openDeleteModal({{ $book['id'] }}, @js($book['judul']), '{{ route('admin.books.destroy', $book['id']) }}')"
                                                aria-label="Hapus {{ $book['judul'] }}"
                                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40 {{ $focus }}">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /></svg>
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                                <p class="font-medium text-slate-700 dark:text-slate-200">Tidak ada buku yang ditemukan</p>
                                <p class="mt-1 text-xs">
                                    {{ $hasActiveFilter ? 'Coba ubah kata kunci pencarian atau atur ulang filter yang sedang aktif.' : 'Mulai dengan menambahkan koleksi buku pertama Anda.' }}
                                </p>
                                @if ($hasActiveFilter)
                                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'kategori' => null, 'status' => null, 'sort' => null, 'order' => null, 'page' => null]) }}"
                                       class="mt-1.5 inline-flex items-center rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 {{ $focus }}">
                                        Reset Semua Filter
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 dark:border-slate-700 px-4 py-3 text-sm text-slate-500 dark:text-slate-400">
            <div class="flex flex-wrap items-center gap-3">
                <span>Menampilkan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} buku</span>
                <div class="flex items-center gap-1.5 text-xs">
                    <label for="per-page-select">Per halaman:</label>
                    <select id="per-page-select"
                            onchange="window.location.href = this.value"
                            class="rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-2 py-1 text-xs text-slate-700 dark:text-slate-200 focus:border-blue-500 outline-none">
                        @foreach ([10, 25, 50] as $size)
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => $size, 'page' => null]) }}" {{ (int) $perPage === $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>{{ $paginator->links() }}</div>
        </div>
    </div>
    <!-- Modal Konfirmasi Hapus -->
    <div x-show="deleteModal.open"
         x-cloak
         x-transition.opacity.duration.150ms
         @keydown.escape.window="closeDeleteModal()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="delete-modal-title">
        <div @click.outside="closeDeleteModal()"
             class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5">
            <h2 id="delete-modal-title" class="text-lg font-semibold text-slate-900 dark:text-slate-50">Hapus Buku?</h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                Apakah Anda yakin ingin menghapus <span class="font-semibold text-slate-900 dark:text-slate-100" x-text="deleteModal.title"></span>? Buku yang memiliki riwayat peminjaman tidak dapat dihapus.
            </p>
            <div class="mt-5 flex justify-end gap-2.5">
                <button type="button"
                        @click="closeDeleteModal()"
                        :disabled="deleteModal.loading"
                        class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium px-4 py-2">
                    Batal
                </button>
                <button type="button"
                        @click="confirmDelete()"
                        :disabled="deleteModal.loading"
                        class="inline-flex items-center gap-2 rounded-lg bg-red-600 hover:bg-red-700 disabled:opacity-60 text-white text-sm font-medium px-4 py-2">
                    <svg x-show="deleteModal.loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56" /></svg>
                    <span x-text="deleteModal.loading ? 'Menghapus...' : 'Ya, Hapus'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div x-show="toast.show"
         x-cloak
         x-transition
         @notify.window="showToast($event.detail.message, $event.detail.type)"
         class="fixed bottom-5 right-5 z-50 flex max-w-sm items-center gap-2.5 rounded-xl border px-4 py-3 text-sm font-medium"
         :class="toast.type === 'error'
            ? 'border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-950/90 dark:text-red-300'
            : 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/90 dark:text-emerald-300'"
         role="status"
         aria-live="polite">
        <span x-text="toast.message"></span>
    </div>
</div>

<script>
    function bookManager() {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

        return {
            removedIds: [],
            toast: { show: false, message: '', type: 'success', timer: null },
            deleteModal: { open: false, id: null, title: '', url: '', loading: false },

            handleShortcut(event) {
                if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
                    event.preventDefault();
                    this.$refs.searchInput?.focus();
                }
            },

            showToast(message, type = 'success') {
                clearTimeout(this.toast.timer);
                this.toast.message = message;
                this.toast.type = type;
                this.toast.show = true;
                this.toast.timer = setTimeout(() => { this.toast.show = false; }, 3200);
            },

            copyIsbn(isbn) {
                if (!navigator.clipboard) return;
                navigator.clipboard.writeText(isbn).then(() => {
                    this.showToast(`ISBN ${isbn} disalin ke clipboard.`);
                });
            },

            openDeleteModal(id, title, url) {
                this.deleteModal = { open: true, id, title, url, loading: false };
            },

            closeDeleteModal() {
                if (!this.deleteModal.loading) {
                    this.deleteModal.open = false;
                }
            },

            async confirmDelete() {
                this.deleteModal.loading = true;
                try {
                    const res = await fetch(this.deleteModal.url, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.showToast(data.message || 'Gagal menghapus buku.', 'error');
                    } else {
                        this.removedIds.push(this.deleteModal.id);
                        this.showToast(data.message || 'Buku berhasil dihapus.');
                    }
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menghapus.', 'error');
                } finally {
                    this.deleteModal.loading = false;
                    this.deleteModal.open = false;
                }
            },
        };
    }

    function stockEditor(id, initialStok, initialTersedia, url) {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

        return {
            stok: initialStok,
            tersedia: initialTersedia,
            draft: initialStok,
            editing: false,
            saving: false,

            async save($dispatch) {
                this.saving = true;
                try {
                    const res = await fetch(url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ stok: this.draft }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const msg = data.errors?.stok?.[0] || data.message || 'Gagal memperbarui stok.';
                        $dispatch('notify', { message: msg, type: 'error' });
                    } else {
                        this.stok = data.stok;
                        this.tersedia = data.stok_tersedia;
                        this.draft = data.stok;
                        this.editing = false;
                        $dispatch('notify', { message: data.message, type: 'success' });
                    }
                } catch (e) {
                    $dispatch('notify', { message: 'Gagal terhubung ke server.', type: 'error' });
                } finally {
                    this.saving = false;
                }
            },
        };
    }
</script>
@endsection