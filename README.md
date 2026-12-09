# Sistem Informasi Pengarsipan Surat Masuk dan Surat Keluar (E-Arsip Surat)

Aplikasi web manajemen arsip **Surat Masuk** dan **Surat Keluar** berbasis **Laravel 12**, **Blade Template**, **Bootstrap 5**, **JavaScript**, dan **MySQL**, dirancang responsif untuk **PC, Laptop, Tablet, HP Android, dan iPhone**, serta dilengkapi pengamanan tingkat produksi.

---

## Fitur Utama

- **Autentikasi & Persetujuan Admin**:
  - Login menggunakan `username` atau `email`, hashing kata sandi Bcrypt (`BCRYPT_ROUNDS=12`), *rate limiting* brute-force, regenerasi sesi, dan pemblokiran sesi otomatis untuk akun nonaktif.
  - Pendaftaran mandiri otomatis menetapkan role `user` dengan status `pending` (anti *privilege escalation*), wajib disetujui Admin sebelum dapat masuk.
- **Role-Based Access Control (Admin & User)**:
  - **Admin**: Dashboard statistik & grafik, Data Surat Masuk, Data Surat Keluar, Entry Data Surat, Manajemen Pengguna & Persetujuan Pendaftaran, Manajemen Folder/Kategori, Pengelolaan Arsip & Pemulihan, Riwayat Aktivitas, Backup Database SQL, dan Pengaturan Sistem.
  - **User (Operator)**: Dashboard, Entry Surat Masuk/Keluar, View/Edit/Download/Soft-Delete & Restore arsip; diblokir (`HTTP 403`) dari menu administrasi dan penghapusan permanen.
- **Pengelolaan Surat Masuk & Surat Keluar Terpisah**:
  - Tabel terpisah `surat_masuk` dan `surat_keluar` dengan relasi foreign key, TMT, tanggal surat, tanggal/bulan/tahun masuk atau keluar, penanggung jawab, kategori/folder, deskripsi, upload dokumen, pratinjau PDF/gambar, unduhan aman, pencarian & filter lengkap, pagination, serta *Soft Deletes* (Tempat Sampah & Pemulihan Arsip).
- **Keamanan Upload & Penyimpanan Privat**:
  - Mendukung `PDF`, `DOC`, `DOCX`, `XLS`, `XLSX`, `JPG`, `JPEG`, `PNG`.
  - Validasi ekstensi whitelist, verifikasi MIME server-side (`finfo`), inspeksi *magic bytes* / struktur ZIP Office OpenXML / `getimagesize()`, batas ukuran dinamis, nama berkas acak UUID di `storage/app/private/arsip/` (tidak dapat diakses langsung dari URL publik), dan checksum SHA-256.
- **Keamanan Aplikasi & Backup**:
  - Header keamanan HTTP (`X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`, `Content-Security-Policy` ketat `script-src 'self'`), CSRF protection, escaping Blade anti-XSS, query parameterized/Eloquent anti-SQL Injection, log audit `aktivitas`, dan generator Backup SQL *pure-PHP* (tanpa bergantung `exec('mysqldump')`).
- **Desain Responsif**:
  - Skala viewport proporsional untuk monitor PC/Laptop/4K hingga HP Android & iPhone, sidebar otomatis berubah menjadi drawer Offcanvas di layar kecil, tampilan kartu sentuh di mobile, serta aset Bootstrap 5, Bootstrap Icons, dan Chart.js dibundel lokal di `public/assets/vendor/` (tanpa perlu Node.js di server).

---

## Persyaratan Sistem (PHP, Ekstensi & Tools)

Pastikan komputer lokal atau server hosting memenuhi kebutuhan berikut:

- **PHP**: versi **`8.2`**, **`8.3`**, **`8.4`**, atau **`8.5`**
- **Ekstensi PHP Wajib Aktif** (cek di `php.ini` / Laragon / cPanel PHP Selector):
  - `pdo_mysql` dan `mysqli`
  - `mbstring`
  - `openssl`
  - `fileinfo` *(wajib untuk inspeksi MIME keamanan upload)*
  - `gd` *(untuk validasi gambar)*
  - `zip` *(untuk verifikasi struktur `.docx` / `.xlsx`)*
  - `bcmath`, `ctype`, `curl`, `json`, `tokenizer`, `xml`
- **Database**: **MySQL `8.0+`** atau **MariaDB `10.4+`**
- **Dependency Manager**: **Composer `2.x`**
- **Web Server Lokal**: **Laragon** (disarankan) atau **XAMPP**
- *(Catatan: Node.js tidak wajib untuk menjalankan aplikasi karena seluruh aset Bootstrap 5, Bootstrap Icons, dan Chart.js sudah dibundel siap pakai di `public/assets/vendor/`.)*

---

## Panduan Pemasangan di Localhost (Laragon)

### 1. Persiapan Laragon & PHP
1. Install dan buka **Laragon** (disarankan *Run as Administrator* agar fitur *Auto Virtual Hosts* bisa memperbarui file `hosts`).
2. Pastikan versi **PHP `>= 8.2`** terpilih (Menu Laragon -> **PHP** -> **Version**, misal `php-8.3` / `php-8.4`).
3. Pastikan ekstensi `fileinfo`, `gd`, `zip`, `pdo_mysql`, dan `mbstring` tercentang di Menu Laragon -> **PHP** -> **Extensions**.
4. Klik **Start All** di Laragon agar **Apache/Nginx** dan **MySQL** menyala.

### 2. Clone Repository & Install Dependency Composer
Buka terminal Laragon (atau PowerShell/CMD) di folder `C:\laragon\www`:
```bash
git clone https://github.com/nizzarsmkn1sby/projek-arsip.git Arsip
cd Arsip
composer install
```

### 3. Konfigurasi File `.env`
Salin template konfigurasi lingkungan dan generate `APP_KEY`:
```bash
cp .env.example .env
php artisan key:generate
```
*(Di Windows CMD gunakan `copy .env.example .env`.)*

Buka file `.env` dan sesuaikan pengaturan database MySQL Laragon Anda:
```env
APP_NAME="Sistem Pengarsipan Surat"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://arsip.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arsip_surat
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Siapkan Database MySQL `arsip_surat`
Buat database kosong bernama `arsip_surat` (collation `utf8mb4_unicode_ci`) di **phpMyAdmin** (`http://localhost/phpmyadmin`) atau HeidiSQL, lalu pilih **salah satu** cara berikut:

- **Opsi A — Menggunakan Migrasi & Seeder Laravel (Direkomendasikan, lengkap dengan 6 contoh dokumen PDF):**
  ```bash
  php artisan migrate --seed
  ```
- **Opsi B — Import File SQL Manual via phpMyAdmin:**
  1. Buka phpMyAdmin -> pilih database `arsip_surat` -> tab **Import**.
  2. Pilih file `database/sql/arsip_surat.sql` -> klik **Import / Go**.
  3. *(Opsional)* Jika ingin mengisi contoh data surat & file PDF awal, jalankan:
     ```bash
     php artisan db:seed --class=SampleArsipSeeder
     ```

### 5. Menjalankan Aplikasi
- **Via Auto Virtual Host Laragon**:
  Klik **Stop** -> **Start All** di Laragon (atau klik kanan -> **Apache** -> **Reload**), lalu buka browser ke **`http://arsip.test`** (atau `http://localhost/Arsip/public`).
- **Via Built-in Server Laravel**:
  ```bash
  php artisan serve
  ```
  Lalu buka **`http://127.0.0.1:8000`** di browser.

---

## Panduan Pemasangan di XAMPP

1. Install **XAMPP** dengan PHP `>= 8.2` dan aktifkan modul `extension=fileinfo`, `extension=gd`, `extension=zip`, `extension=pdo_mysql` di `C:\xampp\php\php.ini`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Clone atau letakkan folder proyek di `C:\xampp\htdocs\Arsip`.
4. Jalankan langkah `composer install`, salin `.env.example` ke `.env`, `php artisan key:generate`, lalu buat database `arsip_surat` dan jalankan `php artisan migrate --seed` (atau import `database/sql/arsip_surat.sql`).
5. Buka **`http://localhost/Arsip/public`** atau jalankan `php artisan serve` lalu buka **`http://127.0.0.1:8000`**.

---

## Akun Bawaan (Ubah Kata Sandi Sebelum Online!)

| Role | Username | Email | Kata Sandi Awal |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin@arsip.local` | `AdminArsip#2026` |
| **User (Operator)** | `operator` | `operator@arsip.local` | `UserArsip#2026` |

> **Penting:** Untuk lingkungan produksi, segera ubah kata sandi kedua akun melalui menu **Profil & Keamanan Akun** atau **Manajemen Pengguna**.

---

## Panduan Deployment ke Hosting (cPanel / Shared Hosting / VPS)

### 1. Database Hosting
1. Buat database MySQL dan user database di cPanel -> **MySQL Databases**.
2. Import `database/sql/arsip_surat.sql` (atau file `.sql` hasil menu **Backup Database**) lewat phpMyAdmin di hosting.

### 2. Penempatan File Aman (cPanel `public_html`)
1. Upload seluruh isi proyek (`app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `storage/`, `vendor/`, `.env`) **di luar `public_html`**, misal ke `/home/username/arsip_app/`.
2. Upload isi folder `public/` (`index.php`, `.htaccess`, `assets/`, `robots.txt`) ke `/home/username/public_html/` (atau folder subdomain).
3. Sesuaikan 2 baris path di `/home/username/public_html/index.php`:
   ```php
   require __DIR__.'/../arsip_app/vendor/autoload.php';
   $app = require_once __DIR__.'/../arsip_app/bootstrap/app.php';
   ```
*(Jika memakai VPS/subdomain yang DocumentRoot-nya bisa langsung diarahkan ke subfolder `public/`, tidak perlu memindahkan isi folder `public/`.)*

### 3. Konfigurasi `.env` Produksi
Gunakan acuan [.env.production.example](.env.production.example):
```env
APP_NAME="Sistem Pengarsipan Surat"
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_KEY_HASIL_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://arsip.domain-anda.com

APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nama_db_hosting
DB_USERNAME=user_db_hosting
DB_PASSWORD=password_db_kuat

SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
TRUSTED_PROXIES=*

FILESYSTEM_DISK=local
ARSIP_STORAGE_DISK=local
ARSIP_MAX_UPLOAD_KB=10240
```

### 4. Penyimpanan Dokumen & Cache
- Berkas surat disimpan aman di `storage/app/private/arsip/` dan backup di `storage/app/private/backups/`. Saat migrasi antar-server, cukup salin isi folder `storage/app/private/` beserta database `.sql` terbaru.
- Tidak memerlukan `php artisan storage:link` sehingga tetap berjalan mulus di shared hosting yang membatasi symlink.
- Pastikan permission `storage/` dan `bootstrap/cache/` bernilai `755` atau `775`.
- Jika memiliki akses SSH, optimalkan cache Laravel:
  ```bash
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```

---

## Pengujian Otomatis

Jalankan seluruh pengujian fitur dan keamanan melalui PHPUnit:
```bash
php artisan test
```
*(Pengujian otomatis menggunakan database memori sementara sesuai `phpunit.xml` agar tidak menimpa data MySQL `arsip_surat` lokal.)*
