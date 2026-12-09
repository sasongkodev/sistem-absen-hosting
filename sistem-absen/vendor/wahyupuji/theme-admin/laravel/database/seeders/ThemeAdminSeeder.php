<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use WahyuPuji\ThemeAdmin\Models\Attendance;
use WahyuPuji\ThemeAdmin\Models\Division;
use WahyuPuji\ThemeAdmin\Models\EmployeeShift;
use WahyuPuji\ThemeAdmin\Models\LeaveRequest;
use WahyuPuji\ThemeAdmin\Models\OfficeLocation;
use WahyuPuji\ThemeAdmin\Models\Shift;

class ThemeAdminSeeder extends Seeder
{
    public function run(): void
    {
        $tz = (string) config('theme-admin.timezone', 'Asia/Jakarta');

        $office = OfficeLocation::updateOrCreate(
            ['name' => 'Kantor Pusat'],
            [
                'address' => 'Jl. Jend. Sudirman No. 1, Jakarta Pusat',
                'latitude' => -6.2087634,
                'longitude' => 106.8455990,
                'radius_meters' => (int) config('theme-admin.default_geofence_radius_meters', 100),
                'is_active' => true,
            ]
        );

        $divisions = collect(['Operasional', 'Keuangan', 'SDM', 'Teknologi'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Division::firstOrCreate(['name' => $name]),
            ]);

        $shifts = [
            'Pagi' => Shift::updateOrCreate(
                ['name' => 'Pagi'],
                ['start_time' => '07:00:00', 'end_time' => '15:00:00', 'grace_minutes' => 5, 'division_id' => $divisions['Operasional']->id]
            ),
            'Siang' => Shift::updateOrCreate(
                ['name' => 'Siang'],
                ['start_time' => '15:00:00', 'end_time' => '23:00:00', 'grace_minutes' => 5, 'division_id' => $divisions['Operasional']->id]
            ),
            'Malam' => Shift::updateOrCreate(
                ['name' => 'Malam'],
                ['start_time' => '23:00:00', 'end_time' => '07:00:00', 'grace_minutes' => 5, 'division_id' => $divisions['Operasional']->id]
            ),
            'Kantor' => Shift::updateOrCreate(
                ['name' => 'Kantor'],
                ['start_time' => '08:00:00', 'end_time' => '17:00:00', 'grace_minutes' => 5, 'division_id' => $divisions['Teknologi']->id]
            ),
        ];

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
                'nik' => 'ADM-001',
                'division_id' => $divisions['SDM']->id,
                'office_location_id' => $office->id,
                'job_title' => 'Administrator Sistem',
                'status' => 'aktif',
                'joined_at' => '2022-01-10',
                'leave_balance' => 12,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admindemo@wahyupuji.com'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
                'nik' => 'ADM-002',
                'division_id' => $divisions['SDM']->id,
                'office_location_id' => $office->id,
                'job_title' => 'Administrator Sistem',
                'status' => 'aktif',
                'joined_at' => '2024-01-01',
                'leave_balance' => 12,
            ]
        );

        $employeeSeeds = [
            ['email' => 'karyawan@wahyupuji.com', 'password' => 'karyawan1234', 'name' => 'Wahyu Puji Sasongko', 'nik' => 'EMP-000', 'division' => 'Teknologi', 'job_title' => 'Full Stack Developer', 'status' => 'aktif', 'joined_at' => '2024-01-01', 'leave_balance' => 12, 'shift' => 'Kantor'],
            ['email' => 'karyawan@example.com', 'password' => 'karyawan1234', 'name' => 'Budi Santoso', 'nik' => 'EMP-006', 'division' => 'Teknologi', 'job_title' => 'Pengembang Perangkat Lunak', 'status' => 'aktif', 'joined_at' => '2022-03-19', 'leave_balance' => 6, 'shift' => 'Kantor'],
            ['email' => 'sarah.chen@example.com', 'password' => 'karyawan1234', 'name' => 'Sarah Chen', 'nik' => 'EMP-001', 'division' => 'Operasional', 'job_title' => 'Staf Operasional', 'status' => 'aktif', 'joined_at' => '2023-04-10', 'leave_balance' => 10, 'shift' => 'Pagi'],
            ['email' => 'marcus.webb@example.com', 'password' => 'karyawan1234', 'name' => 'Marcus Webb', 'nik' => 'EMP-002', 'division' => 'Keuangan', 'job_title' => 'Analis Keuangan', 'status' => 'aktif', 'joined_at' => '2022-11-02', 'leave_balance' => 9, 'shift' => 'Kantor'],
            ['email' => 'elena.rodriguez@example.com', 'password' => 'karyawan1234', 'name' => 'Elena Rodriguez', 'nik' => 'EMP-003', 'division' => 'SDM', 'job_title' => 'Manajer SDM', 'status' => 'aktif', 'joined_at' => '2021-06-14', 'leave_balance' => 8, 'shift' => 'Kantor'],
            ['email' => 'james.okonkwo@example.com', 'password' => 'karyawan1234', 'name' => 'James Okonkwo', 'nik' => 'EMP-004', 'division' => 'Operasional', 'job_title' => 'Koordinator Shift', 'status' => 'aktif', 'joined_at' => '2024-01-22', 'leave_balance' => 11, 'shift' => 'Pagi'],
            ['email' => 'yuki.tanaka@example.com', 'password' => 'karyawan1234', 'name' => 'Yuki Tanaka', 'nik' => 'EMP-005', 'division' => 'Teknologi', 'job_title' => 'Teknisi Jaringan', 'status' => 'aktif', 'joined_at' => '2023-09-05', 'leave_balance' => 12, 'shift' => 'Kantor'],
            ['email' => 'ayu.lestari@example.com', 'password' => 'karyawan1234', 'name' => 'Ayu Lestari', 'nik' => 'EMP-007', 'division' => 'Keuangan', 'job_title' => 'Staf Akuntansi', 'status' => 'aktif', 'joined_at' => '2024-07-08', 'leave_balance' => 12, 'shift' => 'Kantor'],
            ['email' => 'dimas.prasetyo@example.com', 'password' => 'karyawan1234', 'name' => 'Dimas Prasetyo', 'nik' => 'EMP-008', 'division' => 'Operasional', 'job_title' => 'Staf Operasional', 'status' => 'aktif', 'joined_at' => '2025-02-17', 'leave_balance' => 12, 'shift' => 'Siang'],
            ['email' => 'rina.wulandari@example.com', 'password' => 'karyawan1234', 'name' => 'Rina Wulandari', 'nik' => 'EMP-009', 'division' => 'SDM', 'job_title' => 'Staf Rekrutmen', 'status' => 'aktif', 'joined_at' => '2023-12-04', 'leave_balance' => 10, 'shift' => 'Kantor'],
            ['email' => 'andre.wijaya@example.com', 'password' => 'karyawan1234', 'name' => 'Andre Wijaya', 'nik' => 'EMP-010', 'division' => 'Teknologi', 'job_title' => 'Administrator Sistem', 'status' => 'nonaktif', 'joined_at' => '2024-10-01', 'leave_balance' => 5, 'shift' => 'Kantor'],
        ];

        $seededUsers = [];

        foreach ($employeeSeeds as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make($item['password']),
                    'role' => 'karyawan',
                    'nik' => $item['nik'],
                    'division_id' => $divisions[$item['division']]->id,
                    'office_location_id' => $office->id,
                    'job_title' => $item['job_title'],
                    'status' => $item['status'],
                    'joined_at' => $item['joined_at'],
                    'leave_balance' => $item['leave_balance'],
                ]
            );

            $seededUsers[$item['email']] = $user;
            $shift = $shifts[$item['shift']];

            for ($day = 1; $day <= 7; $day++) {
                EmployeeShift::updateOrCreate(
                    ['user_id' => $user->id, 'day_of_week' => $day],
                    [
                        'shift_id' => $day <= 5 ? $shift->id : null,
                        'is_off' => $day > 5,
                    ]
                );
            }
        }

        $budi = $seededUsers['karyawan@example.com'];
        $today = Carbon::now($tz)->startOfDay();

        // Seed recent past workdays for Budi so history and dashboard charts have data.
        $pastDays = [];
        $cursor = $today->copy()->subDay();
        while (count($pastDays) < 5) {
            if (! $cursor->isWeekend()) {
                $pastDays[] = $cursor->copy();
            }
            $cursor->subDay();
        }

        $budiSamples = [
            ['status' => 'hadir', 'in' => '07:54', 'out' => '17:05'],
            ['status' => 'terlambat', 'in' => '08:14', 'out' => '17:18'],
            ['status' => 'hadir', 'in' => '07:49', 'out' => '17:02'],
            ['status' => 'izin', 'in' => null, 'out' => null],
            ['status' => 'hadir', 'in' => '07:58', 'out' => '17:00'],
        ];

        foreach ($pastDays as $idx => $date) {
            $sample = $budiSamples[$idx];
            Attendance::updateOrCreate(
                ['user_id' => $budi->id, 'work_date' => $date->toDateString()],
                [
                    'shift_id' => $shifts['Kantor']->id,
                    'office_location_id' => $office->id,
                    'status' => $sample['status'],
                    'clock_in_at' => $sample['in'] ? Carbon::parse($date->toDateString().' '.$sample['in'], $tz) : null,
                    'clock_in_lat' => $sample['in'] ? $office->latitude : null,
                    'clock_in_lng' => $sample['in'] ? $office->longitude : null,
                    'clock_in_accuracy_m' => $sample['in'] ? 12 : null,
                    'clock_in_distance_m' => $sample['in'] ? 18 : null,
                    'clock_out_at' => $sample['out'] ? Carbon::parse($date->toDateString().' '.$sample['out'], $tz) : null,
                    'clock_out_lat' => $sample['out'] ? $office->latitude : null,
                    'clock_out_lng' => $sample['out'] ? $office->longitude : null,
                    'clock_out_accuracy_m' => $sample['out'] ? 15 : null,
                    'clock_out_distance_m' => $sample['out'] ? 22 : null,
                ]
            );
        }

        // Seed sample attendance for other active employees on today's date.
        $todaySamples = [
            'sarah.chen@example.com' => ['status' => 'hadir', 'in' => '06:52', 'out' => '15:04', 'shift' => 'Pagi'],
            'marcus.webb@example.com' => ['status' => 'terlambat', 'in' => '08:17', 'out' => null, 'shift' => 'Kantor'],
            'elena.rodriguez@example.com' => ['status' => 'izin', 'in' => null, 'out' => null, 'shift' => 'Kantor'],
            'james.okonkwo@example.com' => ['status' => 'hadir', 'in' => '06:45', 'out' => '15:12', 'shift' => 'Pagi'],
            'yuki.tanaka@example.com' => ['status' => 'alpa', 'in' => null, 'out' => null, 'shift' => 'Kantor'],
        ];

        foreach ($todaySamples as $email => $sample) {
            $user = $seededUsers[$email];
            Attendance::updateOrCreate(
                ['user_id' => $user->id, 'work_date' => $today->toDateString()],
                [
                    'shift_id' => $shifts[$sample['shift']]->id,
                    'office_location_id' => $office->id,
                    'status' => $sample['status'],
                    'clock_in_at' => $sample['in'] ? Carbon::parse($today->toDateString().' '.$sample['in'], $tz) : null,
                    'clock_in_lat' => $sample['in'] ? $office->latitude : null,
                    'clock_in_lng' => $sample['in'] ? $office->longitude : null,
                    'clock_in_accuracy_m' => $sample['in'] ? 10 : null,
                    'clock_in_distance_m' => $sample['in'] ? 15 : null,
                    'clock_out_at' => $sample['out'] ? Carbon::parse($today->toDateString().' '.$sample['out'], $tz) : null,
                    'clock_out_lat' => $sample['out'] ? $office->latitude : null,
                    'clock_out_lng' => $sample['out'] ? $office->longitude : null,
                    'clock_out_accuracy_m' => $sample['out'] ? 14 : null,
                    'clock_out_distance_m' => $sample['out'] ? 20 : null,
                ]
            );
        }

        $admin = User::where('email', 'admin@example.com')->first();

        LeaveRequest::updateOrCreate(
            ['request_code' => 'REQ-2026-014'],
            [
                'user_id' => $budi->id,
                'type' => 'izin',
                'start_date' => $pastDays[3]->toDateString(),
                'end_date' => $pastDays[3]->toDateString(),
                'days' => 1,
                'reason' => 'Keperluan administrasi keluarga di pagi hari.',
                'status' => 'disetujui',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => $pastDays[3]->copy()->subDay(),
            ]
        );

        LeaveRequest::updateOrCreate(
            ['request_code' => 'REQ-2026-009'],
            [
                'user_id' => $budi->id,
                'type' => 'cuti',
                'start_date' => $today->copy()->subDays(18)->toDateString(),
                'end_date' => $today->copy()->subDays(17)->toDateString(),
                'days' => 2,
                'reason' => 'Cuti tahunan keluarga.',
                'status' => 'disetujui',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => $today->copy()->subDays(20),
            ]
        );
    }
}
