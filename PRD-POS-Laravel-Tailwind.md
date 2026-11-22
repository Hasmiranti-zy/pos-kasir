# PRD: Aplikasi POS Sederhana (Laravel + Tailwind CSS)

| Item | Keterangan |
|------|------------|
| **Nama Produk** | Warung POS (nama bisa diganti) |
| **Tujuan Dokumen** | Bahan ajar praktikum di LAB Cloud Computing |
| **Versi** | 1.0 |
| **Tech Stack** | Laravel 11/12, Tailwind CSS, Blade, Alpine.js, SQLite/MySQL |
| **Estimasi Durasi** | 1 pertemuan (± 3–4 jam praktik) |

---

## 1. Ringkasan Produk

Aplikasi **Point of Sale (POS)** web sederhana untuk toko/warung kecil. Aplikasi memiliki **landing page** publik, **halaman login**, **dashboard** ringkasan penjualan, dan **halaman kasir** untuk membuat order. Seluruh data awal berupa **data dummy** yang dibuat melalui **Seeder**, sehingga mahasiswa tidak perlu menginput data manual.

Aplikasi ini sengaja dibuat **minimalis** agar mahasiswa fokus mempelajari alur dasar Laravel (routing, controller, model, migration, seeder, Blade) dan styling dengan Tailwind CSS, serta siap untuk di-*deploy* ke lingkungan cloud pada sesi lanjutan.

---

## 2. Tujuan

### 2.1 Tujuan Produk
- Menyediakan aplikasi POS dasar yang bisa langsung dijalankan dengan data dummy.
- Menampilkan alur order sederhana: pilih produk → keranjang → bayar → tersimpan.

### 2.2 Tujuan Pembelajaran (Learning Objectives)
Setelah praktikum, mahasiswa mampu:
1. Membuat project Laravel dan mengonfigurasi Tailwind CSS (via Vite).
2. Membuat **migration**, **model**, dan **relasi** Eloquent.
3. Membuat **seeder** dan **factory** untuk data dummy.
4. Membuat **route**, **controller**, dan **Blade view** (CRUD ringan + order).
5. Menggunakan **autentikasi bawaan** (Laravel Breeze).
6. Mendesain UI responsif dengan **Tailwind CSS**.
7. *(Opsional)* Menjalankan aplikasi dengan Docker / deploy ke server cloud.

---

## 3. Target Pengguna

| Peran | Deskripsi | Akses |
|-------|-----------|-------|
| **Pengunjung** | Orang yang membuka website tanpa login | Landing page |
| **Admin** | Pemilik toko | Dashboard, daftar produk, riwayat order, kasir |
| **Kasir** | Petugas yang melayani pembeli | Dashboard, kasir, riwayat order |

> **Catatan penyederhanaan:** untuk bahan ajar, perbedaan Admin vs Kasir cukup berupa kolom `role` di tabel `users`. Pembatasan akses berbasis role bersifat **opsional** (bonus).

---

## 4. Ruang Lingkup (Scope)

### 4.1 In Scope (Wajib)
- Landing page publik.
- Login & logout (Laravel Breeze).
- Dashboard ringkasan.
- Daftar produk (read-only, dari seeder).
- Halaman kasir/order (keranjang + checkout).
- Riwayat order & detail order.
- Seeder data dummy (user, kategori, produk, order).

### 4.2 Out of Scope
- Integrasi payment gateway.
- Cetak struk / printer thermal.
- Manajemen stok kompleks, diskon, pajak, dan laporan lanjutan.
- Multi-cabang / multi-toko.
- Registrasi publik (akun dibuat via seeder).

### 4.3 Bonus (Jika Waktu Tersisa)
- CRUD produk (tambah/ubah/hapus).
- Pembatasan akses berdasarkan role.
- Pengurangan stok otomatis saat checkout.
- Grafik penjualan sederhana (Chart.js).
- Deploy dengan Docker / VPS / layanan cloud.

---

## 5. Fitur & Kebutuhan Fungsional

### F1 — Landing Page (`/`)
**Deskripsi:** Halaman publik pengenalan aplikasi.

| ID | Kebutuhan |
|----|-----------|
| F1.1 | Menampilkan **navbar** (logo, menu, tombol *Login*). |
| F1.2 | Menampilkan **hero section** (judul, deskripsi singkat, tombol *Masuk ke Aplikasi*). |
| F1.3 | Menampilkan **section fitur** (3–4 kartu: Kasir Cepat, Laporan Harian, Kelola Produk, Mudah Digunakan). |
| F1.4 | Menampilkan **produk unggulan** (4–6 produk dari database). |
| F1.5 | Menampilkan **footer** sederhana. |
| F1.6 | Tampilan **responsif** (mobile, tablet, desktop). |

### F2 — Autentikasi (`/login`, `/logout`)
| ID | Kebutuhan |
|----|-----------|
| F2.1 | Pengguna dapat login dengan email & password. |
| F2.2 | Setelah login berhasil, diarahkan ke `/dashboard`. |
| F2.3 | Pengguna dapat logout. |
| F2.4 | Halaman `/dashboard`, `/kasir`, `/produk`, `/orders` hanya dapat diakses setelah login. |

**Akun dummy:**

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@pos.test` | `password` |
| Kasir | `kasir@pos.test` | `password` |

### F3 — Dashboard (`/dashboard`)
| ID | Kebutuhan |
|----|-----------|
| F3.1 | Kartu statistik: **Total Produk**, **Total Order Hari Ini**, **Pendapatan Hari Ini**, **Total Pendapatan**. |
| F3.2 | Tabel **5 order terbaru** (kode order, kasir, total, waktu). |
| F3.3 | Daftar **produk terlaris** (Top 5, berdasarkan jumlah terjual). |
| F3.4 | Tombol pintasan **“Buat Order Baru”** menuju halaman kasir. |

### F4 — Daftar Produk (`/produk`)
| ID | Kebutuhan |
|----|-----------|
| F4.1 | Menampilkan produk dalam tabel/grid: nama, kategori, harga, stok. |
| F4.2 | Terdapat **filter kategori** dan **pencarian nama**. |
| F4.3 | *(Bonus)* Tambah, ubah, hapus produk. |

### F5 — Kasir / Buat Order (`/kasir`)
| ID | Kebutuhan |
|----|-----------|
| F5.1 | Menampilkan **grid produk** (nama, harga) yang dapat diklik untuk ditambahkan ke keranjang. |
| F5.2 | Terdapat **filter kategori** dan **pencarian** produk. |
| F5.3 | **Keranjang** menampilkan item, qty (+/−), subtotal, dan tombol hapus item. |
| F5.4 | Menghitung **total harga** otomatis. |
| F5.5 | Input **uang dibayar**; sistem menghitung **kembalian**. |
| F5.6 | Tombol **Bayar** menyimpan order & detail item ke database. |
| F5.7 | Validasi: keranjang tidak boleh kosong; uang dibayar ≥ total. |
| F5.8 | Setelah sukses, tampilkan pesan sukses & arahkan ke detail order. |

> **Saran implementasi:** keranjang dikelola di sisi client dengan **Alpine.js** (sudah termasuk di Laravel Breeze), lalu dikirim ke server saat checkout (POST).

### F6 — Riwayat Order (`/orders`, `/orders/{id}`)
| ID | Kebutuhan |
|----|-----------|
| F6.1 | Menampilkan daftar order (kode, tanggal, kasir, total) dengan **pagination**. |
| F6.2 | Halaman **detail order**: daftar item, qty, harga, subtotal, total, dibayar, kembalian. |
| F6.3 | Tombol **Print** sederhana (`window.print()`) pada detail order. |

---

## 6. Alur Pengguna (User Flow)

```
Pengunjung → Landing Page → [Login] → Dashboard
                                         │
                       ┌─────────────────┼─────────────────┐
                       ▼                 ▼                 ▼
                  Daftar Produk       Kasir            Riwayat Order
                                         │
                                Pilih produk → Keranjang
                                         │
                                  Input uang bayar
                                         │
                                   [Bayar] → Simpan
                                         │
                                  Detail Order (Struk)
```

---

## 7. Desain Basis Data

### 7.1 ERD (Ringkas)

```
users (1) ──────< orders (1) ──────< order_items >────── (1) products >────── (1) categories
```

### 7.2 Struktur Tabel

**`users`** (bawaan Laravel + tambahan `role`)

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint (PK) | |
| name | string | |
| email | string (unique) | |
| password | string | hash |
| role | string | `admin` / `kasir` (default `kasir`) |
| timestamps | | |

**`categories`**

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint (PK) | |
| name | string | contoh: Makanan, Minuman |
| timestamps | | |

**`products`**

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint (PK) | |
| category_id | FK → categories | |
| name | string | |
| price | unsigned integer | dalam Rupiah |
| stock | unsigned integer | |
| description | text (nullable) | |
| is_featured | boolean | tampil di landing page |
| timestamps | | |

**`orders`**

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint (PK) | |
| order_code | string (unique) | contoh: `INV-20250101-0001` |
| user_id | FK → users | kasir yang melayani |
| total | unsigned integer | |
| paid | unsigned integer | uang dibayar |
| change | unsigned integer | kembalian |
| timestamps | | |

**`order_items`**

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint (PK) | |
| order_id | FK → orders | cascade on delete |
| product_id | FK → products | |
| quantity | unsigned integer | |
| price | unsigned integer | harga saat transaksi |
| subtotal | unsigned integer | |
| timestamps | | |

### 7.3 Relasi Eloquent

| Model | Relasi |
|-------|--------|
| `Category` | `hasMany(Product)` |
| `Product` | `belongsTo(Category)`, `hasMany(OrderItem)` |
| `Order` | `belongsTo(User)`, `hasMany(OrderItem)` |
| `OrderItem` | `belongsTo(Order)`, `belongsTo(Product)` |
| `User` | `hasMany(Order)` |

---

## 8. Data Dummy (Seeder)

### 8.1 Daftar Seeder

| Seeder | Isi |
|--------|-----|
| `UserSeeder` | 2 akun: Admin & Kasir |
| `CategorySeeder` | 4 kategori |
| `ProductSeeder` | ± 12–16 produk |
| `OrderSeeder` | ± 10–15 order dummy (beberapa di hari ini, sisanya 7 hari terakhir) |
| `DatabaseSeeder` | Memanggil seluruh seeder di atas secara berurutan |

> **Urutan pemanggilan penting:** User → Category → Product → Order (karena ada foreign key).

### 8.2 Contoh Data Kategori & Produk

| Kategori | Produk (Harga) |
|----------|----------------|
| **Makanan** | Nasi Goreng (Rp 15.000), Mie Ayam (Rp 13.000), Ayam Geprek (Rp 17.000), Nasi Ayam Bakar (Rp 20.000) |
| **Minuman** | Es Teh Manis (Rp 4.000), Es Jeruk (Rp 6.000), Kopi Hitam (Rp 7.000), Es Kopi Susu (Rp 12.000) |
| **Snack** | Kentang Goreng (Rp 10.000), Pisang Goreng (Rp 8.000), Roti Bakar (Rp 11.000) |
| **Lainnya** | Air Mineral (Rp 3.000), Kerupuk (Rp 2.000) |

### 8.3 Logika `OrderSeeder`
1. Ambil user kasir.
2. Ulangi 10–15 kali:
   - Buat order dengan tanggal acak (0–6 hari terakhir).
   - Pilih 1–4 produk acak, qty acak 1–3.
   - Hitung `subtotal`, `total`, set `paid` = total dibulatkan ke atas (kelipatan Rp 5.000/10.000), hitung `change`.
   - Simpan `order_items`.

---

## 9. Daftar Route

| Method | URL | Controller@Method | Akses | Deskripsi |
|--------|-----|-------------------|-------|-----------|
| GET | `/` | `LandingController@index` | Publik | Landing page |
| GET | `/login` | Breeze | Publik | Form login |
| POST | `/login` | Breeze | Publik | Proses login |
| POST | `/logout` | Breeze | Auth | Logout |
| GET | `/dashboard` | `DashboardController@index` | Auth | Dashboard |
| GET | `/produk` | `ProductController@index` | Auth | Daftar produk |
| GET | `/kasir` | `KasirController@index` | Auth | Halaman kasir |
| POST | `/kasir` | `KasirController@store` | Auth | Simpan order |
| GET | `/orders` | `OrderController@index` | Auth | Riwayat order |
| GET | `/orders/{order}` | `OrderController@show` | Auth | Detail order |

---

## 10. Kebutuhan Non-Fungsional

| Aspek | Kebutuhan |
|-------|-----------|
| **Kemudahan setup** | Cukup `composer install`, `npm install`, `php artisan migrate --seed`, `npm run dev`, `php artisan serve`. |
| **Responsif** | UI nyaman di layar ≥ 360px. |
| **Keamanan dasar** | Password di-hash, proteksi CSRF, validasi input di server. |
| **Performa** | Halaman utama termuat < 2 detik di lingkungan lokal. |
| **Keterbacaan kode** | Struktur folder standar Laravel, penamaan konsisten, dilengkapi komentar singkat. |
| **Portabilitas** | Menggunakan SQLite sebagai default agar tidak perlu instal database server. |

---

## 11. Panduan Antarmuka (UI/UX)

### 11.1 Prinsip Desain
- Bersih, modern, dan mudah dibaca.
- Warna utama: **Indigo/Emerald** (bebas, cukup konsisten).
- Komponen: card, tabel, tombol, badge dengan utility class Tailwind.
- Font: default Tailwind (`font-sans`) atau Google Font “Inter”.

### 11.2 Wireframe Landing Page

```
┌──────────────────────────────────────────────┐
│ [Logo]  Beranda  Fitur  Produk      [Login]  │
├──────────────────────────────────────────────┤
│                                              │
│     Kelola Penjualan Lebih Mudah             │
│     Aplikasi kasir sederhana untuk toko Anda │
│            [ Masuk ke Aplikasi ]             │
│                                              │
├──────────────────────────────────────────────┤
│  [Kasir Cepat] [Laporan] [Produk] [Mudah]    │
├──────────────────────────────────────────────┤
│  Produk Unggulan                             │
│  [Card] [Card] [Card] [Card]                 │
├──────────────────────────────────────────────┤
│  © 2025 Warung POS                           │
└──────────────────────────────────────────────┘
```

### 11.3 Wireframe Dashboard

```
┌──────────┬───────────────────────────────────┐
│ Sidebar  │  Dashboard                        │
│          │ ┌──────┐┌──────┐┌──────┐┌──────┐  │
│ Dashboard│ │Produk││Order ││Pend. ││Total │  │
│ Kasir    │ │  13  ││ Hari ││ Hari ││ Pend.│  │
│ Produk   │ └──────┘└──────┘└──────┘└──────┘  │
│ Order    │ Order Terbaru        Produk Terlaris│
│          │ [ tabel ]            [ list top 5 ]│
│ [Logout] │                                    │
└──────────┴───────────────────────────────────┘
```

### 11.4 Wireframe Kasir

```
┌──────────────────────────────┬───────────────┐
│ [Cari produk...] [Kategori ▾]│  Keranjang    │
│ ┌─────┐ ┌─────┐ ┌─────┐      │  Nasi Goreng  │
│ │Nasi │ │Mie  │ │Es   │      │  - 2 +  30rb  │
│ │Gor. │ │Ayam │ │Teh  │      │  Es Teh       │
│ │15rb │ │13rb │ │ 4rb │      │  - 1 +   4rb  │
│ └─────┘ └─────┘ └─────┘      │  ───────────  │
│ ┌─────┐ ┌─────┐ ┌─────┐      │  Total  34rb  │
│ │ ... │ │ ... │ │ ... │      │  Bayar [____] │
│ └─────┘ └─────┘ └─────┘      │  Kembali  ... │
│                              │  [   BAYAR   ]│
└──────────────────────────────┴───────────────┘
```

---

## 12. Struktur Folder (Yang Perlu Dibuat/Diubah)

```
app/
├── Http/Controllers/
│   ├── LandingController.php
│   ├── DashboardController.php
│   ├── ProductController.php
│   ├── KasirController.php
│   └── OrderController.php
└── Models/
    ├── User.php
    ├── Category.php
    ├── Product.php
    ├── Order.php
    └── OrderItem.php

database/
├── migrations/
│   ├── xxxx_create_categories_table.php
│   ├── xxxx_create_products_table.php
│   ├── xxxx_create_orders_table.php
│   ├── xxxx_create_order_items_table.php
│   └── xxxx_add_role_to_users_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── UserSeeder.php
    ├── CategorySeeder.php
    ├── ProductSeeder.php
    └── OrderSeeder.php

resources/views/
├── layouts/
│   ├── app.blade.php          (layout dashboard + sidebar)
│   └── guest.blade.php
├── landing.blade.php
├── dashboard.blade.php
├── products/index.blade.php
├── kasir/index.blade.php
└── orders/
    ├── index.blade.php
    └── show.blade.php

routes/web.php
```

---

## 13. Kriteria Penerimaan (Acceptance Criteria)

- [ ] `php artisan migrate:fresh --seed` berjalan tanpa error.
- [ ] Landing page tampil dengan hero, fitur, dan produk unggulan dari database.
- [ ] Login berhasil dengan akun dummy; halaman terproteksi tidak bisa diakses tanpa login.
- [ ] Dashboard menampilkan statistik & order terbaru yang sesuai data seeder.
- [ ] Halaman produk menampilkan seluruh produk beserta filter/pencarian.
- [ ] Di halaman kasir, produk dapat ditambah ke keranjang, qty dapat diubah, total & kembalian terhitung benar.
- [ ] Checkout menyimpan data ke tabel `orders` dan `order_items`.
- [ ] Order baru muncul di riwayat order dan memengaruhi statistik dashboard.
- [ ] Tampilan responsif di layar mobile dan desktop.

---

## 14. Rencana Pelaksanaan Praktikum

| Waktu | Materi | Output |
|-------|--------|--------|
| 0:00 – 0:20 | Pengantar, penjelasan PRD & demo hasil akhir | Pemahaman alur aplikasi |
| 0:20 – 0:45 | Setup project: Laravel, Breeze, Tailwind, konfigurasi `.env` (SQLite) | Project berjalan |
| 0:45 – 1:20 | Migration, Model, Relasi | Struktur database siap |
| 1:20 – 1:50 | Seeder (User, Kategori, Produk, Order) | Data dummy tersedia |
| 1:50 – 2:10 | *Istirahat* | — |
| 2:10 – 2:35 | Landing page (Blade + Tailwind) | Landing page selesai |
| 2:35 – 3:00 | Dashboard | Dashboard selesai |
| 3:00 – 3:40 | Halaman Kasir (Alpine.js) & simpan order | Order berfungsi |
| 3:40 – 4:00 | Riwayat order, uji coba, diskusi, tugas lanjutan | Aplikasi lengkap |

---

## 15. Perintah Dasar (Referensi Cepat)

```bash
# 1. Buat project
composer create-project laravel/laravel pos-app
cd pos-app

# 2. Install Breeze (Blade) - sudah termasuk Tailwind CSS & Alpine.js
composer require laravel/breeze --dev
php artisan breeze:install blade

# 3. Buat model + migration
php artisan make:model Category -m
php artisan make:model Product -m
php artisan make:model Order -m
php artisan make:model OrderItem -m
php artisan make:migration add_role_to_users_table --table=users

# 4. Buat seeder
php artisan make:seeder UserSeeder
php artisan make:seeder CategorySeeder
php artisan make:seeder ProductSeeder
php artisan make:seeder OrderSeeder

# 5. Buat controller
php artisan make:controller LandingController
php artisan make:controller DashboardController
php artisan make:controller ProductController
php artisan make:controller KasirController
php artisan make:controller OrderController

# 6. Jalankan migrasi + seeder
php artisan migrate:fresh --seed

# 7. Jalankan aplikasi (2 terminal)
npm install && npm run dev
php artisan serve
```

---

## 16. Tugas Lanjutan untuk Mahasiswa (Opsional)

1. Tambahkan **CRUD produk** (create, edit, delete).
2. Kurangi **stok produk** otomatis saat checkout & tolak jika stok tidak cukup.
3. Batasi menu **Produk (CRUD)** hanya untuk role `admin` menggunakan middleware.
4. Tambahkan **grafik penjualan 7 hari** di dashboard (Chart.js).
5. **Containerize** aplikasi dengan **Docker** (`Dockerfile` + `docker-compose.yml`).
6. **Deploy** ke server cloud (VPS / layanan PaaS) dan akses melalui domain/IP publik.

---

## 17. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|--------|--------|----------|
| Versi PHP/Node/Composer di lab tidak sesuai | Setup gagal | Cek versi sebelum kelas (PHP ≥ 8.2, Node ≥ 18, Composer 2) |
| Koneksi internet lambat saat `composer`/`npm install` | Waktu terbuang | Siapkan project template/ZIP + `vendor` & `node_modules` cadangan |
| Waktu tidak cukup | Fitur tidak selesai | Siapkan *starter code* per tahap (branch Git) |
| Perbedaan sistem operasi mahasiswa | Error beragam | Gunakan SQLite & seragamkan langkah di dokumen |

---

## 18. Persyaratan Lingkungan

- **PHP** ≥ 8.2 (ekstensi: `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`)
- **Composer** 2.x
- **Node.js** ≥ 18 & **npm**
- **Git** (opsional, untuk *starter code* per tahap)
- Editor: VS Code (ekstensi: Laravel Blade, Tailwind CSS IntelliSense)

---

*Dokumen ini dibuat sebagai acuan bahan ajar. Fitur dan durasi dapat disesuaikan dengan kemampuan peserta dan waktu yang tersedia.*
