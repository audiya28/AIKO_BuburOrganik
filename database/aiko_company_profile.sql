-- Dump Database Company Profile AIKO (SQLite)
-- Tanggal Ekspor: 2026-12-04 15:50:28
PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;

DROP TABLE IF EXISTS "articles";
CREATE TABLE "articles" ("id" integer primary key autoincrement not null, "user_id" integer, "judul" varchar not null, "slug" varchar not null, "isi" text not null, "gambar" varchar, "status" varchar not null default 'draft', "tanggal_publish" date, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete set null);
INSERT INTO "articles" ("id", "user_id", "judul", "slug", "isi", "gambar", "status", "tanggal_publish", "created_at", "updated_at") VALUES (1, 1, 'Panduan Memulai MPASI Pertama di Usia 6 Bulan', 'panduan-memulai-mpasi-pertama-di-usia-6-bulan', 'Memasuki usia 6 bulan, ASI saja mulai tidak mencukupi seluruh kebutuhan energi dan zat gizi mikro si kecil. Pada tahap ini, orang tua dapat mulai mengenalkan Makanan Pendamping ASI (MPASI) dengan tekstur halus dan porsi bertahap.

Pastikan bahan pangan yang dipilih segar, bebas pengawet, dan sesuai kemampuan mengunyah bayi. Bubur Organik Aiko menghadirkan varian bubur saring berbahan alami yang membantu orang tua menyiapkan menu awal MPASI secara praktis dan higienis.', 'bubur-organik.png', 'publish', '2026-11-22 00:00:00', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "articles" ("id", "user_id", "judul", "slug", "isi", "gambar", "status", "tanggal_publish", "created_at", "updated_at") VALUES (2, 1, 'Mengenal Tekstur Tim Organik untuk Bayi Usia 9 Bulan ke Atas', 'mengenal-tekstur-tim-organik-untuk-bayi-usia-9-bulan', 'Saat bayi menginjak usia 9 bulan, kemampuan oromotor dan refleks mengunyahnya semakin berkembang. Menu dengan tekstur lebih padat seperti tim lunak atau cincang halus sangat dianjurkan untuk melatih keterampilan makan si kecil.

Kombinasi karbohidrat, protein hewani, serta sayuran organik dalam satu porsi tim membantu memenuhi kebutuhan nutrisi harian bayi agar tumbuh kembangnya tetap optimal.', 'tim-organik.png', 'publish', '2026-11-27 00:00:00', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "articles" ("id", "user_id", "judul", "slug", "isi", "gambar", "status", "tanggal_publish", "created_at", "updated_at") VALUES (3, 1, 'Manfaat Labu Parang dan Ubi Ungu dalam Menu Pure Bayi', 'manfaat-labu-parang-dan-ubi-ungu-dalam-menu-pure-bayi', 'Labu parang dan ubi ungu dikenal kaya akan beta-karoten, serat alami, serta rasa manis lembut yang disukai bayi tanpa tambahan gula. Kedua bahan ini cocok dijadikan menu pure maupun selingan sehat.

Dengan pengolahan higienis tanpa pewarna dan pemanis buatan, nutrisi alami dari sayuran dan umbi tetap terjaga untuk mendukung daya tahan tubuh si kecil.', 'pure-labu.jpg', 'publish', '2026-11-30 00:00:00', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "articles" ("id", "user_id", "judul", "slug", "isi", "gambar", "status", "tanggal_publish", "created_at", "updated_at") VALUES (4, 1, 'Tips Menjaga Kebersihan Peralatan Makan MPASI di Rumah', 'tips-menjaga-kebersihan-peralatan-makan-mpasi-di-rumah', 'Kebersihan alat makan sangat menentukan keamanan pangan bagi bayi yang sistem pencernaannya masih sensitif. Biasakan mencuci tangan dengan sabun sebelum menyiapkan makanan dan mensterilkan mangkuk serta sendok bayi secara berkala.

Artikel ini masih berupa draf internal tim edukasi Aiko sebelum diterbitkan pada buletin bulanan orang tua.', 'layanan-mpasi.jpg', 'draft', NULL, '2026-12-02 15:57:00', '2026-12-02 15:57:00');

DROP TABLE IF EXISTS "cache";
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

DROP TABLE IF EXISTS "cache_locks";
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

DROP TABLE IF EXISTS "company_profiles";
CREATE TABLE "company_profiles" ("id" integer primary key autoincrement not null, "nama_perusahaan" varchar not null, "tagline" varchar, "deskripsi" text, "visi" text, "misi" text, "alamat" text, "telepon" varchar, "email" varchar, "logo" varchar, "instagram" varchar, "whatsapp" varchar, "facebook" varchar, "created_at" datetime, "updated_at" datetime);
INSERT INTO "company_profiles" ("id", "nama_perusahaan", "tagline", "deskripsi", "visi", "misi", "alamat", "telepon", "email", "logo", "instagram", "whatsapp", "facebook", "created_at", "updated_at") VALUES (1, 'Bubur Organik Aiko', 'Kebaikan Alami, Tumbuh Bersama Si Kecil.', 'Bubur Organik Aiko merupakan usaha di bidang pangan yang berfokus pada produk bubur untuk bayi dan anak. Aiko hadir untuk memperkenalkan pilihan makanan yang praktis bagi orang tua, dengan informasi produk dan komposisi yang jelas.', 'Menjadi produk bubur organik pilihan orang tua dalam menyediakan makanan pendamping ASI yang praktis dan berkualitas untuk mendukung tumbuh kembang bayi secara optimal.', 'Menyediakan produk bubur dengan bahan pangan berkualitas untuk mendukung kebutuhan MPASI bayi.
Menghadirkan variasi menu bubur agar orang tua memiliki pilihan makanan yang beragam sesuai tahap usia bayi.
Menjaga kebersihan, keamanan pangan, dan kualitas dalam proses pengolahan serta penyajian informasi produk.
Memberikan informasi yang jelas mengenai komposisi, cara penyajian, dan kesesuaian usia produk kepada orang tua.
Membantu orang tua menyiapkan MPASI secara praktis sebagai bagian dari pola makan bayi yang seimbang.', 'Jl. Melati Organik No. 28, Pamulang, Kota Tangerang Selatan, Banten 15417', '0812-3456-7890', 'halo@buburorganikaiko.id', 'home.png', 'https://instagram.com/buburorganikaiko', 'https://wa.me/6281234567890', NULL, '2026-12-02 15:57:00', '2026-12-02 15:57:00');

DROP TABLE IF EXISTS "failed_jobs";
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" text not null, "queue" text not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

DROP TABLE IF EXISTS "galleries";
CREATE TABLE "galleries" ("id" integer primary key autoincrement not null, "judul" varchar not null, "keterangan" text, "gambar" varchar not null, "created_at" datetime, "updated_at" datetime);
INSERT INTO "galleries" ("id", "judul", "keterangan", "gambar", "created_at", "updated_at") VALUES (1, 'Dapur Produksi Higienis Aiko', 'Proses pengolahan bubur organik dilakukan setiap pagi dengan bahan segar pilihan.', 'aiko.home.jpeg', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "galleries" ("id", "judul", "keterangan", "gambar", "created_at", "updated_at") VALUES (2, 'Menu Bubur Organik 6 Bulan+', 'Sajian bubur organik lembut untuk tahap awal pengenalan MPASI.', 'bubur-organik.png', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "galleries" ("id", "judul", "keterangan", "gambar", "created_at", "updated_at") VALUES (3, 'Varian Tim Organik Bergizi', 'Kombinasi protein, sayuran segar, dan karbohidrat untuk bayi 9 bulan ke atas.', 'tim-organik.png', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "galleries" ("id", "judul", "keterangan", "gambar", "created_at", "updated_at") VALUES (4, 'Layanan Informasi Produk Aiko', 'Transparansi komposisi bahan dan petunjuk usia pada setiap produk Aiko.', 'layanan-produk.jpg', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "galleries" ("id", "judul", "keterangan", "gambar", "created_at", "updated_at") VALUES (5, 'Panduan Penyajian Praktis', 'Langkah penyajian higienis agar kualitas dan kehangatan MPASI tetap terjaga.', 'layanan-penyajian.jpg', '2026-12-02 15:57:00', '2026-12-02 15:57:00');
INSERT INTO "galleries" ("id", "judul", "keterangan", "gambar", "created_at", "updated_at") VALUES (6, 'Edukasi MPASI Seimbang', 'Mendampingi orang tua memahami tekstur dan gizi seimbang bagi si kecil.', 'layanan-mpasi.jpg', '2026-12-02 15:57:00', '2026-12-02 15:57:00');

DROP TABLE IF EXISTS "job_batches";
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

DROP TABLE IF EXISTS "jobs";
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

DROP TABLE IF EXISTS "migrations";
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (4, '2026_10_09_080431_create_products_table', 2);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (5, '2026_12_02_000001_add_role_to_users_table', 3);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (6, '2026_12_02_000002_add_slug_to_products_table', 3);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (7, '2026_12_02_000003_create_company_profiles_table', 3);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (8, '2026_12_02_000004_create_articles_table', 3);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (9, '2026_12_02_000005_create_galleries_table', 3);

DROP TABLE IF EXISTS "password_reset_tokens";
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

DROP TABLE IF EXISTS "products";
CREATE TABLE "products" ("id" integer primary key autoincrement not null, "nama_produk" varchar not null, "deskripsi" text not null, "kategori" varchar not null, "harga" numeric not null, "gambar" varchar not null, "komposisi" varchar not null, "usia_bayi" varchar not null, "status" varchar not null default 'Tersedia', "created_at" datetime, "updated_at" datetime, "slug" varchar);
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (31, 'Bubur Organik', 'Bubur organik untuk pilihan menu MPASI.', 'Bubur', 5000, 'bubur-organik.png', 'Terbuat dari bahan organik yang berkualitas dan mengandung protein serta vitamin yang cukup bagi si kecil.', '6 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'bubur-organik');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (32, 'Tim Organik', 'Olahan tim untuk variasi menu MPASI.', 'Tim', 6000, 'tim-organik.png', 'Terbuat dari bahan organik yang berkualitas dan mengandung protein serta vitamin yang cukup bagi si kecil.', '9 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'tim-organik');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (33, 'Cream Soup', 'Sup bertekstur lembut untuk variasi menu.', 'Sup', 5000, 'cream-sup.jpg', 'Terbuat dari ayam dan jagung.', '9 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'cream-soup');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (34, 'Mashed Potato', 'Olahan kentang dengan tekstur lembut.', 'Kentang', 5000, 'mushpotato.jpg', 'Terbuat dari kentang dan bahan lainnya.', '9 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'mashed-potato');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (35, 'Pure Labu', 'Pure labu dengan tekstur lembut.', 'Pure', 5000, 'pure-labu.jpg', 'Terbuat dari labu parang murni.', '9 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'pure-labu');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (36, 'Pure Ubi', 'Pure ubi sebagai variasi menu.', 'Pure', 5000, 'pure-ubi.jpg', 'Terbuat dari ubi ungu murni.', '9 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'pure-ubi');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (37, 'Sumsum Buah Naga', 'Olahan sumsum dengan variasi buah naga.', 'Sumsum', 7000, 'sumsum-buah naga.jpg', 'Terbuat dari tepung beras serta kombinasi buah naga.', '9 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'sumsum-buah-naga');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (38, 'Sumsum Mangga', 'Olahan sumsum dengan variasi mangga.', 'Sumsum', 7000, 'sumsum-mangga.jpg', 'Terbuat dari tepung beras serta kombinasi buah mangga.', '9 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'sumsum-mangga');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (39, 'Sayur Sop', 'Olahan sayur sop sebagai variasi menu.', 'Sayur', 7000, 'sayur-sop.jpg', 'Terbuat dari sayur-sayuran segar serta telur puyuh dan tambahan dada ayam.', '1 tahun+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'sayur-sop');
INSERT INTO "products" ("id", "nama_produk", "deskripsi", "kategori", "harga", "gambar", "komposisi", "usia_bayi", "status", "created_at", "updated_at", "slug") VALUES (40, 'Aneka Puding', 'Pilihan puding dengan variasi rasa.', 'Puding', 3000, 'aneka-puding.jpg', 'Terbuat dari susu dan kombinasi buah.', '8 bulan+', 'Tersedia', '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'aneka-puding');

DROP TABLE IF EXISTS "sessions";
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

DROP TABLE IF EXISTS "users";
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "role" varchar not null default 'admin');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at", "role") VALUES (1, 'Administrator Aiko', 'admin@example.com', NULL, '$2y$12$DjMwqavvtp4/83wt8gu2CelislBotJ1Hm5dFj/MSiv9D71n1l2iem', NULL, '2026-12-02 15:57:00', '2026-12-02 15:57:00', 'admin');

COMMIT;
PRAGMA foreign_keys=ON;
