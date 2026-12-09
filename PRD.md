# Product Requirements Document (PRD) — Sistem Informasi Perpustakaan

> **Catatan Implementasi:** Dokumen ini disusun agar pengembang pemula dapat membangun atau merapikan aplikasi secara utuh dalam **satu sesi bersama AI agent**, dengan arsitektur Laravel monolitik (Blade + Tailwind CSS) dan database MySQL.

---

## 1. Tujuan

Membangun aplikasi web **Sistem Informasi Perpustakaan** berbasis Laravel + Blade + Tailwind CSS untuk mengelola katalog buku, keanggotaan, serta transaksi peminjaman dan pengembalian buku secara terpusat, rapi, dan mudah digunakan.

Secara khusus, aplikasi ini bertujuan untuk:
- Memudahkan **Anggota/Peminjam** mencari buku, melihat ketersediaan stok, melakukan peminjaman, dan memantau riwayat serta tenggat pengembalian buku secara mandiri.
- Memudahkan **Admin/Pustakawan** mengelola data buku, kategori, pengguna, memantau peminjaman aktif, memproses pengembalian beserta perpanjangan, serta melihat ringkasan aktivitas perpustakaan melalui dashboard.
- Menyediakan struktur kode yang sederhana dan terstandar sehingga mudah dikerjakan dan diuji dalam satu sesi pengembangan bersama AI agent.

---

## 2. Pengguna

Aplikasi memiliki **2 peran pengguna** yang terautentikasi:

1. **Anggota / Peminjam (`user`)**
   - Dapat mendaftar secara mandiri melalui halaman registrasi (`/register`) dan masuk melalui halaman login (`/login`).
   - Dapat menjelajahi katalog buku, mencari/memfilter buku, melihat detail buku, meminjam buku yang stoknya tersedia, melihat daftar buku yang sedang dipinjam, dan melihat riwayat peminjaman.
2. **Admin / Pustakawan (`admin`)**
   - Masuk melalui halaman login (`/login`) dan diarahkan ke panel admin (`/admin/dashboard`).
   - Memiliki akses penuh untuk mengelola kategori, data buku & stok, data pengguna, transaksi peminjaman, proses pengembalian (termasuk perpanjangan), riwayat transaksi, notifikasi, dan pengaturan aplikasi.

---

## 3. Alur Pengguna

### A. Alur Autentikasi
1. Pengguna membuka `/` → jika belum login diarahkan ke `/login`; jika sudah login diarahkan sesuai peran (`/katalog` untuk anggota atau `/admin/dashboard` untuk admin).
2. **Registrasi Anggota:** Pengunjung membuka `/register` → mengisi data akun → sistem memvalidasi input, membuat akun dengan peran anggota, lalu mengarahkan pengguna ke `/katalog`.
3. **Login & Logout:** Pengguna memasukkan kredensial di `/login` → sistem memverifikasi akun → pengguna masuk ke halaman utama perannya. Tombol logout (`/logout`) mengakhiri sesi dan mengembalikan pengguna ke `/login`.

### B. Alur Anggota / Peminjam
1. **Jelajah Katalog (`/katalog`):** Anggota melihat daftar buku, melakukan pencarian atau filter kategori, lalu memilih buku untuk melihat detailnya (`/buku/{buku}`).
2. **Peminjaman Buku (`/buku/{buku}/pinjam`):** Pada halaman detail buku, jika stok tersedia, anggota menekan tombol pinjam → sistem mencatat transaksi peminjaman baru dan mengurangi stok tersedia.
3. **Pantau Pinjaman Aktif (`/dipinjam`):** Anggota melihat daftar buku yang sedang dipinjam beserta status dan tanggal jatuh tempo.
4. **Riwayat Peminjaman (`/riwayat`):** Anggota melihat seluruh riwayat peminjaman yang pernah dilakukan (aktif maupun sudah dikembalikan).

### C. Alur Admin / Pustakawan
1. **Dashboard (`/admin/dashboard`):** Admin melihat ringkasan statistik perpustakaan, grafik/aktivitas terbaru (`/admin/dashboard/activities`), serta notifikasi yang dapat ditandai sudah dibaca (`/admin/notifications/read`).
2. **Kelola Kategori (`/admin/categories`):** Admin menambah, mengubah, atau menghapus kategori buku.
3. **Kelola Buku (`/admin/books`):** Admin melihat daftar buku, menambah buku baru, mengedit detail buku, memperbarui stok cepat (`/admin/books/{buku}/stok`), atau menghapus buku.
4. **Kelola Pengguna (`/admin/users`):** Admin melihat daftar pengguna, menambah akun baru, mengedit data pengguna, atau menghapus pengguna.
5. **Kelola Peminjaman & Perpanjangan (`/admin/loans`):** Admin memantau peminjaman aktif, memperpanjang masa pinjam (`/admin/loans/{peminjaman}/extend`), atau menandai pengembalian (`/admin/loans/{peminjaman}/return`).
6. **Proses Pengembalian (`/admin/returns`):** Admin memproses pengembalian buku (`/admin/returns/{peminjaman}/process`), memperbarui status transaksi menjadi selesai/dikembalikan, dan mengembalikan stok buku.
7. **Riwayat & Pengaturan (`/admin/history`, `/admin/settings`):** Admin meninjau riwayat seluruh transaksi perpustakaan dan memperbarui pengaturan dasar aplikasi.

---

## 4. Contoh Kasus untuk Pengujian

| ID | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan |
| :--- | :--- | :--- | :--- |
| **TC-01** | Registrasi Anggota Baru | Buka `/register`, isi nama, email valid yang belum terdaftar, dan password, lalu submit. | Akun berhasil dibuat sebagai anggota, sesi login aktif, dan diarahkan ke `/katalog`. |
| **TC-02** | Login Admin vs Anggota | Login menggunakan akun admin, lalu coba lagi dengan akun anggota. | Admin diarahkan ke `/admin/dashboard` dan bisa akses `/admin/*`. Anggota diarahkan ke `/katalog` dan ditolak jika mengakses `/admin/*`. |
| **TC-03** | Tambah & Edit Buku oleh Admin | Buka `/admin/books/create`, isi judul, kategori, stok (> 0), dan simpan; lalu edit buku tersebut. | Buku tersimpan di MySQL, muncul di `/admin/books` dan `/katalog`, dan perubahan tampil setelah edit. |
| **TC-04** | Peminjaman Buku oleh Anggota | Login sebagai anggota, buka detail buku dengan stok > 0, klik pinjam. | Transaksi peminjaman tercatat, stok buku berkurang 1, dan buku muncul di halaman `/dipinjam`. |
| **TC-05** | Peminjaman Saat Stok Habis | Coba pinjam buku yang stoknya `0`. | Sistem menolak peminjaman dengan pesan error yang jelas dan stok tidak berubah (tidak menjadi negatif). |
| **TC-06** | Perpanjangan & Pengembalian Buku | Login sebagai admin, buka `/admin/loans` atau `/admin/returns`, lakukan perpanjangan lalu proses pengembalian. | Tanggal jatuh tempo bertambah saat diperpanjang; saat dikembalikan, status berubah selesai, stok buku bertambah 1, dan tercatat di `/riwayat` & `/admin/history`. |

---

## 5. Tech Stack

Sesuai konfigurasi proyek di folder `backend/`:
- **Backend Framework:** Laravel 12 (PHP `^8.2`)
- **Templating Engine:** Laravel Blade (Server-Side Rendering)
- **Styling:** Tailwind CSS v4 (`@tailwindcss/vite`)
- **Build Tool & Aset Frontend:** Vite 6 + Laravel Vite Plugin
- **Visualisasi Dashboard (Opsional/Sesuai Kebutuhan):** Chart.js
- **Database:** MySQL (terkoneksi melalui konfigurasi `.env` Laravel + Eloquent ORM & Migrations)
- **Autentikasi:** Laravel Session-based Auth (`auth` & middleware `admin`)

---

## 6. Gaya Tampilan

- **Tema Utama:** *Clean*, modern, dan minimalis dengan tata letak yang lapang (*whitespace* cukup), tipografi yang mudah dibaca, serta hierarki visual yang jelas antara navigasi, konten utama, dan tombol aksi.
- **Kepatuhan Desain (Wajib):** Seluruh implementasi antarmuka (warna, tipografi, spasi, komponen kartu, tabel, formulir, badge status, navbar, dan sidebar) **wajib mengikuti spesifikasi pada dokumen `DESIGN.md`** yang akan dibuat setelah PRD ini.
- **Responsivitas & Umpan Balik:** Tampilan harus responsif di layar desktop maupun mobile, serta menampilkan pesan *flash* / validasi yang konsisten untuk setiap aksi berhasil maupun gagal.

---

## 7. Di Luar Cakupan

Agar tetap realistis dikerjakan pemula dalam satu sesi bersama AI agent, hal-hal berikut **tidak** termasuk dalam cakupan PRD ini:
- Frontend terpisah berbasis SPA (React/Vue/Next.js) — seluruh UI menggunakan Laravel Blade.
- Integrasi *payment gateway* untuk pembayaran denda online.
- Notifikasi eksternal melalui email SMTP, WhatsApp, atau push notification mobile.
- Fitur scan barcode/QR kamera perangkat keras atau cetak kartu anggota PDF/fisik.
- Multi-cabang perpustakaan atau manajemen hak akses (*RBAC*) dinamis selain peran `admin` dan `anggota`.

---

## 8. Kriteria Selesai

Aplikasi dinyatakan selesai apabila seluruh kriteria berikut terpenuhi:
1. Seluruh migrasi database MySQL dan *seeder* dasar (minimal akun admin awal dan data contoh kategori/buku) berjalan tanpa error.
2. Seluruh rute autentikasi (`/login`, `/register`, `/logout`), rute anggota (`/katalog`, `/buku/{buku}`, `/dipinjam`, `/riwayat`), dan rute admin (`/admin/*`) berfungsi sesuai alur pengguna tanpa error `500`.
3. Validasi input dan proteksi akses berbasis peran (`auth` & `admin`) berjalan dengan benar.
4. Seluruh **Contoh Kasus untuk Pengujian (TC-01 s.d. TC-06)** berhasil dijalankan dan lulus.
5. Seluruh tampilan Blade + Tailwind CSS telah dibangun/disesuaikan dan **mematuhi aturan pada `DESIGN.md`**.
6. Aset frontend berhasil dikompilasi (`npm run build` di `backend/`) tanpa error tampilan atau konsol.
