# Dokumentasi Sistem Absen

- **Nama Aplikasi:** Sistem Absen
- **Versi:** 1.0.0
- **Penulis:** Wahyu Puji Sasongko
- **Arsitektur:** Monolith SPA (Laravel 13 Backend + React 19 Frontend terpaket dalam `wahyupuji/theme-admin`)

---

## 1. Gambaran Umum

**Sistem Absen** adalah aplikasi pencatatan kehadiran karyawan berbasis web yang mendukung verifikasi foto kamera depan dan koordinat lokasi GPS, manajemen divisi, lokasi kantor (geofence), jadwal shift, pengajuan cuti/izin, serta laporan kehadiran untuk administrator.

### Fitur Utama

**Panel Karyawan (`role: karyawan`)**
- **Absensi Harian (Masuk & Keluar):** Pengambilan foto melalui kamera depan browser + pencatatan koordinat GPS, akurasi, dan perhitungan jarak ke kantor (rumus Haversine).
- **Anti-Duplikasi & Status Otomatis:** Mencegah absen ganda di hari yang sama dan menentukan status `hadir` atau `terlambat` berdasarkan jam shift + toleransi (*grace minutes*).
- **Riwayat Kehadiran:** Daftar riwayat pribadi dengan filter status (`hadir`, `terlambat`, `izin`, `alpa`).
- **Jadwal Shift Mingguan:** Informasi pola shift Senin–Minggu beserta lokasi kantor.
- **Pengajuan Izin & Cuti:** Formulir pengajuan (`cuti`, `sakit`, `izin`), pemantauan status persetujuan, dan pembatalan selama berstatus `menunggu`.

**Panel Administrator (`role: admin`)**
- **Dashboard Analitik:** Ringkasan kehadiran harian, tren 12 hari kerja terakhir, dan daftar absensi terbaru.
- **Manajemen Karyawan:** Pencarian serta CRUD karyawan beserta NIK, divisi, jabatan, saldo cuti, dan status kepegawaian.
- **Pengaturan Shift & Lokasi Kantor:** Pengelolaan pola shift, toleransi keterlambatan, titik koordinat kantor, dan radius geofence.
- **Persetujuan Izin & Cuti:** Setujui atau tolak pengajuan karyawan; persetujuan `cuti` otomatis mengurangi `leave_balance` secara atomik.
- **Akses Foto Privat:** Foto absensi disimpan di disk privat (`storage/app/private`) dan hanya dapat diakses oleh administrator melalui endpoint terproteksi.
- **Ekspor Laporan:** Unduh rekap absensi harian, bulanan, keterlambatan, serta laporan cuti & izin dalam format **CSV** (UTF-8 BOM untuk Excel) dan tampilan cetak (**PDF/HTML**).

---

## 2. Teknologi yang Digunakan

### Backend
- **PHP 8.4+** (strict types, modern attributes)
- **Laravel 13** (`laravel/framework ^13.17`) — routing, Eloquent ORM, Session + CSRF Authentication, Form Request Validation, Service Layer, Password Broker
- **MySQL / MariaDB** (produksi & lokal) serta **SQLite `:memory:`** (automated testing)
- **Pest 5 & PHPUnit** — Feature & Unit Testing
- **Laravel Pint** — standar formatting kode PSR-12 / Laravel

### Frontend
- **React 19** (`react ^19.3.1`)
- **TypeScript 6** (`typescript ~6.0.3`)
- **Tailwind CSS v4** (`tailwindcss ^4.3.5`, `@tailwindcss/vite`)
- **Vite 8** (`vite ^8.4.0`) — bundler produksi dengan manifest integration ke Blade
- **React Icons** (`react-icons ^5.7.0`)
- **Fontsource** (`@fontsource-variable/inter`, `@fontsource/fira-code`)
- **Browser Web APIs:** `navigator.mediaDevices.getUserMedia` (kamera depan) & `navigator.geolocation` (koordinat GPS)

### Keamanan & Pola Clean Code
- **Session-Based Cookie + CSRF Token** (`X-CSRF-TOKEN` dari meta tag Blade, `credentials: 'same-origin'`).
- **Role Guard Middleware** (`role:admin` dan `role:karyawan`).
- **Service Layer Terpisah:** `GeofenceService` (Haversine) dan `AttendanceService` (aturan bisnis absensi).
- **Penyimpanan Foto Privat:** Berkas foto tidak disimpan di `public/`, melainkan di disk `local` (`storage/app/private/attendances/YYYY/MM/`) dan disajikan lewat controller khusus admin.

---

## 3. Struktur Proyek

```text
absensis/
├── app/Models/User.php               # Menggunakan trait HasAttendance
├── composer.json                     # Memuat paket lokal wahyupuji/theme-admin
├── database/seeders/DatabaseSeeder.php
├── public/vendor/theme-admin/        # Hasil build frontend (dipublikasikan via vendor:publish)
├── routes/web.php
├── tests/Feature/ThemeAdminAttendanceTest.php
├── dokumentasi.md
└── theme-admin/                      # Paket internal wahyupuji/theme-admin
    ├── laravel/
    │   ├── config/theme-admin.php
    │   ├── database/migrations/      # 7 file migrasi
    │   ├── database/seeders/ThemeAdminSeeder.php
    │   ├── resources/views/app.blade.php
    │   ├── routes/api.php & web.php
    │   └── src/
    │       ├── Concerns/HasAttendance.php
    │       ├── Http/Controllers/
    │       ├── Http/Middleware/EnsureRole.php
    │       ├── Http/Requests/
    │       ├── Models/
    │       └── Services/
    └── src/                          # Source code React + TypeScript + Tailwind CSS
```

---

## 4. Konfigurasi Penting (`.env`)

| Variabel | Default | Keterangan |
|---|---|---|
| `APP_NAME` | `"Sistem Absen"` | Nama aplikasi |
| `APP_URL` | `http://localhost:8000` | URL aplikasi (wajib HTTPS di produksi untuk kamera & GPS) |
| `THEME_ADMIN_TIMEZONE` | `Asia/Jakarta` | Zona waktu perhitungan jam masuk/terlambat |
| `THEME_ADMIN_GEOFENCE_RADIUS` | `100` | Radius kantor default (meter) |
| `THEME_ADMIN_ENFORCE_GEOFENCE` | `false` | `false` = lokasi bebas (mode testing, koordinat tetap dicatat); `true` = tolak absen di luar radius kantor |
| `THEME_ADMIN_PHOTO_DISK` | `local` | Disk privat penyimpanan foto absensi |
| `THEME_ADMIN_CLOCK_IN_START` | `08:00` | Absen masuk baru bisa dilakukan mulai jam ini |
| `THEME_ADMIN_LATE_TOLERANCE` | `5` | Toleransi (menit) setelah jam masuk sebelum dihitung terlambat |
| `THEME_ADMIN_CLOCK_OUT_START` | `16:00` | Absen pulang baru bisa dilakukan mulai jam ini |
| `THEME_ADMIN_CLOCK_OUT_END` | `17:00` | Absen pulang setelah jam ini dihitung lembur (menit lembur disimpan di `attendances.overtime_minutes`) |

### Aturan Jam Kerja (Real Time)
Seluruh aturan dihitung di server memakai zona waktu `THEME_ADMIN_TIMEZONE`. Dashboard karyawan menampilkan jam berjalan per detik yang disinkronkan dengan waktu server, sehingga tidak terpengaruh jam perangkat yang salah.

| Waktu | Absen masuk | Absen pulang |
|---|---|---|
| Sebelum 08:00 | Ditolak | - |
| 08:00 - 08:05 | `hadir` | - |
| Setelah 08:05 | `terlambat` | - |
| Sebelum 16:00 | - | Ditolak |
| 16:00 - 17:00 | - | Pulang normal |
| Setelah 17:00 | - | Dicatat lembur (selisih dari 17:00) |

---

## 5. Cara Install di Lokal (Development)

```bash
# 1. Install dependensi PHP & paket lokal theme-admin
composer install

# 2. Salin konfigurasi environment & buat APP_KEY
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan koneksi database MySQL di file .env, lalu jalankan migrasi & seeder
php artisan migrate
php artisan db:seed

# 4. Build aset frontend & publikasikan ke public/vendor/theme-admin
npm --prefix theme-admin ci
npm --prefix theme-admin run build
php artisan vendor:publish --tag=theme-admin-assets --force

# 5. Jalankan server lokal
php artisan serve
```

### Akun Awal (Hasil Seeder)
- **Administrator:** `admindemo@wahyupuji.com` / `admin1234` (juga tersedia `admin@example.com` / `admin1234`)
- **Karyawan:** `karyawan@wahyupuji.com` / `karyawan1234` (juga tersedia `karyawan@example.com` / `karyawan1234`)

---

## 6. Cara Install & Deploy ke cPanel (Shared Hosting)

> **Penting:** Browser modern mewajibkan **HTTPS (SSL aktif)** agar kamera dan GPS dapat berjalan di domain publik. Pastikan AutoSSL / Let's Encrypt aktif di cPanel sebelum menguji fitur absensi.

### Langkah 1: Persiapan Build di Komputer Lokal

Jalankan perintah berikut di komputer lokal agar Anda tidak perlu menjalankan Node.js/Vite di server cPanel:

```bash
# 1. Build frontend React untuk produksi
npm --prefix theme-admin run build

# 2. Publikasikan aset ke public/vendor/theme-admin
php artisan vendor:publish --tag=theme-admin-assets --force

# 3. Install dependensi Composer khusus produksi (tanpa dev)
composer install --no-dev --optimize-autoloader
```

Kemudian kompres seluruh isi proyek menjadi satu file ZIP (misal: `sistem-absen.zip`), **kecuali** folder berikut agar ukuran file kecil:
- `node_modules/`
- `theme-admin/node_modules/`
- `.git/`
- `storage/logs/*.log`

### Langkah 2: Buat Database MySQL di cPanel

1. Masuk ke **cPanel** → buka menu **MySQL® Databases** (atau **Manage My Databases**).
2. Buat database baru, misalnya `username_absen`.
3. Buat user database baru beserta password yang kuat, misalnya `username_absenuser`.
4. Pada bagian **Add User To Database**, hubungkan user tersebut ke database lalu centang **ALL PRIVILEGES** → klik **Make Changes**.

### Langkah 3: Upload & Atur Struktur Folder (Rekomendasi Aman)

Agar file sensitif (`.env`, `vendor/`, `storage/`) tidak bisa diakses langsung dari browser, pisahkan folder inti Laravel di luar `public_html`:

1. Buka **File Manager** di cPanel.
2. Di direktori home (`/home/username/`), buat folder baru bernama `sistem-absen`.
3. Upload `sistem-absen.zip` ke `/home/username/sistem-absen/` lalu klik **Extract**.
4. Pindahkan **seluruh isi** dari `/home/username/sistem-absen/public/` ke `/home/username/public_html/` (termasuk file tersembunyi `.htaccess` dan folder `vendor/theme-admin/`).
   - *Tips:* Klik tombol **Settings** di kanan atas File Manager lalu centang **Show Hidden Files (dotfiles)** agar `.htaccess` terlihat.

### Langkah 4: Sesuaikan Path di `public_html/index.php`

Edit file `/home/username/public_html/index.php` dan ubah path `maintenance`, `autoload.php`, serta `bootstrap/app.php` agar mengarah ke `/home/username/sistem-absen/`:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$basePath = __DIR__.'/../sistem-absen';

if (file_exists($maintenance = $basePath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $basePath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $basePath.'/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
```

> Baris `$app->usePublicPath(__DIR__);` penting agar `public_path('vendor/theme-admin/.vite/manifest.json')` membaca aset dari `public_html/vendor/theme-admin/`.

### Langkah 5: Konfigurasi `.env` Produksi

Edit `/home/username/sistem-absen/.env`:

```env
APP_NAME="Sistem Absen"
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_APP_KEY_ANDA
APP_DEBUG=false
APP_URL=https://absen.domainanda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=username_absen
DB_USERNAME=username_absenuser
DB_PASSWORD=password_database_anda

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true

FILESYSTEM_DISK=local
THEME_ADMIN_TIMEZONE=Asia/Jakarta
THEME_ADMIN_GEOFENCE_RADIUS=100
THEME_ADMIN_ENFORCE_GEOFENCE=true
THEME_ADMIN_PHOTO_DISK=local
```

> Ubah `THEME_ADMIN_ENFORCE_GEOFENCE=false` jika masih ingin mode lokasi bebas untuk tahap uji coba.

### Langkah 6: Pastikan Versi PHP di cPanel

1. Buka menu **Select PHP Version** atau **MultiPHP Manager** di cPanel.
2. Pilih **PHP 8.4** (sesuai kebutuhan Laravel 13 dan dependensi `composer.lock`).
3. Pastikan ekstensi berikut aktif: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`.

### Langkah 7: Migrasi Database, Seeder, & Optimasi Cache

Buka menu **Terminal** di cPanel (atau login lewat SSH), lalu jalankan:

```bash
cd ~/sistem-absen

# Pastikan folder penyimpanan dapat ditulis server
chmod -R 775 storage bootstrap/cache

# Jalankan migrasi & seeder akun awal
php artisan migrate --force
php artisan db:seed --force

# Optimasi cache konfigurasi, rute, dan view
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

> **Catatan jika cPanel tidak menyediakan Terminal/SSH:**
> 1. Ekspor database lokal (`absenlaravel`) ke file `.sql` lalu impor melalui **phpMyAdmin** di cPanel.
> 2. Hapus file cache di `sistem-absen/bootstrap/cache/*.php` (kecuali `.gitignore`) jika sebelumnya sempat di-cache dari lokal.

### Langkah 8: Aktifkan HTTPS & Verifikasi

1. Buka **SSL/TLS Status** di cPanel → jalankan **Run AutoSSL** untuk domain Anda.
2. Akses `https://absen.domainanda.com` dan uji:
   - Login sebagai **Admin** (`admin@example.com` / `admin1234`) dan segera ganti kata sandi.
   - Login sebagai **Karyawan** (`karyawan@example.com` / `karyawan1234`) lalu coba **Catat jam masuk** untuk memastikan kamera dan GPS berfungsi.

---

## 7. Pengujian Otomatis

Untuk menjalankan seluruh rangkaian Feature & Unit Test di lingkungan lokal:

```bash
php artisan test
```

Untuk memeriksa format kode PHP sesuai standar Laravel Pint:

```bash
./vendor/bin/pint --test
```
