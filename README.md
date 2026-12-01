# Perpustakaan — Laravel + Livewire

Aplikasi perpustakaan ini sekarang berjalan sebagai **satu aplikasi Laravel penuh** menggunakan **Livewire 4** (single-file components), Blade, dan Tailwind CSS. Tidak perlu lagi menjalankan server React terpisah.

## Struktur

```
backend/                         # Aplikasi Laravel + Livewire (utama)
├── app/
│   ├── Http/Middleware/AdminMIddleware.php
│   └── Models/                  # User, Buku, Kategori, Peminjaman
├── resources/
│   ├── css/app.css              # Tema Tailwind (selaras dengan UI React sebelumnya)
│   ├── js/app.js
│   └── views/
│       ├── layouts/app.blade.php
│       ├── partials/            # Navbar admin & pengguna
│       └── pages/               # Halaman Livewire (single-file component)
│           ├── auth/            # login, register
│           ├── admin/           # dashboard, buku, kategori, pengguna, dll.
│           └── user/            # katalog, detail buku, dipinjam, riwayat
└── routes/web.php               # Semua route halaman

frontend/                        # Proyek React lama (tidak dipakai lagi, disimpan sebagai referensi)
```

## Fitur

**Autentikasi (session Laravel)**
- Login, register, logout
- Role `admin` dan `pengguna`
- Middleware `admin` melindungi seluruh halaman `/admin/*`

**Admin**
- Dashboard statistik (judul, stok, dipinjam, kategori, stok kritis)
- CRUD buku + pencarian, filter kategori/status, sorting, pagination
- Edit stok cepat langsung dari tabel
- Modal detail buku + daftar peminjaman aktif
- CRUD kategori dengan proteksi kategori yang masih dipakai buku
- CRUD pengguna + pencarian, role, reset password
- Kelola peminjaman (perpanjang / kembalikan)
- Kelola pengembalian
- Riwayat transaksi dengan filter pencarian dan status

**Pengguna**
- Katalog buku dengan pencarian langsung (debounced)
- Detail buku
- Pinjam buku (batas 7 hari)
- Daftar buku yang sedang dipinjam + status jatuh tempo
- Riwayat peminjaman

## Menjalankan

```bash
cd backend

# dependency PHP (Livewire sudah terpasang)
composer install

# dependency frontend + build asset
npm install
npm run build     # atau: npm run dev selama development

# konfigurasi database ada di .env (default MySQL: perpustakaan)
php artisan migrate

# jalankan
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk development asset:

```bash
cd backend
npm run dev
```

## Route utama

| Route | Keterangan |
|---|---|
| `/login`, `/register` | Autentikasi |
| `/katalog`, `/buku/{id}` | Katalog & detail buku (pengguna) |
| `/dipinjam`, `/riwayat` | Peminjaman & riwayat pengguna |
| `/admin/dashboard` | Dashboard admin |
| `/admin/buku`, `/admin/buku/tambah`, `/admin/buku/{id}/edit` | Kelola buku |
| `/admin/kategori` | Kelola kategori |
| `/admin/pengguna` | Kelola pengguna |
| `/admin/peminjaman`, `/admin/pengembalian`, `/admin/riwayat` | Sirkulasi |

## Catatan

- API lama di `backend/routes/api.php` masih dipertahankan agar kompatibel, tetapi aplikasi web sekarang tidak bergantung padanya. Route API tersebut belum memakai autentikasi — jika tidak dipakai lagi, sebaiknya dihapus atau diproteksi sebelum deploy.
- Folder `frontend/` tidak lagi dijalankan. Jika sudah yakin tidak diperlukan, folder tersebut boleh dihapus.
- Data lama di database tetap kompatibel (tabel `users`, `kategori`, `buku`, `peminjaman`).
