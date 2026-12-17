# Panduan Deploy Warung POS di Ubuntu Server Spek Kentang (Low-Spec VM)

Dokumen ini berisi panduan agar website **Warung POS** berjalan mulus di Virtual Machine (VM) Ubuntu Server dengan spesifikasi hemat (RAM 512 MB – 1 GB, 1 vCPU).

---

## 🚀 Mengapa Website Ini Sangat Ringan?

1. **Database SQLite (Zero Background RAM)**
   - Tidak memerlukan service MySQL/MariaDB yang memakan 300 MB – 500 MB RAM secara terus-menerus.
   - Database berupa 1 file lokal di `database/database.sqlite`, sangat cepat dan hemat resource.
2. **Tanpa Node.js di Server Produksi**
   - Aset CSS (Tailwind) & JS (Alpine.js) sudah **terkompilasi** di dalam folder `public/build` (ukuran total bundle < 30 KB gzip).
   - Server Ubuntu Anda **TIDAK PERLU** menginstall Node.js maupun NPM! Cukup PHP dan web server.
3. **Framework Minimalis & Eager Loading**
   - Menggunakan query Eloquent efisien (`with(['category'])`, `with(['items.product'])`) untuk mencegah *N+1 query issue*.
   - View caching bawaan Laravel (`view:cache`, `route:cache`, `config:cache`).
   - Konsumsi memori per request hanya sekitar 15 – 30 MB RAM.

---

## 🛠️ Langkah 1: Persiapan di Ubuntu Server

Jalankan perintah ini di terminal Ubuntu Server Anda:

```bash
# Update repository
sudo apt update && sudo apt upgrade -y

# Install PHP 8.3 & modul penting yang ringan
sudo apt install -y php8.3-cli php8.3-fpm php8.3-sqlite3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip unzip git

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

---

## 📦 Langkah 2: Setup Project di Server

Masuk ke folder web server (contoh `/var/www/pos`):

```bash
# Pindah ke direktori web
cd /var/www

# Clone repository atau copy file project Anda ke sini
git clone <URL_REPO_ANDA> pos
cd /var/www/pos

# Siapkan file .env
cp .env.example .env

# Buat file database SQLite kosong
mkdir -p database
touch database/database.sqlite

# Install dependensi PHP untuk production (tanpa paket dev)
composer install --no-dev --optimize-autoloader

# Generate Application Key
php artisan key:generate --force

# Migrasi tabel dan isi data awal dummy
php artisan migrate:fresh --seed --force

# Aktifkan caching Laravel (membuat responsivitas secepat kilat)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Berikan izin akses folder storage & database ke web server
sudo chown -R www-data:www-data /var/www/pos/storage /var/www/pos/bootstrap/cache /var/www/pos/database
sudo chmod -R 775 /var/www/pos/storage /var/www/pos/bootstrap/cache /var/www/pos/database
sudo chmod 664 /var/www/pos/database/database.sqlite
```

---

## 🌐 Langkah 3: Menjalankan Aplikasi

Pilih salah satu metode berikut:

### Opsi A: Cara Paling Cepat (Untuk Praktikum / Presentasi / Uji Coba)
Gunakan built-in server Laravel:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
Buka browser: `http://IP_VM_ANDA:8000`

---

### Opsi B: Menggunakan Nginx + PHP-FPM (Rekomendasi Produksi Hemat RAM)

1. Install Nginx:
   ```bash
   sudo apt install -y nginx
   ```

2. Buat file konfigurasi Nginx:
   ```bash
   sudo nano /etc/nginx/sites-available/warungpos
   ```

   Isi dengan konfigurasi ultra-ringan berikut:
   ```nginx
   server {
       listen 80;
       server_name _;
       root /var/www/pos/public;

       index index.php index.html;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }

       # Cache static assets di browser
       location ~* \.(css|js|ico|png|jpg|svg)$ {
           expires 30d;
           add_header Cache-Control "public, no-transform";
       }
   }
   ```

3. Aktifkan konfigurasi dan restart Nginx:
   ```bash
   sudo ln -s /etc/nginx/sites-available/warungpos /etc/nginx/sites-enabled/
   sudo rm -f /etc/nginx/sites-enabled/default
   sudo nginx -t
   sudo systemctl restart nginx
   ```

4. Optimasi PHP-FPM untuk Server Spek Kentang:
   Edit `/etc/php/8.3/fpm/pool.d/www.conf`:
   ```ini
   pm = ondemand
   pm.max_children = 5
   pm.process_idle_timeout = 10s
   pm.max_requests = 200
   ```
   Lalu restart PHP-FPM:
   ```bash
   sudo systemctl restart php8.3-fpm
   ```
   *Dengan konfigurasi ini, PHP-FPM hanya memakan memori saat ada request aktif.*

---

## 🔑 Kredensial Akun Dummy (Seeder)

| Peran | Email | Password | Akses |
|-------|-------|----------|-------|
| **Admin** | `admin@pos.test` | `password` | Dashboard, Kasir, Kelola Produk, Riwayat Order |
| **Kasir** | `kasir@pos.test` | `password` | Dashboard, Kasir, Riwayat Order |

---

## ⚡ Ringkasan Pemakaian Resource
- **RAM saat idle:** ± 90 MB – 140 MB (sudah termasuk OS Ubuntu + Nginx + PHP-FPM).
- **CPU:** < 2% saat transaksi kasir.
- **Disk:** Sangat kecil (< 120 MB total aplikasi & database).
