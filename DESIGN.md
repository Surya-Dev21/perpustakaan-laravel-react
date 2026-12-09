# Design System & Panduan Tampilan (`DESIGN.md`) — Sistem Informasi Perpustakaan

Dokumen ini menjadi acuan resmi antarmuka (*UI/UX*) untuk seluruh halaman **Laravel + Blade + Tailwind CSS** yang didefinisikan pada [PRD.md](file:///c:/Users/user/tugas_webprogramming/perpustakaan-laravel-react/PRD.md).

---

## 1. Aturan Penggunaan Gambar Acuan (`docs/screen/`)

- Folder acuan visual berada di `docs/screen/` (di root proyek).
- **Kapan dibuka:** AI agent **membuka dan memeriksa gambar acuan di `docs/screen/` apabila diperintahkan oleh pengguna** saat membangun atau merevisi halaman tertentu.
- Jika pengguna memerintahkan untuk mengacu pada gambar di `docs/screen/`, sesuaikan tata letak, proporsi, susunan elemen, dan hierarki visual halaman Blade dengan gambar tersebut sambil tetap memakai token warna, font, dan komponen pada dokumen ini.

### Pemetaan Gambar Acuan per Halaman

| Halaman | Rute | File View Blade | File Acuan (`docs/screen/`) |
| :--- | :--- | :--- | :--- |
| Login | `/login` | `pages/auth/login.blade.php` | `docs/screen/login.png` |
| Register | `/register` | `pages/auth/register.blade.php` | `docs/screen/register.png` |
| Katalog Buku (Anggota) | `/katalog` | `pages/user/catalog.blade.php` | `docs/screen/katalog.png` |
| Detail Buku (Anggota) | `/buku/{buku}` | `pages/user/book-detail.blade.php` | `docs/screen/buku-detail.png` |
| Buku Dipinjam (Anggota) | `/dipinjam` | `pages/user/borrowed.blade.php` | `docs/screen/dipinjam.png` |
| Riwayat Pinjaman (Anggota) | `/riwayat` | `pages/user/history.blade.php` | `docs/screen/riwayat.png` |
| Dashboard Admin | `/admin/dashboard` | `admin/dashboard.blade.php` | `docs/screen/admin-dashboard.png` |
| Kelola Kategori | `/admin/categories` | `admin/categories/index.blade.php` | `docs/screen/admin-categories.png` |
| Kelola Buku | `/admin/books` | `admin/books/index.blade.php` | `docs/screen/admin-books.png` |
| Form Buku | `/admin/books/create`, `/edit` | `admin/books/form.blade.php` | `docs/screen/admin-books-form.png` |
| Kelola Pengguna | `/admin/users` | `admin/users/index.blade.php` | `docs/screen/admin-users.png` |
| Kelola Peminjaman | `/admin/loans` | `admin/loans/index.blade.php` | `docs/screen/admin-loans.png` |
| Proses Pengembalian | `/admin/returns` | `admin/returns/index.blade.php` | `docs/screen/admin-returns.png` |
| Riwayat Transaksi Admin | `/admin/history` | `admin/history/index.blade.php` | `docs/screen/admin-history.png` |
| Pengaturan Admin | `/admin/settings` | `admin/settings.blade.php` | `docs/screen/admin-settings.png` |

---

## 2. Prinsip Visual & Gaya Tampilan

- **Tema:** *Clean*, modern, dan minimalis.
- **Permukaan *Flat* dengan Border Tipis:** Hindari bayangan tebal (*heavy drop shadow*). Gunakan perbedaan latar belakang yang halus dan **border tipis yang rapi (`1px`)** untuk memisahkan kartu, tabel, sidebar, dan navbar.
- **Kepadatan Terjaga:** Beri ruang napas (*whitespace*) yang cukup antar elemen agar konten mudah dipindai oleh pemula maupun pengguna akhir.
- **Konsistensi Light & Dark Mode:** Setiap halaman, komponen, dan modal wajib mendukung **Light Mode** dan **Dark Mode** dengan kontras teks yang tetap nyaman dibaca.

---

## 3. Palet Warna (Biru — Light & Dark Mode)

Gunakan token warna berikut secara konsisten melalui kelas utilitas Tailwind CSS (`dark:`):

| Peran Warna | Light Mode | Dark Mode | Contoh Kelas Tailwind |
| :--- | :--- | :--- | :--- |
| **Latar Belakang Utama** | `#F8FAFC` (Slate 50) | `#0F172A` (Slate 900) | `bg-slate-50 dark:bg-slate-900` |
| **Permukaan Kartu / Panel** | `#FFFFFF` (White) | `#1E293B` (Slate 800) | `bg-white dark:bg-slate-800` |
| **Permukaan Sekunder / Hover** | `#F1F5F9` (Slate 100) | `#334155` (Slate 700) | `bg-slate-100 dark:bg-slate-700` |
| **Border Tipis (Flat)** | `#E2E8F0` (Slate 200) | `#334155` (Slate 700) | `border border-slate-200 dark:border-slate-700` |
| **Teks Utama** | `#0F172A` (Slate 900) | `#F8FAFC` (Slate 50) | `text-slate-900 dark:text-slate-50` |
| **Teks Sekunder / Label** | `#64748B` (Slate 500) | `#94A3B8` (Slate 400) | `text-slate-500 dark:text-slate-400` |
| **Aksen Utama (Biru)** | `#2563EB` (Blue 600) | `#3B82F6` (Blue 500) | `bg-blue-600 hover:bg-blue-700 dark:bg-b# Design System & Panduan Tampilan (`DESIGN.md`) — Sistem Informasi Perpustakaan

Dokumen ini menjadi acuan resmi antarmuka (*UI/UX*) untuk seluruh halaman **Laravel + Blade + Tailwind CSS** yang didefinisikan pada [PRD.md](file:///c:/Users/user/tugas_webprogramming/perpustakaan-laravel-react/PRD.md).

---

## 1. Aturan Penggunaan Gambar Acuan (`docs/screen/`)

- Folder acuan visual berada di `docs/screen/` (di root proyek).
- **Kapan dibuka:** AI agent **membuka dan memeriksa gambar acuan di `docs/screen/` apabila diperintahkan oleh pengguna** saat membangun atau merevisi halaman tertentu.
- Jika pengguna memerintahkan untuk mengacu pada gambar di `docs/screen/`, sesuaikan tata letak, proporsi, susunan elemen, dan hierarki visual halaman Blade dengan gambar tersebut sambil tetap memakai token warna, font, dan komponen pada dokumen ini.

### Pemetaan Gambar Acuan per Halaman

| Halaman | Rute | File View Blade | File Acuan (`docs/screen/`) |
| :--- | :--- | :--- | :--- |
| Login | `/login` | `pages/auth/login.blade.php` | `docs/screen/login.png` |
| Register | `/register` | `pages/auth/register.blade.php` | `docs/screen/register.png` |
| Katalog Buku (Anggota) | `/katalog` | `pages/user/catalog.blade.php` | `docs/screen/katalog.png` |
| Detail Buku (Anggota) | `/buku/{buku}` | `pages/user/book-detail.blade.php` | `docs/screen/buku-detail.png` |
| Buku Dipinjam (Anggota) | `/dipinjam` | `pages/user/borrowed.blade.php` | `docs/screen/dipinjam.png` |
| Riwayat Pinjaman (Anggota) | `/riwayat` | `pages/user/history.blade.php` | `docs/screen/riwayat.png` |
| Dashboard Admin | `/admin/dashboard` | `admin/dashboard.blade.php` | `docs/screen/admin-dashboard.png` |
| Kelola Kategori | `/admin/categories` | `admin/categories/index.blade.php` | `docs/screen/admin-categories.png` |
| Kelola Buku | `/admin/books` | `admin/books/index.blade.php` | `docs/screen/admin-books.png` |
| Form Buku | `/admin/books/create`, `/edit` | `admin/books/form.blade.php` | `docs/screen/admin-books-form.png` |
| Kelola Pengguna | `/admin/users` | `admin/users/index.blade.php` | `docs/screen/admin-users.png` |
| Kelola Peminjaman | `/admin/loans` | `admin/loans/index.blade.php` | `docs/screen/admin-loans.png` |
| Proses Pengembalian | `/admin/returns` | `admin/returns/index.blade.php` | `docs/screen/admin-returns.png` |
| Riwayat Transaksi Admin | `/admin/history` | `admin/history/index.blade.php` | `docs/screen/admin-history.png` |
| Pengaturan Admin | `/admin/settings` | `admin/settings.blade.php` | `docs/screen/admin-settings.png` |

---

## 2. Prinsip Visual & Gaya Tampilan

- **Tema:** *Clean*, modern, dan minimalis.
- **Permukaan *Flat* dengan Border Tipis:** Hindari bayangan tebal (*heavy drop shadow*). Gunakan perbedaan latar belakang yang halus dan **border tipis yang rapi (`1px`)** untuk memisahkan kartu, tabel, sidebar, dan navbar.
- **Kepadatan Terjaga:** Beri ruang napas (*whitespace*) yang cukup antar elemen agar konten mudah dipindai oleh pemula maupun pengguna akhir.
- **Konsistensi Light & Dark Mode:** Setiap halaman, komponen, dan modal wajib mendukung **Light Mode** dan **Dark Mode** dengan kontras teks yang tetap nyaman dibaca.

---

## 3. Palet Warna (Biru — Light & Dark Mode)

Gunakan token warna berikut secara konsisten melalui kelas utilitas Tailwind CSS (`dark:`):

| Peran Warna | Light Mode | Dark Mode | Contoh Kelas Tailwind |
| :--- | :--- | :--- | :--- |
| **Latar Belakang Utama** | `#F8FAFC` (Slate 50) | `#0F172A` (Slate 900) | `bg-slate-50 dark:bg-slate-900` |
| **Permukaan Kartu / Panel** | `#FFFFFF` (White) | `#1E293B` (Slate 800) | `bg-white dark:bg-slate-800` |
| **Permukaan Sekunder / Hover** | `#F1F5F9` (Slate 100) | `#334155` (Slate 700) | `bg-slate-100 dark:bg-slate-700` |
| **Border Tipis (Flat)** | `#E2E8F0` (Slate 200) | `#334155` (Slate 700) | `border border-slate-200 dark:border-slate-700` |
| **Teks Utama** | `#0F172A` (Slate 900) | `#F8FAFC` (Slate 50) | `text-slate-900 dark:text-slate-50` |
| **Teks Sekunder / Label** | `#64748B` (Slate 500) | `#94A3B8` (Slate 400) | `text-slate-500 dark:text-slate-400` |
| **Aksen Utama (Biru)** | `#2563EB` (Blue 600) | `#3B82F6` (Blue 500) | `bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600` |
| **Aksen Biru Lembut (Badge/Active)** | `#EFF6FF` (Blue 50) | `#1E3A8A/30` (Blue 900/30) | `bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300` |
| **Sidebar Admin: Latar** | `#0F172A` (Slate 900) | `#020617` (Slate 950) | `bg-slate-900 dark:bg-slate-950` |
| **Sidebar Admin: Border** | `#1E293B` (Slate 800) | `#1E293B` (Slate 800) | `border-r border-slate-800` |
| **Sidebar Admin: Teks Menu** | `#94A3B8` (Slate 400) | `#94A3B8` (Slate 400) | `text-slate-400` |
| **Sidebar Admin: Hover Menu** | `#1E293B` (Slate 800) | `#1E293B` (Slate 800) | `hover:bg-slate-800 hover:text-slate-50` |
| **Sidebar Admin: Menu Aktif** | `#2563EB` (Blue 600) | `#2563EB` (Blue 600) | `bg-blue-600 text-white` |
| **Sukses** | `#16A34A` (Green 600) | `#22C55E` (Green 500) | `bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300` |
| **Peringatan / Tenggat** | `#D97706` (Amber 600) | `#F59E0B` (Amber 500) | `bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300` |
| **Bahaya / Hapus / Terlambat** | `#DC2626` (Red 600) | `#EF4444` (Red 500) | `bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300` |

### Mekanisme Dark Mode
- Gunakan class `dark` pada elemen `<html>` (`@custom-variant dark (&:where(.dark, .dark *));` di Tailwind CSS v4).
- Simpan preferensi tema user di `localStorage` (`theme: 'light' | 'dark'`) dengan fallback mengikuti preferensi sistem, lalu terapkan sebelum render agar tidak terjadi kedipan (*flash*).

---

## 4. Tipografi

- **Satu Keluarga Font:** Gunakan **Outfit** dari Google Fonts untuk seluruh teks (heading, body, tombol, tabel, dan label).
  - Contoh pemuatan di `<head>` layout Blade:
    ```html
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    ```
  - Daftarkan sebagai font default (`--font-sans: 'Outfit', sans-serif;` di `app.css`).

| Elemen | Ukuran & Berat | Kelas Tailwind |
| :--- | :--- | :--- |
| **Judul Halaman (H1)** | 24px, SemiBold/Bold | `text-2xl font-semibold tracking-tight` |
| **Judul Bagian / Kartu (H2)** | 18px, SemiBold | `text-lg font-semibold` |
| **Subjudul / Label Kuat** | 14px–16px, Medium | `text-sm font-medium` / `text-base font-medium` |
| **Teks Body / Tabel** | 14px, Regular | `text-sm font-normal` |
| **Teks Pendukung / Caption** | 12px, Regular/Medium | `text-xs font-medium` |

---

## 5. Tata Letak & Navigasi Wajib

### A. Area Anggota (`layouts/app.blade.php` + `partials/user-navbar.blade.php`)
- **Navbar Atas (*Top Navbar*):** Sticky di atas (`sticky top-0 z-30`), latar `bg-white/95 dark:bg-slate-800/95`, border bawah tipis (`border-b border-slate-200 dark:border-slate-700`).
- **Kiri:** Logo/Nama Perpustakaan + menu navigasi utama (`Katalog`, `Dipinjam`, `Riwayat`).
- **Kanan (Elemen Wajib):**
  1. **Ikon Notifikasi** (dengan indikator jika ada pembaruan/tenggat).
  2. **Tombol Toggle Dark Mode** (ikon matahari/bulan).
  3. **Foto Profil & Nama Akun** (avatar bulat dengan foto atau inisial nama).
  4. **Tombol Logout** (`POST /logout`).
- **Kontainer Konten:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6`.

### B. Area Admin (`layouts/admin.blade.php` + `admin/partials/sidebar.blade.php` + `admin/partials/navbar.blade.php`)
- **Sidebar Kiri (Navy Gelap):** Lebar tetap di desktop (`w-64`), *collapsible drawer* di mobile. Latar **gelap di Light Mode maupun Dark Mode**: `bg-slate-900 dark:bg-slate-950`, border kanan tipis `border-r border-slate-800`. Sidebar tetap gelap saat tema terang, sehingga kontras dengan area konten yang putih.
  - **Logo/Nama Aplikasi** (atas): ikon persegi membulat `bg-blue-600` + teks `text-white font-semibold`, dengan jarak bawah `mb-6`.
  - **Item menu:** `flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-slate-50 transition-colors`.
  - **Menu aktif:** `bg-blue-600 text-white` (wajib berbeda jelas dari item biasa).
  - **Fokus keyboard:** `focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:outline-none`.
  - **Mobile:** drawer muncul dari kiri dengan overlay `bg-slate-900/60`; tutup saat overlay diklik atau tombol `Esc` ditekan.
  - Menu Sidebar: `Dashboard`, `Kategori`, `Buku`, `Pengguna`, `Peminjaman`, `Pengembalian`, `Riwayat`, `Pengaturan`.
- **Navbar Atas Admin:** Tinggi `h-16`, border bawah tipis (`border-b border-slate-200 dark:border-slate-700`).
  - **Kiri:** Tombol toggle sidebar (mobile) + judul halaman aktif.
  - **Kanan (Elemen Wajib):**
    1. **Ikon Notifikasi** (terhubung ke notifikasi admin & aksi tandai baca `/admin/notifications/read`).
    2. **Tombol Toggle Dark Mode**.
    3. **Foto Profil & Nama Akun Admin**.
    4. **Tombol Logout** (`POST /logout`).

---

## 6. Spesifikasi Komponen UI (Flat & Border Tipis)

1. **Kartu (*Card*):**
   - `rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5` (tanpa shadow berat; cukup `shadow-none`).
2. **Tombol (*Button*):**
   - **Primary (Biru):** `rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 transition-colors`
   - **Secondary (Flat Outline):** `rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium px-4 py-2`
   - **Danger:** `rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2`
3. **Input & Form:**
   - `w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none`
4. **Tabel Data:**
   - Pembungkus: `overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800`
   - Header tabel: `bg-slate-50 dark:bg-slate-900/50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700`
   - Baris tabel: `divide-y divide-slate-200 dark:divide-slate-700 hover:bg-slate-50/70 dark:hover:bg-slate-700/40`
5. **Badge Status:**
   - Bentuk pill: `inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium`
   - Gunakan variasi warna biru (aktif/dipinjam), hijau (tersedia/selesai), kuning (jatuh tempo/perlu perhatian), dan merah (habis/terlambat).
6. **Flash Message (`partials/flash.blade.php`):**
   - Banner *flat* dengan `rounded-lg border px-4 py-3 text-sm` sesuai status sukses atau error.

---

## 7. Daftar Periksa Kepatuhan Desain

Sebelum menyatakan sebuah halaman selesai:
- [ ] Font **Outfit** aktif dan konsisten di seluruh teks halaman.
- [ ] Gaya permukaan *flat* dengan border tipis (`border-slate-200 dark:border-slate-700`) tanpa bayangan berlebihan.
- [ ] Aksen utama menggunakan warna **biru** yang konsisten.
- [ ] **Dark Mode** berfungsi baik dan seluruh teks/border terbaca jelas.
- [ ] Navbar menampilkan **ikon notifikasi, toggle dark mode, foto profil, nama akun, dan tombol logout**.
- [ ] Sidebar admin berlatar **Navy Gelap** (`bg-slate-900 dark:bg-slate-950`), bukan putih polos, dengan menu aktif `bg-blue-600 text-white`.
- [ ] Teks menu sidebar terbaca jelas (kontras cukup) di kedua tema.
- [ ] Jika pengguna meminta mengacu pada `docs/screen/`, tata letak sudah disesuaikan dengan gambar acuan terkait.lue-500 dark:hover:bg-blue-600` |
| **Aksen Biru Lembut (Badge/Active)** | `#EFF6FF` (Blue 50) | `#1E3A8A/30` (Blue 900/30) | `bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300` |
| **Sukses** | `#16A34A` (Green 600) | `#22C55E` (Green 500) | `bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300` |
| **Peringatan / Tenggat** | `#D97706` (Amber 600) | `#F59E0B` (Amber 500) | `bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300` |
| **Bahaya / Hapus / Terlambat** | `#DC2626` (Red 600) | `#EF4444` (Red 500) | `bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300` |

### Mekanisme Dark Mode
- Gunakan class `dark` pada elemen `<html>` (`@custom-variant dark (&:where(.dark, .dark *));` di Tailwind CSS v4).
- Simpan preferensi tema user di `localStorage` (`theme: 'light' | 'dark'`) dengan fallback mengikuti preferensi sistem, lalu terapkan sebelum render agar tidak terjadi kedipan (*flash*).

---

## 4. Tipografi

- **Satu Keluarga Font:** Gunakan **Outfit** dari Google Fonts untuk seluruh teks (heading, body, tombol, tabel, dan label).
  - Contoh pemuatan di `<head>` layout Blade:
    ```html
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    ```
  - Daftarkan sebagai font default (`--font-sans: 'Outfit', sans-serif;` di `app.css`).

| Elemen | Ukuran & Berat | Kelas Tailwind |
| :--- | :--- | :--- |
| **Judul Halaman (H1)** | 24px, SemiBold/Bold | `text-2xl font-semibold tracking-tight` |
| **Judul Bagian / Kartu (H2)** | 18px, SemiBold | `text-lg font-semibold` |
| **Subjudul / Label Kuat** | 14px–16px, Medium | `text-sm font-medium` / `text-base font-medium` |
| **Teks Body / Tabel** | 14px, Regular | `text-sm font-normal` |
| **Teks Pendukung / Caption** | 12px, Regular/Medium | `text-xs font-medium` |

---

## 5. Tata Letak & Navigasi Wajib

### A. Area Anggota (`layouts/app.blade.php` + `partials/user-navbar.blade.php`)
- **Navbar Atas (*Top Navbar*):** Sticky di atas (`sticky top-0 z-30`), latar `bg-white/95 dark:bg-slate-800/95`, border bawah tipis (`border-b border-slate-200 dark:border-slate-700`).
- **Kiri:** Logo/Nama Perpustakaan + menu navigasi utama (`Katalog`, `Dipinjam`, `Riwayat`).
- **Kanan (Elemen Wajib):**
  1. **Ikon Notifikasi** (dengan indikator jika ada pembaruan/tenggat).
  2. **Tombol Toggle Dark Mode** (ikon matahari/bulan).
  3. **Foto Profil & Nama Akun** (avatar bulat dengan foto atau inisial nama).
  4. **Tombol Logout** (`POST /logout`).
- **Kontainer Konten:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6`.

### B. Area Admin (`layouts/admin.blade.php` + `admin/partials/sidebar.blade.php` + `admin/partials/navbar.blade.php`)
- **Sidebar Kiri:** Lebar tetap di desktop (`w-64`), *collapsible drawer* di mobile, latar `bg-white dark:bg-slate-800`, border kanan tipis (`border-r border-slate-200 dark:border-slate-700`).
  - Menu Sidebar: `Dashboard`, `Kategori`, `Buku`, `Pengguna`, `Peminjaman`, `Pengembalian`, `Riwayat`, `Pengaturan`.
  - Menu aktif ditandai dengan latar biru lembut dan teks biru (`bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300`).
- **Navbar Atas Admin:** Tinggi `h-16`, border bawah tipis (`border-b border-slate-200 dark:border-slate-700`).
  - **Kiri:** Tombol toggle sidebar (mobile) + judul halaman aktif.
  - **Kanan (Elemen Wajib):**
    1. **Ikon Notifikasi** (terhubung ke notifikasi admin & aksi tandai baca `/admin/notifications/read`).
    2. **Tombol Toggle Dark Mode**.
    3. **Foto Profil & Nama Akun Admin**.
    4. **Tombol Logout** (`POST /logout`).

---

## 6. Spesifikasi Komponen UI (Flat & Border Tipis)

1. **Kartu (*Card*):**
   - `rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5` (tanpa shadow berat; cukup `shadow-none`).
2. **Tombol (*Button*):**
   - **Primary (Biru):** `rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 transition-colors`
   - **Secondary (Flat Outline):** `rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-sm font-medium px-4 py-2`
   - **Danger:** `rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2`
3. **Input & Form:**
   - `w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-slate-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none`
4. **Tabel Data:**
   - Pembungkus: `overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800`
   - Header tabel: `bg-slate-50 dark:bg-slate-900/50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700`
   - Baris tabel: `divide-y divide-slate-200 dark:divide-slate-700 hover:bg-slate-50/70 dark:hover:bg-slate-700/40`
5. **Badge Status:**
   - Bentuk pill: `inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium`
   - Gunakan variasi warna biru (aktif/dipinjam), hijau (tersedia/selesai), kuning (jatuh tempo/perlu perhatian), dan merah (habis/terlambat).
6. **Flash Message (`partials/flash.blade.php`):**
   - Banner *flat* dengan `rounded-lg border px-4 py-3 text-sm` sesuai status sukses atau error.

---

## 7. Daftar Periksa Kepatuhan Desain

Sebelum menyatakan sebuah halaman selesai:
- [ ] Font **Outfit** aktif dan konsisten di seluruh teks halaman.
- [ ] Gaya permukaan *flat* dengan border tipis (`border-slate-200 dark:border-slate-700`) tanpa bayangan berlebihan.
- [ ] Aksen utama menggunakan warna **biru** yang konsisten.
- [ ] **Dark Mode** berfungsi baik dan seluruh teks/border terbaca jelas.
- [ ] Navbar menampilkan **ikon notifikasi, toggle dark mode, foto profil, nama akun, dan tombol logout**.
- [ ] Jika pengguna meminta mengacu pada `docs/screen/`, tata letak sudah disesuaikan dengan gambar acuan terkait.
