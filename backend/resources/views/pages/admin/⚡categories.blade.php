<?php

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::app')] #[Title('Kelola Kategori - Perpustakaan')] class extends Component
{
    public string $nama = '';
    public ?int $editingId = null;
    public ?int $deletingId = null;

    public string $success = '';
    public string $error = '';

    #[Computed]
    public function categories()
    {
        return Kategori::withCount('buku')->orderBy('nama_kategori')->get();
    }

    protected function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')->ignore($this->editingId),
            ],
        ];
    }

    public function save()
    {
        $this->validate([
            'nama' => $this->rules()['nama'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
            'nama.unique' => 'Kategori dengan nama tersebut sudah ada.',
        ]);

        if ($this->editingId) {
            $kategori = Kategori::find($this->editingId);

            if (! $kategori) {
                $this->error = 'Kategori tidak ditemukan.';

                return;
            }

            $kategori->update(['nama_kategori' => trim($this->nama)]);
            $this->success = 'Kategori berhasil diperbarui.';
        } else {
            Kategori::create(['nama_kategori' => trim($this->nama)]);
            $this->success = 'Kategori baru berhasil ditambahkan.';
        }

        $this->nama = '';
        $this->editingId = null;
        $this->error = '';
    }

    public function edit(int $id): void
    {
        $kategori = Kategori::find($id);

        if (! $kategori) {
            $this->error = 'Kategori tidak ditemukan.';

            return;
        }

        $this->editingId = $kategori->id;
        $this->nama = $kategori->nama_kategori;
        $this->success = '';
        $this->error = '';
        $this->resetValidation();
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->nama = '';
        $this->resetValidation();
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

    public function delete(): void
    {
        $kategori = Kategori::find($this->deletingId);

        if (! $kategori) {
            $this->error = 'Kategori tidak ditemukan.';
            $this->deletingId = null;

            return;
        }

        if (Buku::where('kategori_id', $kategori->id)->exists()) {
            $this->error = "Kategori \"{$kategori->nama_kategori}\" masih digunakan oleh buku dan tidak dapat dihapus.";
            $this->deletingId = null;

            return;
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        $this->deletingId = null;
        $this->success = "Kategori \"{$nama}\" berhasil dihapus.";
        $this->error = '';

        if ($this->editingId === $kategori->id) {
            $this->cancelEdit();
        }
    }
}; ?>

<div class="min-h-screen bg-background">
    @include('partials.admin-navbar')

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold sm:text-3xl">Kelola Kategori Buku</h1>
                <p class="mt-1 text-sm text-muted-foreground">Tambah, ubah, atau hapus kategori. Kategori yang masih dipakai buku tidak dapat dihapus.</p>
            </div>
            <a href="{{ route('admin.books') }}" class="btn-outline">Kembali ke Buku</a>
        </header>

        @if ($error)
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $error }}</div>
        @endif
        @if ($success)
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $success }}</div>
        @endif

        <div class="card mb-4 p-4">
            <form wire:submit="save" class="flex flex-wrap items-start gap-2">
                <div class="min-w-[220px] flex-1">
                    <input type="text" wire:model="nama" placeholder="Nama kategori..." class="input">
                    @error('nama') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary shrink-0">
                    {{ $editingId ? 'Update' : 'Tambah' }}
                </button>
                @if ($editingId)
                    <button type="button" wire:click="cancelEdit" class="btn-outline shrink-0">Batal</button>
                @endif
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
                    @forelse ($this->categories as $kategori)
                        <tr wire:key="kategori-{{ $kategori->id }}" class="border-t">
                            <td class="px-4 py-3 font-medium">
                                @if ($editingId === $kategori->id)
                                    <input type="text" wire:model="nama" class="input h-8">
                                @else
                                    {{ $kategori->nama_kategori }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge-secondary">{{ $kategori->buku_count }} buku</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    @if ($editingId === $kategori->id)
                                        <button type="button" wire:click="save" class="btn-primary btn-sm">Simpan</button>
                                        <button type="button" wire:click="cancelEdit" class="btn-outline btn-sm">Batal</button>
                                    @else
                                        <button type="button" wire:click="edit({{ $kategori->id }})" class="btn-ghost btn-sm" title="Edit kategori">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" /></svg>
                                            Edit
                                        </button>
                                        <button type="button" wire:click="confirmDelete({{ $kategori->id }})" class="btn-ghost btn-sm text-destructive hover:text-destructive" title="Hapus kategori">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" /><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /></svg>
                                            Hapus
                                        </button>
                                    @endif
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
    </main>

    @if ($deletingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="card w-full max-w-md p-6">
                <h2 class="text-lg font-semibold text-destructive">Hapus Kategori</h2>
                <p class="mt-2 text-sm text-muted-foreground">Apakah Anda yakin ingin menghapus kategori ini? Kategori yang memiliki relasi buku tidak dapat dihapus.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="cancelDelete" class="btn-outline">Batal</button>
                    <button type="button" wire:click="delete" class="btn-destructive">Ya, Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
