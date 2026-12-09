<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Route Prefix & Middleware
    |--------------------------------------------------------------------------
    | Kosongkan prefix ('') jika halaman SPA dipasang langsung di root aplikasi.
    */
    'prefix' => env('THEME_ADMIN_PREFIX', ''),
    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Lokasi Aset Terpublikasi
    |--------------------------------------------------------------------------
    | Relatif terhadap direktori public/ Laravel setelah vendor:publish.
    */
    'asset_path' => 'vendor/theme-admin',

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Absensi Dasar
    |--------------------------------------------------------------------------
    */
    'timezone' => env('THEME_ADMIN_TIMEZONE', 'Asia/Jakarta'),
    'default_geofence_radius_meters' => (int) env('THEME_ADMIN_GEOFENCE_RADIUS', 100),
    'enforce_geofence' => (bool) env('THEME_ADMIN_ENFORCE_GEOFENCE', false),
    'photo_disk' => env('THEME_ADMIN_PHOTO_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Jam Kerja (format HH:MM, zona waktu mengikuti 'timezone')
    |--------------------------------------------------------------------------
    | Absen masuk dibuka mulai clock_in_start; lewat dari clock_in_start +
    | late_tolerance_minutes dihitung terlambat. Absen pulang dibuka mulai
    | clock_out_start; lewat dari clock_out_end dihitung lembur.
    */
    'work_hours' => [
        'clock_in_start' => env('THEME_ADMIN_CLOCK_IN_START', '08:00'),
        'late_tolerance_minutes' => (int) env('THEME_ADMIN_LATE_TOLERANCE', 5),
        'clock_out_start' => env('THEME_ADMIN_CLOCK_OUT_START', '16:00'),
        'clock_out_end' => env('THEME_ADMIN_CLOCK_OUT_END', '17:00'),
    ],
];
