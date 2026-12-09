<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $fillable = [
        'isbn', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'deskripsi', 'cover_id', 'kategori_id', 'stok',
    ];

    protected $appends = ['stok_tersedia', 'status_ketersediaan'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    public function getStokTersediaAttribute(): int
    {
        $dipinjam = $this->peminjaman()
            ->whereNull('tgl_pengembalian')
            ->count();

        return max(0, (int) $this->stok - $dipinjam);
    }

    public function getStatusKetersediaanAttribute(): string
    {
        return $this->stok_tersedia > 0 ? 'Tersedia' : 'Habis';
    }

    /**
     * URL sampul buku dari Open Library.
     * Prioritas cover_id (paling akurat), lalu ISBN sebagai cadangan.
     */
    public function coverUrl(string $size = 'M'): ?string
    {
        if (filled($this->cover_id)) {
            return "https://covers.openlibrary.org/b/id/{$this->cover_id}-{$size}.jpg?default=false";
        }

        $isbn = preg_replace('/[^0-9X]/i', '', (string) $this->isbn);

        return $isbn !== ''
            ? "https://covers.openlibrary.org/b/isbn/{$isbn}-{$size}.jpg?default=false"
            : null;
    }
}
