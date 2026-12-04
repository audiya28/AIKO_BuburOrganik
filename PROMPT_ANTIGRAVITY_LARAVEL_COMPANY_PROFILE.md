# PROMPT ANTIGRAVITY — Backend Company Profile Berbasis Laravel

> **Cara pakai:** Isi bagian `[ISI DI SINI]` pada **Bagian 0**, lalu salin seluruh isi file ini ke chat Agent Antigravity (mode *Planning*). Jika project Company Profile (frontend) dari tugas sebelum UTS sudah ada, buka foldernya sebagai workspace terlebih dahulu.

---

## 0. KONTEKS PROJECT (WAJIB DIISI)

| Item | Isi |
|---|---|
| Nama Lengkap | Marcella Audiya Putri |
| NIM | 251011701043 |
| Kelas | 03SIFM003 |
| Nama Perusahaan / Usaha (studi kasus) | AIKO |
| Bidang Usaha | Layanan Bubur Organik Bayi |
| Judul Project | Pengembangan Backend Company Profile Tivinet |
| Status project frontend | Sudah ada di workspace |
| Database |  SQLite |
| Username GitHub | audiya28 |

---

## 1. PERAN & TUJUAN

Kamu adalah **Senior Laravel Developer**. Lanjutkan project **Company Profile** yang sudah ada di workspace (atau buat baru jika belum ada) dengan menambahkan **fitur Backend / Halaman Administrator** sehingga seluruh konten website dapat dikelola secara dinamis oleh admin.

Tugas ini adalah **Tugas Project Sebelum UAS — Rekayasa Web**. Semua kode harus sederhana, rapi, mudah dipahami mahasiswa, dan diberi komentar singkat berbahasa Indonesia pada bagian penting.

---

## 2. ATURAN UMUM (WAJIB DIPATUHI)

1. Framework: **Laravel** (versi stabil terbaru yang kompatibel dengan PHP di environment saya). Gunakan **Blade** untuk tampilan.
2. **DILARANG KERAS** memakai: Laravel Breeze, Laravel UI, Jetstream, Fortify, Sanctum/Passport untuk login, Socialite, atau package authentication apa pun.
3. Gunakan Eloquent, Migration, Seeder, Form Request / `$request->validate()`, dan Resource Controller.
4. Jangan mengubah tampilan frontend publik yang sudah ada secara drastis. Cukup ubah agar datanya diambil dari database.
5. Semua teks antarmuka berbahasa Indonesia.
6. Jangan hardcode kredensial. Gunakan `.env` dan sediakan `.env.example`.
7. Sebelum menulis kode, **buat Implementation Plan** dan tunggu saya setujui. Setelah disetujui, kerjakan bertahap per fase di bawah dan laporkan hasil tiap fase.

---

## 3. FITUR WAJIB

### 3.1 Authentication Manual
- Buat halaman **Login** (`/login`) dan fungsi **Logout** secara manual.
- Gunakan **Session Laravel** (`Auth::attempt()` + `session()->regenerate()` pada login, `session()->invalidate()` + `regenerateToken()` pada logout). Tanpa package auth tambahan.
- Password **wajib di-hash** (`Hash::make()` / cast `hashed`). Buat **Seeder admin default**:
  - Email: `admin@example.com`
  - Password: `password123` (hash)
- Semua halaman admin (`/admin/*`) **dilindungi Middleware** (`auth`, atau middleware kustom `IsAdmin`). User yang belum login diarahkan ke `/login`.
- Tampilkan pesan error saat login gagal; validasi form login (email required|email, password required).

### 3.2 CRUD (Create, Read, Update, Delete)
Minimal kelola data berikut, masing-masing dengan halaman **index (tabel + pagination + pencarian sederhana), create, edit, delete (dengan konfirmasi)**:

| Modul | Field yang disarankan |
|---|---|
| **Artikel / Berita** | judul, slug, isi, gambar (upload), status (draft/publish), tanggal publish |
| **Profil Perusahaan** | nama perusahaan, tagline, deskripsi, visi, misi, alamat, telepon, email, logo (upload), sosial media |
| **Produk / Layanan** | nama, slug, deskripsi, harga (opsional), gambar (upload), status |
| **Galeri** (atau data lain sesuai studi kasus, mis. Tim/Testimoni/Klien) | judul, keterangan, gambar (upload) |

Catatan:
- **Profil Perusahaan** boleh berupa satu record yang diedit (halaman edit tunggal) namun tetap memenuhi Create/Read/Update/Delete sesuai kebutuhan.
- Halaman publik (home, tentang, produk, artikel, galeri, kontak) harus membaca data dari database.

### 3.3 Report PDF
- Buat halaman laporan dari **salah satu** modul CRUD (rekomendasi: **Produk** atau **Artikel**).
- Export ke PDF menggunakan **barryvdh/laravel-dompdf** (`composer require barryvdh/laravel-dompdf`).
- Isi laporan: kop/judul laporan, nama perusahaan, tanggal cetak, tabel data, dan nomor urut. Sediakan tombol **"Cetak PDF"** di halaman index modul terkait.

### 3.4 Dashboard Admin
- Route `/admin/dashboard` (setelah login).
- Tampilkan **kartu ringkasan jumlah data** (jumlah artikel, produk, galeri, dsb.).
- Tampilkan **menu pengelolaan sistem** (sidebar/navbar): Dashboard, Profil Perusahaan, Artikel, Produk, Galeri, Laporan PDF, Logout.
- Tampilkan nama admin yang sedang login.

### 3.5 Validasi Form
- **Semua form input** (login, create, update tiap modul) **wajib** memakai validasi Laravel (disarankan Form Request).
- Tampilkan pesan error per field di Blade (`@error`) dan pertahankan input lama (`old()`).
- Validasi upload: `image|mimes:jpg,jpeg,png,webp|max:2048`.

### 3.6 Upload File/Gambar
- Terapkan minimal pada **Artikel, Produk, dan Galeri** (+ logo di Profil Perusahaan).
- Simpan di `storage/app/public/...` dan jalankan `php artisan storage:link`.
- Saat **update**, hapus gambar lama; saat **delete** data, hapus file gambarnya.
- Tampilkan preview gambar di halaman index/edit.

---

## 4. STRUKTUR TEKNIS YANG DIHARAPKAN

```
app/
 ├─ Http/
 │   ├─ Controllers/
 │   │   ├─ AuthController.php
 │   │   ├─ Admin/ (DashboardController, CompanyProfileController,
 │   │   │          ArticleController, ProductController,
 │   │   │          GalleryController, ReportController)
 │   │   └─ (Controller halaman publik: HomeController, dst.)
 │   ├─ Middleware/ (opsional: IsAdmin)
 │   └─ Requests/ (Form Request tiap modul)
 └─ Models/ (User, CompanyProfile, Article, Product, Gallery)
database/
 ├─ migrations/
 └─ seeders/ (AdminSeeder, data contoh/dummy tiap modul)
resources/views/
 ├─ layouts/ (public.blade.php, admin.blade.php)
 ├─ auth/login.blade.php
 ├─ admin/ (dashboard, company-profile, articles, products, galleries, reports)
 └─ (view publik)
routes/web.php
```

Routing:
- Publik: `/`, `/tentang`, `/produk`, `/artikel`, `/artikel/{slug}`, `/galeri`, `/kontak`
- Auth: `GET /login`, `POST /login`, `POST /logout`
- Admin: `Route::middleware('auth')->prefix('admin')->name('admin.')->group(...)` berisi dashboard, resource controller tiap modul, dan route report PDF.

UI admin: gunakan **Bootstrap 5** atau **Tailwind via CDN/Vite** agar tampilan rapi dan responsif (sidebar + konten).

---

## 5. FASE PENGERJAAN (KERJAKAN BERURUTAN)

**Fase 1 — Persiapan:** analisis struktur project yang ada, cek versi PHP/Composer, setup `.env`, database, dan install dependency (`laravel-dompdf`).

**Fase 2 — Database:** migration + model + relasi + seeder (admin + data dummy sesuai studi kasus saya).

**Fase 3 — Authentication manual:** login/logout, session, hash, middleware proteksi.

**Fase 4 — Layout & Dashboard admin.**

**Fase 5 — CRUD semua modul** (lengkap dengan validasi + upload gambar).

**Fase 6 — Integrasi halaman publik** agar membaca data dari database.

**Fase 7 — Report PDF** (DomPDF) dari satu modul.

**Fase 8 — Pengujian:** jalankan aplikasi (`php artisan serve`), uji seluruh alur di browser (Login → Dashboard → Tambah → Ubah → Hapus → Upload → Cetak PDF → Logout), perbaiki bug, dan buat **Walkthrough/Artifact** hasil uji.

**Fase 9 — Dokumentasi & ekspor:** buat `README.md` (cara instalasi, akun admin, daftar fitur), ekspor database ke **`database/nama_project.sql`** (`mysqldump`) atau siapkan instruksinya.

Setelah tiap fase, berikan ringkasan singkat: file yang dibuat/diubah dan cara mengujinya.

---

## 6. CHECKLIST KELENGKAPAN (HARUS TERPENUHI SEBELUM SELESAI)

- [ ] Login & Logout manual (tanpa Breeze/UI/Jetstream/Fortify/package auth)
- [ ] Autentikasi memakai Session Laravel
- [ ] Password tersimpan dalam bentuk Hash
- [ ] Halaman admin dilindungi Middleware
- [ ] CRUD Artikel/Berita
- [ ] CRUD/Edit Profil Perusahaan
- [ ] CRUD Produk/Layanan
- [ ] CRUD Galeri (atau data lain sesuai studi kasus)
- [ ] Report PDF dengan DomPDF + tombol cetak
- [ ] Dashboard menampilkan ringkasan jumlah data + menu pengelolaan
- [ ] Semua form memakai validasi Laravel
- [ ] Upload gambar berfungsi (Artikel, Produk, Galeri)
- [ ] Halaman publik membaca data dari database
- [ ] File `.sql` database tersedia
- [ ] `README.md` & `.env.example` tersedia

---

## 7. PERSIAPAN PENGUMPULAN (BANTU SAYA)

Setelah aplikasi selesai, bantu saya menyiapkan:

1. **Source code** siap upload (`.gitignore` benar: `vendor/`, `node_modules/`, `.env` tidak ikut).
2. **File database `.sql`**.
3. **Panduan GitHub:** perintah `git init`, `git add .`, `git commit`, membuat repo **Public**, `git remote add origin`, dan `git push`.
4. **Skenario video screen recording** (urutan demo): Login → Dashboard → Tambah Data → Ubah Data → Hapus Data → Upload File/Gambar → Cetak Report PDF → Logout. Buatkan naskah/langkah singkat agar tidak ada yang terlewat.
5. **Lembar Identitas Pengumpulan** (format Word/PDF) dengan template di bawah, terisi data dari Bagian 0, dan link dikosongkan untuk saya isi.

### Template Lembar Identitas

```
PROJECT REKAYASA WEB

Nama: ........................................
NIM: ........................................
Kelas: ........................................
Judul Project: ........................................

Link GitHub:
https://github.com/......

Link Google Drive (Video Demo):
https://drive.google.com/......

Link Hosting Wasmer (Bonus):
https://......
contoh: https://03sife001-app.wasmer.app/
```

Catatan penting pengumpulan:
- Link GitHub & Google Drive **wajib dapat diakses dosen** (repo Public; Drive diatur "Anyone with the link").
- Pastikan NIM, Nama, dan Kelas tercantum.
- Jika link tidak bisa diakses saat penilaian, tugas dianggap **tidak mengumpulkan**.

---

## 8. BONUS (OPSIONAL) — DEPLOY KE WASMER

Jika saya meminta bonus, bantu:

1. Pastikan repo GitHub **Public** dan source code lengkap.
2. Siapkan project agar kompatibel dengan **Wasmer Edge** (deploy via repository GitHub): cek dokumentasi Wasmer terbaru untuk Laravel, siapkan konfigurasi yang diperlukan (mis. `app.yaml`/`wasmer.toml` bila dibutuhkan), konfigurasi `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`), dan pertimbangkan **SQLite** atau database eksternal agar data tetap berjalan online.
3. Pastikan migration + seeder berjalan di environment deploy, dan upload gambar/`storage:link` berfungsi (beri tahu keterbatasan penyimpanan jika ada).
4. Berikan langkah deploy via dashboard Wasmer (login dengan GitHub → import repo → deploy), lalu verifikasi link publik (format `https://namaproject-app.wasmer.app/`).

---

## 9. FORMAT RESPON YANG SAYA INGINKAN

- Gunakan **bahasa Indonesia**.
- Mulai dengan **Implementation Plan** (daftar tugas per fase + asumsi), lalu minta persetujuan saya.
- Jika ada informasi studi kasus yang kurang (nama usaha, produk, dll.), **gunakan data dummy yang realistis** dan beri tahu saya, jangan berhenti hanya untuk bertanya.
- Di akhir, berikan **ringkasan**: fitur selesai, akun login admin, cara menjalankan, dan hal yang masih perlu saya lakukan manual (upload GitHub, rekam video, isi lembar identitas).

**Mulai sekarang dengan menganalisis workspace dan membuat Implementation Plan.**
