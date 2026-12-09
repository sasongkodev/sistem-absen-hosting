==================================================
SISTEM ABSEN - PANDUAN CEPAT DEPLOY KE CPANEL
Penulis: Wahyu Puji Sasongko
==================================================

Isi paket ini:
1. sistem-absen/       -> Inti aplikasi Laravel 13 (termasuk vendor/ tanpa symlink)
2. public_html/        -> File publik (index.php siap pakai, .htaccess, aset React)
3. absenlaravel.sql    -> Dump database MySQL siap impor ke phpMyAdmin

LANGKAH DEPLOY DI CPANEL:
1. Upload & ekstrak folder `sistem-absen/` ke `/home/USERNAME/sistem-absen/`
   (sejajar dengan `public_html`, BUKAN di dalam `public_html`).
2. Upload & ekstrak seluruh isi folder `public_html/` ke `/home/USERNAME/public_html/`
   (pastikan file tersembunyi `.htaccess` ikut terunggah).
3. Buat database & user MySQL di cPanel -> MySQL Databases, lalu impor
   `absenlaravel.sql` lewat phpMyAdmin.
4. Di `/home/USERNAME/sistem-absen/`, ubah nama `.env.production.example`
   menjadi `.env`, lalu isi `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
   - Ubah `THEME_ADMIN_ENFORCE_GEOFENCE=true` jika ingin membatasi absen hanya di radius kantor.
5. Di cPanel -> Select PHP Version / MultiPHP Manager, pilih PHP 8.4.
   Pastikan AutoSSL (HTTPS) aktif agar kamera & GPS berjalan di browser.
6. Pastikan izin folder `sistem-absen/storage` dan `sistem-absen/bootstrap/cache` adalah 775.

AKUN DEMO AWAL:
- Admin    : admindemo@wahyupuji.com / admin1234
- Karyawan : karyawan@wahyupuji.com / karyawan1234
