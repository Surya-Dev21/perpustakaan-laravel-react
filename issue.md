# Issue: Perbaikan & Peningkatan Halaman Kelola Pengembalian Admin (`/admin/returns`)

## 📋 Deskripsi Tugas
Melakukan refactor dan peningkatan antarmuka (*UI/UX*) pada halaman **Kelola Pengembalian Admin** (`backend/resources/views/admin/returns/index.blade.php`) agar sesuai dengan standar `DESIGN.md` dan prinsip desain profesional dari skill `ui-ux-pro-max`.

Tampilan yang diharapkan: **Clean, modern minimalis, interaktif, user-friendly, dan responsif** (mendukung Light & Dark Mode secara sempurna).

---

## 🛠️ Referensi Acuan Utama
1. **`DESIGN.md`**:
   - Tipografi: Wajib menggunakan font **Outfit**.
   - Gaya Visual: Permukaan *flat* dengan border tipis (`border border-slate-200 dark:border-slate-700`), tanpa bayangan tebal (`shadow-none` atau ringkas).
   - Warna & Tema: Sesuai tabel token warna Light/Dark Mode (Slate 50/900 background, Slate 800 panel, Blue 600 primary action, Red/Amber/Emerald untuk badge status).
2. **`ui-ux-pro-max` Guidelines**:
   - **Tabel Responsif:** Pembungkus `overflow-x-auto` agar tabel tidak merusak layout viewport mobile.
   - **Feedback Interaktif:** Transisi warna/hover halus pada baris dan tombol (80-150ms).
   - **Aksesibilitas & Keterbacaan:** Kontras teks minimal 4.5:1, label ikon yang jelas, dan fokus keyboard yang jelas (`focus-visible:ring-2`).

---

## 🚀 Tahapan Implementasi (Untuk Junior Programmer / AI)

### Langkah 1: Analisis Struktur Data & Controller
- Periksa `App\Http\Controllers\Admin\ReturnController::index()` dan pastikan data berikut tersedia untuk setiap item peminjaman:
  - Nama peminjam (`user_nama` / `user->username`) & email.
  - Judul buku (`judul` / `buku->judul`) & ISBN/penulis.
  - Tanggal peminjaman & batas pengembalian.
  - Status hari sisa / keterlambatan (`hari`, `terlambat`).

### Langkah 2: Tambahkan Fitur Filter & Pencarian Cepat (*Search & Filter Toolbar*)
- Buat form pencarian di atas tabel untuk memudahkan admin mencari berdasarkan nama peminjam atau judul buku secara *real-time* / submit filter.
- Tambahkan filter status (Semua, Tepat Waktu, Terlambat/Overdue).

### Langkah 3: Redesain Layout Kartu & Tabel Data
- Ubah struktur HTML pembungkus menjadi kartu datar (*flat card*) sesuai spesifikasi `DESIGN.md`:
  ```html
  <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-none overflow-hidden">
  ```
- Perbarui header tabel dengan latar abu-abu halus: `bg-slate-50 dark:bg-slate-900/50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700`.
- Perbarui baris tabel dengan efek hover: `divide-y divide-slate-200 dark:divide-slate-700 hover:bg-slate-50/70 dark:hover:bg-slate-700/40 transition-colors`.

### Langkah 4: Perindah Badge & Indikator Status
- Gunakan badge berbentuk pill dengan warna yang kontras dan informatif:
  - **Terlambat:** `bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300` (disertai teks "Terlambat X hari").
  - **Tepat Waktu / Aman:** `bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300` (disertai teks "X hari tersisa").

### Langkah 5: Ganti Konfirmasi Bawaan Browser dengan Modal / UI Interaktif
- Ganti fungsi `confirm('...')` JavaScript bawaan dengan modal konfirmasi interaktif yang bersih atau tombol aksi yang elegan (menampilkan detail buku & peminjam sebelum admin menekan tombol "Konfirmasi Pengembalian").

### Langkah 6: Validasi Dark Mode & Responsivitas Mobile
- Pastikan tidak ada teks yang sulit dibaca (seperti teks abu-abu gelap di latar belakang gelap).
- Uji tampilan pada ukuran layar kecil (375px) dan pastikan tabel bisa digulir secara horizontal tanpa merusak layout sidebar admin.

---

## ✅ Daftar Periksa Kepatuhan (*Acceptance Criteria*)
- [ ] Font **Outfit** terpasang dan aktif di halaman ini.
- [ ] Kartu dan tabel menggunakan border tipis (`border-slate-200 dark:border-slate-700`) tanpa *heavy drop shadow*.
- [ ] Tombol "Proses Kembali" menggunakan warna aksen utama (Biru) yang konsisten.
- [ ] Badge keterlambatan berwarna merah menyala yang jelas, sedangkan sisa hari berwarna hijau/kuning.
- [ ] **Dark Mode** diuji dan seluruh teks, border, serta tombol terlihat kontras dan jelas.
- [ ] Responsif pada perangkat mobile (tabel tidak meluap/overflow keluar layar).
