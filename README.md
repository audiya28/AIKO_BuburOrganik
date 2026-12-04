# Company Profile Bubur Organik Aiko (AIKO)

Aplikasi website Company Profile sekaligus Panel Administrator berbasis **Laravel 13** untuk studi kasus **AIKO — Layanan Bubur Organik Bayi**.

---

## Identitas Pembuat

- **Nama**: Marcella Audiya Putri
- **NIM**: 251011701043
- **Kelas**: 03SIFM003
- **Mata Kuliah**: Rekayasa Web (Project Sebelum UAS)

---

## Fitur Utama

### 1. Halaman Publik (Dinamis dari Database)
- **Beranda (`/`)**: Profil ringkas, menu produk unggulan, dan artikel terbaru.
- **Profil Perusahaan (`/profil` & `/tentang`)**: Deskripsi usaha, visi, dan daftar misi perusahaan.
- **Layanan (`/layanan`)**: Informasi layanan produk, panduan penyajian, dan edukasi MPASI.
- **Produk (`/produk` & `/produk/{id}`)**: Katalog produk bubur organik dengan carousel serta halaman detail komposisi, usia bayi, harga, dan status.
- **Artikel (`/artikel` & `/artikel/{slug}`)**: Daftar artikel berstatus *publish* lengkap dengan fitur pencarian, pagination, dan halaman baca detail.
- **Galeri (`/galeri`)**: Dokumentasi foto produk dan aktivitas produksi.
- **Kontak (`/kontak`)**: Alamat, telepon, email, dan tautan media sosial perusahaan.

### 2. Panel Administrator (`/admin/*`)
- **Autentikasi Manual (`/login` & `/logout`)**: Dibangun manual menggunakan Laravel Session (`Auth::attempt()`, `session()->regenerate()`, `session()->invalidate()`, `regenerateToken()`) serta password hash (`Hash::make()`), dilindungi middleware `auth` dan `IsAdmin`.
- **Dashboard (`/admin/dashboard`)**: Kartu ringkasan jumlah data (Artikel, Produk, Galeri, Profil Perusahaan), ringkasan data terbaru, dan navigasi sidebar responsif.
- **CRUD Profil Perusahaan (`/admin/company-profile`)**: Kelola identitas usaha, visi, misi, kontak, media sosial, dan upload logo.
- **CRUD Artikel / Berita (`/admin/articles`)**: Tambah, cari, ubah, hapus artikel, slug otomatis, status `draft`/`publish`, tanggal publish, serta upload gambar.
- **CRUD Produk / Layanan (`/admin/products`)**: Tambah, cari, ubah, hapus produk, harga, kategori, usia bayi, komposisi, status, serta upload gambar.
- **CRUD Galeri (`/admin/galleries`)**: Tambah, cari, ubah, hapus dokumentasi foto.
- **Validasi & Manajemen File**: Seluruh form menggunakan Laravel Form Request berbahasa Indonesia; upload gambar divalidasi (`image|mimes:jpg,jpeg,png,webp|max:2048`), disimpan di `storage/app/public/...`, dan file lama otomatis dihapus saat update/delete.
- **Laporan PDF (`/admin/reports` & `/admin/reports/products/pdf`)**: Export daftar produk ke PDF menggunakan `barryvdh/laravel-dompdf` lengkap dengan kop perusahaan, tanggal cetak, dan nomor urut.

---

## Akun Login Admin Default

- **URL Login**: `http://127.0.0.1:8000/login`
- **Email**: `admin@example.com`
- **Password**: `password123`

---

## Cara Instalasi & Menjalankan Secara Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/audiya28/nama-repo-anda.git
   cd nama-repo-anda
   ```
2. **Install dependensi PHP & Frontend**
   ```bash
   composer install
   npm install
   npm run build
   ```
3. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan pada file `.env` konfigurasi database mengarah ke SQLite:
   ```env
   DB_CONNECTION=sqlite
   ```
4. **Siapkan File Database & Storage Link**
   - Buat file kosong `database/database.sqlite` jika belum ada.
   - Jalankan migrasi, seeder, dan storage link:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
5. **Jalankan Server Pengembangan**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Pengujian Otomatis

Jalankan test suite Laravel:
```bash
php artisan test
```

---

## File Ekspor Database

File dump SQL database tersedia di [`database/aiko_company_profile.sql`](database/aiko_company_profile.sql) untuk keperluan dokumentasi dan impor database.
