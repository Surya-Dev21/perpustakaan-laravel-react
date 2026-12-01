<?php

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Form Buku - Perpustakaan')] class extends Component
{
    public ?Buku $buku = null;

    public string $isbn = '';
    public string $judul = '';
    public string $penulis = '';
    public string $penerbit = '';
    public $tahun_terbit = '';
    public string $deskripsi = '';
    public $kategori_id = '';
    public $stok = '1';
    public $cover_id = '';

    public function mount()
    {
        if (! $this->buku && request()->route('buku')) {
            $this->buku = Buku::find(request()->route('buku'));
        }

        if ($this->buku) {
            $this->isbn = $this->buku->isbn ?? '';
            $this->judul = $this->buku->judul ?? '';
            $this->penulis = $this->buku->penulis ?? '';
            $this->penerbit = $this->buku->penerbit ?? '';
            $this->tahun_terbit = $this->buku->tahun_terbit ?? '';
            $this->deskripsi = $this->buku->deskripsi ?? '';
            $this->kategori_id = (string) ($this->buku->kategori_id ?? '');
            $this->stok = (string) ($this->buku->stok ?? 0);
            $this->cover_id = $this->buku->cover_id !== null ? (string) $this->buku->cover_id : '';
        } else {
            $this->tahun_terbit = now()->year;
            $this->kategori_id = (string) (Kategori::orderBy('nama_kategori')->value('id') ?? '');
        }
    }

    protected function rules(): array
    {
        return [
            'isbn' => ['required', 'string', 'max:25', Rule::unique('buku', 'isbn')->ignore($this->buku?->id)],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:150'],
            'penerbit' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'cover_id' => ['nullable', 'integer', 'min:1'],
        ];
    }

    protected function messages(): array
    {
        return [
            'isbn.required' => 'Nomor ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah terdaftar pada buku lain.',
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min' => 'Tahun terbit minimal 1900.',
            'tahun_terbit.max' => 'Tahun terbit tidak boleh melebihi tahun depan.',
            'kategori_id.required' => 'Kategori buku wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer' => 'Jumlah stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
            'cover_id.integer' => 'Cover ID harus berupa angka.',
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        $validated['tahun_terbit'] = (int) $validated['tahun_terbit'];
        $validated['kategori_id'] = (int) $validated['kategori_id'];
        $validated['stok'] = (int) $validated['stok'];
        $validated['cover_id'] = filled($validated['cover_id'] ?? null) ? (int) $validated['cover_id'] : null;
        $validated['isbn'] = trim($validated['isbn']);
        $validated['judul'] = trim($validated['judul']);
        $validated['penulis'] = trim($validated['penulis']);
        $validated['penerbit'] = trim($validated['penerbit']);

        if ($this->buku) {
            $this->buku->update($validated);
            session()->flash('success', 'Data buku berhasil diperbarui.');
        } else {
            Buku::create($validated);
            session()->flash('success', 'Buku berhasil ditambahkan.');
        }

        return redirect()->route('admin.books');
    }
}; ?>

@php
    $isEdit = (bool) $buku;
    $kategoris = \App\Models\Kategori::orderBy('nama_kategori')->get();
@endphp

<div class="min-h-screen bg-background">
    @include('partials.admin-navbar')

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">{{ $isEdit ? 'Ubah Informasi Buku' : 'Tambah Buku Baru' }}</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ $isEdit ? 'Perbarui metadata buku, kuantitas stok, dan kategori.' : 'Lengkapi informasi metadata buku ke dalam katalog perpustakaan.' }}
                </p>
            </div>
            <a href="{{ route('admin.books') }}" class="btn-outline">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7" /><path d="M19 12H5" /></svg>
                Kembali
            </a>
        </header>

        <form wire:submit="save" class="space-y-4">
            <div class="card">
                <div class="border-b p-5">
                    <h2 class="text-base font-semibold">Metadata Buku</h2>
                    <p class="text-sm text-muted-foreground">Informasi identitas publikasi buku perpustakaan.</p>
                </div>
                <div class="grid gap-4 p-5 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="isbn" class="label">Nomor ISBN *</label>
                        <input id="isbn" type="text" wire:model="isbn" placeholder="Contoh: 978-602-03-8591-4" class="input">
                        @error('isbn') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="judul" class="label">Judul Buku *</label>
                        <input id="judul" type="text" wire:model="judul" placeholder="Masukkan judul buku lengkap" class="input">
                        @error('judul') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="penulis" class="label">Nama Penulis *</label>
                        <input id="penulis" type="text" wire:model="penulis" placeholder="Contoh: Andrea Hirata" class="input">
                        @error('penulis') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="penerbit" class="label">Penerbit *</label>
                        <input id="penerbit" type="text" wire:model="penerbit" placeholder="Contoh: Gramedia Pustaka Utama" class="input">
                        @error('penerbit') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="tahun_terbit" class="label">Tahun Terbit *</label>
                        <input id="tahun_terbit" type="number" min="1900" max="{{ now()->year + 1 }}" wire:model="tahun_terbit" placeholder="Contoh: 2024" class="input">
                        @error('tahun_terbit') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="kategori_id" class="label">Kategori Buku *</label>
                        <select id="kategori_id" wire:model="kategori_id" class="input">
                            <option value="">Pilih kategori buku</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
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
                        <label for="stok" class="label">Jumlah Stok Fisik *</label>
                        <input id="stok" type="number" min="0" wire:model="stok" placeholder="Jumlah stok eksemplar" class="input">
                        @error('stok') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_id" class="label">Cover ID (Opsional)</label>
                        <input id="cover_id" type="number" wire:model="cover_id" placeholder="ID Cover gambar (opsional)" class="input">
                        @error('cover_id') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label for="deskripsi" class="label">Sinopsis / Ringkasan Buku</label>
                        <textarea id="deskripsi" rows="4" wire:model="deskripsi" placeholder="Tuliskan sinopsis buku secara singkat..." class="input min-h-[110px]"></textarea>
                        @error('deskripsi') <p class="text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t pt-4">
                <a href="{{ route('admin.books') }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-primary" wire:loading.attr="disabled" wire:target="save">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" /><path d="M17 21v-8H7v8" /><path d="M7 3v5h8" /></svg>
                    <span wire:loading.remove wire:target="save">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Buku' }}</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
            </div>
        </form>
    </main>
</div>
