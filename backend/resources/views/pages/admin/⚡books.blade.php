<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::app')] #[Title('Kelola Buku - Perpustakaan')] class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $kategoriFilter = 'all';
    public string $statusFilter = 'all';
    public string $sortBy = 'id';
    public string $order = 'desc';
    public int $perPage = 10;

    public ?int $editingStockId = null;
    public string $quickStockVal = '';

    public ?array $detail = null;
    public ?int $deletingId = null;

    public string $success = '';
    public string $error = '';

    public function mount()
    {
        $status = request('status', 'all');
        $this->statusFilter = in_array($status, ['tersedia', 'habis'], true) ? $status : 'all';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedKategoriFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSortBy(): void
    {
        $this->resetPage();
    }

    public function updatedOrder(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function categories()
    {
        return Kategori::orderBy('nama_kategori')->get();
    }

    #[Computed]
    public function books()
    {
        $query = Buku::with('kategori')->withCount(['peminjaman as dipinjam_count' => function ($q) {
            $q->whereNull('tgl_pengembalian');
        }]);

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('judul', 'like', $term)
                    ->orWhere('penulis', 'like', $term)
                    ->orWhere('isbn', 'like', $term)
                    ->orWhere('penerbit', 'like', $term);
            });
        }

        if ($this->kategoriFilter !== 'all') {
            $query->where('kategori_id', $this->kategoriFilter);
        }

        $sortBy = in_array($this->sortBy, ['judul', 'tahun_terbit', 'stok', 'id'], true) ? $this->sortBy : 'id';
        $order = $this->order === 'asc' ? 'asc' : 'desc';

        $books = $query->orderBy($sortBy, $order)->get()->map(function (Buku $b) {
            $tersedia = max(0, (int) $b->stok - (int) $b->dipinjam_count);

            return [
                'id' => $b->id,
                'isbn' => $b->isbn,
                'judul' => $b->judul,
                'penulis' => $b->penulis,
                'penerbit' => $b->penerbit,
                'tahun_terbit' => $b->tahun_terbit,
                'kategori' => $b->kategori?->nama_kategori ?? '-',
                'stok' => (int) $b->stok,
                'stok_tersedia' => $tersedia,
                'status_ketersediaan' => $tersedia > 0 ? 'Tersedia' : 'Habis',
            ];
        });

        if (in_array($this->statusFilter, ['tersedia', 'habis'], true)) {
            $target = $this->statusFilter;
            $books = $books->filter(fn ($b) => strtolower($b['status_ketersediaan']) === $target)->values();
        }

        $page = $this->getPage();

        return new LengthAwarePaginator(
            $books->forPage($page, $this->perPage)->values(),
            $books->count(),
            $this->perPage,
            $page,
            ['path' => request()->url()]
        );
    }

    public function startStock(int $id, int $stok): void
    {
        $this->editingStockId = $id;
        $this->quickStockVal = (string) $stok;
        $this->success = '';
        $this->error = '';
    }

    public function cancelStock(): void
    {
        $this->editingStockId = null;
        $this->quickStockVal = '';
    }

    public function saveStock(): void
    {
        $this->validate([
            'quickStockVal' => 'required|numeric|min:0',
        ], [
            'quickStockVal.required' => 'Jumlah stok wajib diisi.',
            'quickStockVal.numeric' => 'Jumlah stok harus berupa angka.',
            'quickStockVal.min' => 'Jumlah stok tidak boleh negatif.',
        ]);

        $buku = Buku::find($this->editingStockId);

        if (! $buku) {
            $this->error = 'Buku tidak ditemukan.';

            return;
        }

        $buku->update(['stok' => (int) $this->quickStockVal]);

        $this->editingStockId = null;
        $this->quickStockVal = '';
        $this->success = 'Stok berhasil diperbarui.';
        $this->error = '';
    }

    public function openDetail(int $id): void
    {
        $buku = Buku::with(['kategori', 'peminjaman.user'])->find($id);

        if (! $buku) {
            $this->error = 'Buku tidak ditemukan.';

            return;
        }

        $this->detail = [
            'judul' => $buku->judul,
            'penulis' => $buku->penulis,
            'isbn' => $buku->isbn,
            'penerbit' => $buku->penerbit,
            'tahun_terbit' => $buku->tahun_terbit,
            'deskripsi' => $buku->deskripsi,
            'kategori' => $buku->kategori?->nama_kategori ?? 'Umum',
            'stok' => (int) $buku->stok,
            'stok_tersedia' => $buku->stok_tersedia,
            'status_ketersediaan' => $buku->status_ketersediaan,
            'peminjaman_aktif' => $buku->peminjaman
                ->whereNull('tgl_pengembalian')
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'user_nama' => $p->user?->username ?? 'User',
                    'tgl_peminjaman' => $p->tgl_peminjaman,
                    'batas_peminjaman' => $p->batas_peminjaman,
                ])
                ->values()
                ->all(),
        ];
    }

    public function closeDetail(): void
    {
        $this->detail = null;
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->success = '';
        $this->error = '';
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function deleteBook(): void
    {
        $buku = Buku::find($this->deletingId);

        if (! $buku) {
            $this->error = 'Buku tidak ditemukan.';
            $this->deletingId = null;

            return;
        }

        if (Peminjaman::where('buku_id', $buku->id)->whereNull('tgl_pengembalian')->exists()) {
            $this->error = 'Buku sedang dipinjam dan tidak dapat dihapus.';
            $this->deletingId = null;

            return;
        }

        if (Peminjaman::where('buku_id', $buku->id)->exists()) {
            $this->error = 'Buku memiliki riwayat peminjaman dan tidak dapat dihapus.';
            $this->deletingId = null;

            return;
        }

        $judul = $buku->judul;
        $buku->delete();

        $this->deletingId = null;
        $this->success = "Buku \"{$judul}\" berhasil dihapus.";
        $this->error = '';
    }
}; ?>

<div class="min-h-screen bg-background">
    @include('partials.admin-navbar')

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold sm:text-3xl">Kelola Buku Perpustakaan</h1>
                <p class="mt-1 text-sm text-muted-foreground">Kelola katalog buku, stok eksemplar, dan pantau status ketersediaan buku secara langsung.</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.categories') }}" class="btn-outline">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29a1 1 0 0 0 1.42 0l8.58-8.58a1 1 0 0 0 0-1.42Z" /><path d="M7 7h.01" /></svg>
                    Kelola Kategori
                </a>
                <a href="{{ route('admin.books.create') }}" class="btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14" /><path d="M12 5v14" /></svg>
                    Tambah Buku
                </a>
            </div>
        </header>

        @if ($error)
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $error }}</div>
        @endif
        @if ($success)
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $success }}</div>
        @endif

        <div class="card mb-4 p-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[240px] flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari judul, penulis, penerbit, atau ISBN..." class="input pl-9">
                </div>

                <select wire:model.live="kategoriFilter" class="input w-[180px]">
                    <option value="all">Semua Kategori</option>
                    @foreach ($this->categories as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>

                <select wire:model.live="statusFilter" class="input w-[150px]">
                    <option value="all">Semua Status</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="habis">Habis</option>
                </select>

                <select wire:model.live="sortBy" class="input w-[170px]">
                    <option value="id">Urutkan: Terbaru</option>
                    <option value="judul">Judul</option>
                    <option value="tahun_terbit">Tahun Terbit</option>
                    <option value="stok">Stok</option>
                </select>

                <select wire:model.live="order" class="input w-[120px]">
                    <option value="desc">Menurun</option>
                    <option value="asc">Menaik</option>
                </select>
            </div>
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
                        @forelse ($this->books as $book)
                            <tr wire:key="book-{{ $book['id'] }}" class="border-t">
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
                                    @if ($editingStockId === $book['id'])
                                        <div class="flex items-center gap-1">
                                            <input type="number" min="0" wire:model="quickStockVal" class="input h-8 w-16 px-2 py-1">
                                            <button type="button" wire:click="saveStock" class="btn h-7 w-7 bg-emerald-600 p-0 text-white hover:bg-emerald-700" title="Simpan stok">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                                            </button>
                                            <button type="button" wire:click="cancelStock" class="btn-outline h-7 w-7 p-0" title="Batal">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
                                            </button>
                                        </div>
                                        @error('quickStockVal')
                                            <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
                                        @enderror
                                    @else
                                        <button type="button" wire:click="startStock({{ $book['id'] }}, {{ $book['stok'] }})" class="group flex items-center gap-2 rounded-md px-2 py-1 text-left transition hover:bg-muted" title="Klik untuk ubah stok cepat">
                                            <span class="badge {{ $book['stok_tersedia'] > 0 ? 'badge-success' : 'badge-destructive' }}">
                                                {{ $book['stok_tersedia'] > 0 ? 'Tersedia' : 'Habis' }}
                                            </span>
                                            <span class="text-xs text-muted-foreground">{{ $book['stok_tersedia'] }}/{{ $book['stok'] }}</span>
                                            <svg class="h-3 w-3 text-muted-foreground opacity-0 transition group-hover:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" /></svg>
                                        </button>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-1">
                                        <button type="button" wire:click="openDetail({{ $book['id'] }})" class="btn-ghost btn-sm text-blue-600 hover:text-blue-700">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                                            Detail
                                        </button>
                                        <a href="{{ route('admin.books.edit', $book['id']) }}" class="btn-outline btn-sm">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" /></svg>
                                            Edit
                                        </a>
                                        <button type="button" wire:click="confirmDelete({{ $book['id'] }})" class="btn-ghost btn-sm text-destructive hover:text-destructive">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" /><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /></svg>
                                            Hapus
                                        </button>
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
                <span>Menampilkan {{ $this->books->firstItem() ?? 0 }}–{{ $this->books->lastItem() ?? 0 }} dari {{ $this->books->total() }} buku</span>
                <div>{{ $this->books->links() }}</div>
            </div>
        </div>
    </main>

    @if ($detail)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" wire:click="closeDetail">
            <div class="card max-h-[90vh] w-full max-w-2xl overflow-y-auto p-6" wire:click.stop>
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <span class="badge-secondary uppercase">{{ $detail['kategori'] }}</span>
                        <h2 class="mt-2 text-xl font-bold">{{ $detail['judul'] }}</h2>
                        <p class="text-sm text-muted-foreground">Oleh <span class="font-semibold text-foreground">{{ $detail['penulis'] }}</span></p>
                    </div>
                    <button type="button" wire:click="closeDetail" class="rounded p-1 text-muted-foreground hover:bg-muted">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">ISBN</p><p class="text-sm font-medium">{{ $detail['isbn'] }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">Penerbit</p><p class="text-sm font-medium">{{ $detail['penerbit'] }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">Tahun Terbit</p><p class="text-sm font-medium">{{ $detail['tahun_terbit'] }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">Stok Fisik Total</p><p class="text-sm font-medium">{{ $detail['stok'] }} eksemplar</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">Stok Tersedia</p><p class="text-sm font-medium text-emerald-600">{{ $detail['stok_tersedia'] }} eksemplar</p></div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">Status Ketersediaan</p>
                        <span class="badge {{ $detail['status_ketersediaan'] === 'Tersedia' ? 'badge-success' : 'badge-destructive' }}">{{ $detail['status_ketersediaan'] }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">Sinopsis / Deskripsi</p>
                        <p class="mt-1 rounded-lg border bg-muted/40 p-3 text-sm leading-relaxed text-muted-foreground">{{ $detail['deskripsi'] ?: 'Tidak ada sinopsis atau deskripsi untuk buku ini.' }}</p>
                    </div>
                </div>

                <div class="mt-5">
                    <h3 class="mb-2 text-sm font-semibold">Status Peminjaman ({{ count($detail['peminjaman_aktif']) }})</h3>
                    <div class="overflow-hidden rounded-lg border">
                        @if (count($detail['peminjaman_aktif']) > 0)
                            <table class="w-full text-sm">
                                <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                                    <tr>
                                        <th class="px-4 py-2">Peminjam</th>
                                        <th class="px-4 py-2">Tanggal Pinjam</th>
                                        <th class="px-4 py-2">Batas Kembali</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detail['peminjaman_aktif'] as $pinjam)
                                        <tr class="border-t">
                                            <td class="px-4 py-2">{{ $pinjam['user_nama'] }}</td>
                                            <td class="px-4 py-2">{{ $pinjam['tgl_peminjaman'] }}</td>
                                            <td class="px-4 py-2">{{ $pinjam['batas_peminjaman'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="p-8 text-center text-sm text-muted-foreground">Tidak ada peminjaman aktif saat ini. Seluruh stok fisik tersedia di rak perpustakaan.</p>
                        @endif
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="button" wire:click="closeDetail" class="btn-primary">Tutup</button>
                </div>
            </div>
        </div>
    @endif

    @if ($deletingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="card w-full max-w-md p-6">
                <div class="mb-2 flex items-center gap-2 text-destructive">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" /><path d="M12 9v4" /><path d="M12 17h.01" /></svg>
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus Buku</h2>
                </div>
                <p class="text-sm text-muted-foreground">Apakah Anda yakin ingin menghapus buku ini? Buku yang sedang memiliki peminjaman aktif atau riwayat peminjaman tidak dapat dihapus.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="cancelDelete" class="btn-outline">Batal</button>
                    <button type="button" wire:click="deleteBook" class="btn-destructive">Hapus Sekarang</button>
                </div>
            </div>
        </div>
    @endif
</div>
