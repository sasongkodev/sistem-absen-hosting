<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites


## Plan 
# Plan Implementasi Backend Paket `laravel/` (`wahyupuji/theme-admin`)

Dokumen ini menjadi panduan kerja di dalam folder `laravel/` untuk menyelesaikan backend **Laravel 13** yang dipasangkan sebagai paket `vendor/` pada proyek Laravel utama.

---

## 1. Status Saat Ini (Sudah Selesai)

- [x] `composer.json` (namespace `WahyuPuji\ThemeAdmin\`, auto-discovery `ThemeAdminServiceProvider`, kompatibel Laravel 12 & 13).
- [x] `laravel/config/theme-admin.php` (`prefix`, `middleware`, `asset_path`, `timezone`, `default_geofence_radius_meters`, `photo_disk`).
- [x] `laravel/src/ThemeAdminServiceProvider.php` (load routes, views, migrations, dan `vendor:publish` untuk `dist/`, config, serta migrasi).
- [x] `laravel/routes/web.php` & `laravel/resources/views/app.blade.php` (catch-all SPA + pembaca `.vite/manifest.json` + meta CSRF).
- [x] 7 file migrasi di `laravel/database/migrations/`:
  1. `divisions`
  2. `office_locations`
  3. `users` (tambahan `role`, `nik`, `division_id`, `office_location_id`, `job_title`, `status`, `joined_at`, `leave_balance`)
  4. `shifts`
  5. `employee_shifts`
  6. `attendances` (jam masuk/keluar, koordinat GPS, akurasi, jarak, path foto privat)
  7. `leave_requests`

---

## 2. Target Struktur File Berikutnya di `laravel/`

```text
laravel/
├── config/theme-admin.php
├── database/
│   ├── migrations/                # (Sudah dibuat - 7 file)
│   └── seeders/
│       └── ThemeAdminSeeder.php   # Data awal divisi, lokasi kantor, shift, akun admin & karyawan
├── resources/views/app.blade.php
├── routes/
│   ├── web.php                    # (Sudah dibuat - SPA shell)
│   └── api.php                    # Endpoint JSON /api/* (session + CSRF web middleware)
└── src/
    ├── ThemeAdminServiceProvider.php
    ├── Http/
    │   ├── Middleware/
    │   │   └── EnsureRole.php     # Guard role:admin & role:karyawan
    │   ├── Requests/
    │   │   ├── LoginRequest.php
    │   │   ├── ClockAttendanceRequest.php
    │   │   └── StoreLeaveRequest.php
    │   └── Controllers/
    │       ├── AuthController.php
    │       ├── EmployeeAttendanceController.php
    │       ├── EmployeeScheduleController.php
    │       ├── EmployeeLeaveController.php
    │       ├── AdminDashboardController.php
    │       ├── AdminEmployeeController.php
    │       ├── AdminShiftController.php
    │       ├── AdminLeaveController.php
    │       └── AdminReportController.php
    ├── Models/
    │   ├── Division.php
    │   ├── OfficeLocation.php
    │   ├── Shift.php
    │   ├── EmployeeShift.php
    │   ├── Attendance.php
    │   └── LeaveRequest.php
    └── Services/
        └── GeofenceService.php    # Perhitungan jarak Haversine + cek radius kantor
```

---

## 3. Rincian Pekerjaan per Tahap

### Tahap 1: Models, Seeder & Middleware Peran
- Buat 6 model Eloquent di `laravel/src/Models/` beserta relasinya (`Division`, `OfficeLocation`, `Shift`, `EmployeeShift`, `Attendance`, `LeaveRequest`).
- Buat `EnsureRole` middleware (`role:admin`, `role:karyawan`) dan daftarkan alias-nya di `ThemeAdminServiceProvider::boot()`.
- Buat `ThemeAdminSeeder` berisi 1 kantor pusat, 4 divisi (`Operasional`, `Keuangan`, `SDM`, `Teknologi`), pola shift, serta 2 akun awal (`admin@example.com` dan `karyawan@example.com`).

### Tahap 2: Autentikasi (`AuthController`)
- `POST /api/login`: validasi kredensial, regenerasi session (`$request->session()->regenerate()`), kembalikan `{ name, email, role, division }`.
- `POST /api/logout`: invalidate session dan regenerasi CSRF token.
- `GET /api/me`: kembalikan data sesi aktif atau `401`.
- `POST /api/forgot-password` & `POST /api/reset-password`: sambungkan ke Password Broker bawaan Laravel.

### Tahap 3: Absensi Kamera & Lokasi (`GeofenceService` + `EmployeeAttendanceController`)
- `GeofenceService::distanceMeters(lat1, lng1, lat2, lng2)` memakai rumus Haversine.
- `GET /api/employee/dashboard`: kembalikan absen hari ini, ringkasan bulan ini, koordinat & radius kantor untuk preview di browser, serta 5 riwayat terakhir.
- `POST /api/employee/attendance/clock-in`:
  - Validasi `photo` (`image|mimes:jpg,jpeg,png,webp|max:2048`), `latitude`, `longitude`, `accuracy`.
  - Cek duplikasi `attendances` untuk `(user_id, work_date)` hari ini.
  - Hitung jarak ke `office_location` di server; tolak `422` jika di luar `radius_meters`.
  - Simpan foto ke disk privat (`config('theme-admin.photo_disk')`, folder `attendances/YYYY/MM/`).
  - Tentukan status `hadir` vs `terlambat` menggunakan `now(config('theme-admin.timezone'))` dibanding `shift.start_time + grace_minutes`.
- `POST /api/employee/attendance/clock-out`: validasi sama, pastikan sudah clock-in dan belum clock-out.

### Tahap 4: Submenu Karyawan (`Riwayat saya`, `Jadwal shift`, `Pengajuan izin`)
- `GET /api/employee/attendance/history?status=`: filter riwayat pribadi karyawan.
- `GET /api/employee/schedule`: jadwal shift mingguan karyawan.
- `GET /api/employee/leave-requests`, `POST /api/employee/leave-requests`, `DELETE /api/employee/leave-requests/{id}` (hanya boleh hapus saat status `menunggu`).

### Tahap 5: Panel Administrator
- `GET /api/admin/dashboard`: agregasi harian (hadir, terlambat, izin, alpa), seri 12 hari kerja terakhir, dan daftar absensi terbaru.
- `GET/POST/PUT/DELETE /api/admin/employees`: CRUD karyawan.
- `GET/POST/PUT /api/admin/shifts` & `/api/admin/office-locations`: pengaturan shift dan titik radius kantor.
- `GET /api/admin/leave-requests` & `PATCH /api/admin/leave-requests/{id}`: setujui/tolak pengajuan izin (otomatis kurangi `leave_balance` bila `cuti` disetujui).
- `GET /api/admin/attendances/{attendance}/photo`: kirim file foto dari disk privat khusus admin.
- `GET /api/admin/reports/export?type=&format=csv|pdf`: unduh rekap nyata.

### Tahap 6: Penghubungan Frontend & Pengujian
- Sambungkan `src/lib/auth.ts` dan `src/lib/attendance.ts` ke `/api/*` dengan header `X-CSRF-TOKEN` dari `<meta name="csrf-token">`.
- Tambahkan komponen `AttendanceCaptureModal.tsx` di frontend saat klik `Catat jam masuk` / `Catat jam keluar` (kamera depan + GPS).
- Jalankan Feature Test Laravel untuk: login/logout, proteksi role, anti duplikasi absen, validasi geofence, dan akses foto privat.

---

## 4. Pengembangan Lanjutan (Opsi 2 — Opsional)

Jika nanti membutuhkan pencocokan wajah otomatis (*face recognition*), tambahkan migrasi baru untuk kolom `face_descriptor` pada `users` dan `clock_in_face_score` / `clock_out_face_score` pada `attendances`, tanpa mengubah skema Tahap 1.


Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
