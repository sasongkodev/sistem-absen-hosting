<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use WahyuPuji\ThemeAdmin\Database\Seeders\ThemeAdminSeeder;
use WahyuPuji\ThemeAdmin\Models\Attendance;
use WahyuPuji\ThemeAdmin\Models\LeaveRequest;
use WahyuPuji\ThemeAdmin\Models\OfficeLocation;

class ThemeAdminAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Freeze time on a Wednesday right after clock-in opens so rules are deterministic.
        $this->travelToJakarta('2026-12-09 08:02');
        $this->seed(ThemeAdminSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function travelToJakarta(string $datetime): void
    {
        Carbon::setTestNow(Carbon::parse($datetime, 'Asia/Jakarta'));
    }

    /**
     * @return array<string, mixed>
     */
    private function clockPayload(OfficeLocation $office, string $name): array
    {
        return [
            'photo' => UploadedFile::fake()->image($name, 400, 400),
            'latitude' => $office->latitude,
            'longitude' => $office->longitude,
            'accuracy' => 10,
        ];
    }

    public function test_work_hour_windows_lateness_and_overtime(): void
    {
        Storage::fake('local');
        $employee = User::where('email', 'karyawan@example.com')->firstOrFail();
        $office = OfficeLocation::firstOrFail();
        $headers = ['Accept' => 'application/json'];

        $this->travelToJakarta('2026-12-09 07:45');
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-in', $this->clockPayload($office, 'early.jpg'), $headers)
            ->assertStatus(422)
            ->assertJsonValidationErrors('attendance');

        $this->travelToJakarta('2026-12-09 08:20');
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-in', $this->clockPayload($office, 'late.jpg'), $headers)
            ->assertCreated()
            ->assertJsonPath('status', 'terlambat');

        $this->travelToJakarta('2026-12-09 15:30');
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-out', $this->clockPayload($office, 'out-early.jpg'), $headers)
            ->assertStatus(422)
            ->assertJsonValidationErrors('attendance');

        $this->travelToJakarta('2026-12-09 18:15');
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-out', $this->clockPayload($office, 'out-late.jpg'), $headers)
            ->assertOk()
            ->assertJsonPath('record.overtimeMinutes', 75)
            ->assertJsonPath('record.overtime', '1 jam 15 mnt');

        $this->actingAs($employee)
            ->getJson('/api/employee/dashboard')
            ->assertOk()
            ->assertJsonPath('today.overtimeMinutes', 75)
            ->assertJsonPath('workHours.clockInStart', '08:00')
            ->assertJsonPath('workHours.clockOutStart', '16:00')
            ->assertJsonPath('workHours.clockOutEnd', '17:00')
            ->assertJsonStructure(['serverTime', 'timezone']);
    }

    public function test_clock_out_within_normal_window_has_no_overtime(): void
    {
        Storage::fake('local');
        $employee = User::where('email', 'karyawan@example.com')->firstOrFail();
        $office = OfficeLocation::firstOrFail();
        $headers = ['Accept' => 'application/json'];

        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-in', $this->clockPayload($office, 'in.jpg'), $headers)
            ->assertCreated()
            ->assertJsonPath('status', 'hadir');

        $this->travelToJakarta('2026-12-09 16:45');
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-out', $this->clockPayload($office, 'out.jpg'), $headers)
            ->assertOk()
            ->assertJsonPath('record.overtimeMinutes', 0);
    }

    public function test_spa_shell_renders_with_csrf_meta_and_published_assets(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('name="csrf-token"', false);
        $response->assertSee('id="root"', false);
    }

    public function test_login_me_and_logout_flow(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();

        $this->postJson('/api/login', [
            'email' => 'karyawan@example.com',
            'password' => 'salah-password',
        ])->assertStatus(422);

        $login = $this->postJson('/api/login', [
            'email' => 'karyawan@example.com',
            'password' => 'karyawan1234',
        ]);

        $login->assertOk()
            ->assertJsonPath('email', 'karyawan@example.com')
            ->assertJsonPath('role', 'karyawan')
            ->assertJsonPath('division', 'Teknologi');

        $this->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('email', 'karyawan@example.com');

        $this->postJson('/api/logout')->assertOk();

        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_role_middleware_separates_admin_and_employee_endpoints(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $employee = User::where('email', 'karyawan@example.com')->firstOrFail();

        $this->getJson('/api/admin/dashboard')->assertUnauthorized();
        $this->getJson('/api/employee/dashboard')->assertUnauthorized();

        $this->actingAs($employee)->getJson('/api/admin/dashboard')->assertForbidden();
        $this->actingAs($employee)->getJson('/api/employee/dashboard')->assertOk();

        $this->actingAs($admin)->getJson('/api/employee/dashboard')->assertForbidden();
        $this->actingAs($admin)->getJson('/api/admin/dashboard')->assertOk();
    }

    public function test_clock_in_enforces_geofence_prevents_duplicates_and_stores_private_photo(): void
    {
        Storage::fake('local');
        config(['theme-admin.enforce_geofence' => true]);

        $employee = User::where('email', 'karyawan@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $office = OfficeLocation::firstOrFail();

        // When geofence enforcement is enabled, far coordinates must be rejected.
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-in', [
                'photo' => UploadedFile::fake()->image('selfie-far.jpg', 400, 400),
                'latitude' => -6.917464,
                'longitude' => 107.619123,
                'accuracy' => 12,
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('location');

        // Coordinates inside office radius succeed and store the photo privately.
        $clockIn = $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-in', [
                'photo' => UploadedFile::fake()->image('selfie-in.jpg', 400, 400),
                'latitude' => $office->latitude,
                'longitude' => $office->longitude,
                'accuracy' => 10,
            ], ['Accept' => 'application/json']);

        $clockIn->assertCreated()
            ->assertJsonStructure(['time', 'status', 'distanceMeters', 'record']);

        $attendance = Attendance::where('user_id', $employee->id)
            ->whereNotNull('clock_in_photo_path')
            ->latest('id')
            ->firstOrFail();

        Storage::disk('local')->assertExists($attendance->clock_in_photo_path);

        // Duplicate clock-in on the same date is blocked.
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-in', [
                'photo' => UploadedFile::fake()->image('selfie-dup.jpg', 400, 400),
                'latitude' => $office->latitude,
                'longitude' => $office->longitude,
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('attendance');

        // Clock-out succeeds once and blocks a second attempt.
        $this->travelToJakarta('2026-12-09 16:30');
        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-out', [
                'photo' => UploadedFile::fake()->image('selfie-out.jpg', 400, 400),
                'latitude' => $office->latitude,
                'longitude' => $office->longitude,
                'accuracy' => 15,
            ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonStructure(['time', 'status', 'distanceMeters']);

        $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-out', [
                'photo' => UploadedFile::fake()->image('selfie-out-dup.jpg', 400, 400),
                'latitude' => $office->latitude,
                'longitude' => $office->longitude,
            ], ['Accept' => 'application/json'])
            ->assertStatus(422);

        // Private photo endpoint is restricted to administrators.
        $this->actingAs($employee)
            ->get("/api/admin/attendances/{$attendance->id}/photo?type=in")
            ->assertForbidden();

        $this->actingAs($admin)
            ->get("/api/admin/attendances/{$attendance->id}/photo?type=in")
            ->assertOk();
    }

    public function test_clock_in_allows_any_location_in_testing_mode_while_recording_coordinates(): void
    {
        Storage::fake('local');
        config(['theme-admin.enforce_geofence' => false]);

        $employee = User::where('email', 'karyawan@example.com')->firstOrFail();

        $response = $this->actingAs($employee)
            ->post('/api/employee/attendance/clock-in', [
                'photo' => UploadedFile::fake()->image('selfie-anywhere.jpg', 400, 400),
                'latitude' => -6.917464,
                'longitude' => 107.619123,
                'accuracy' => 18,
            ], ['Accept' => 'application/json']);

        $response->assertCreated();
        $this->assertGreaterThan(1000, (int) $response->json('distanceMeters'));

        $attendance = Attendance::where('user_id', $employee->id)
            ->whereNotNull('clock_in_photo_path')
            ->latest('id')
            ->firstOrFail();

        $this->assertEqualsWithDelta(-6.917464, (float) $attendance->clock_in_lat, 0.0001);
        $this->assertEqualsWithDelta(107.619123, (float) $attendance->clock_in_lng, 0.0001);
    }

    public function test_employee_history_schedule_and_leave_request_lifecycle(): void
    {
        $employee = User::where('email', 'karyawan@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $initialBalance = (int) $employee->leave_balance;

        $this->actingAs($employee)
            ->getJson('/api/employee/attendance/history?status=hadir')
            ->assertOk()
            ->assertJsonStructure(['data']);

        $this->actingAs($employee)
            ->getJson('/api/employee/schedule')
            ->assertOk()
            ->assertJsonCount(7, 'data');

        // Employee submits a 2-day annual leave request.
        $created = $this->actingAs($employee)
            ->postJson('/api/employee/leave-requests', [
                'type' => 'cuti',
                'start_date' => '2026-12-21',
                'end_date' => '2026-12-22',
                'reason' => 'Keperluan keluarga di akhir tahun.',
            ]);

        $created->assertCreated()
            ->assertJsonPath('data.days', 2)
            ->assertJsonPath('data.status', 'menunggu');

        $leaveId = $created->json('data.id');

        // Admin approves the leave request and balance is decremented atomically.
        $this->actingAs($admin)
            ->patchJson("/api/admin/leave-requests/{$leaveId}", [
                'status' => 'disetujui',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'disetujui');

        $this->assertSame($initialBalance - 2, (int) $employee->fresh()->leave_balance);

        // Approved leave can no longer be cancelled by employee.
        $this->actingAs($employee)
            ->deleteJson("/api/employee/leave-requests/{$leaveId}")
            ->assertStatus(422);

        // Pending leave can be cancelled by its owner.
        $pending = LeaveRequest::create([
            'request_code' => 'REQ-2026-999',
            'user_id' => $employee->id,
            'type' => 'izin',
            'start_date' => '2026-12-28',
            'end_date' => '2026-12-28',
            'days' => 1,
            'reason' => 'Keperluan pribadi singkat.',
            'status' => 'menunggu',
        ]);

        $this->actingAs($employee)
            ->deleteJson("/api/employee/leave-requests/{$pending->id}")
            ->assertOk();

        $this->assertDatabaseMissing('leave_requests', ['id' => $pending->id]);
    }

    public function test_admin_employee_crud_and_report_exports(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $created = $this->actingAs($admin)
            ->postJson('/api/admin/employees', [
                'name' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@example.com',
                'nik' => 'EMP-099',
                'job_title' => 'QA Engineer',
            ]);

        $created->assertCreated()
            ->assertJsonPath('data.name', 'Nadia Kusuma');

        $employeeId = $created->json('data.id');

        $this->actingAs($admin)
            ->putJson("/api/admin/employees/{$employeeId}", [
                'status' => 'nonaktif',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'nonaktif');

        $this->actingAs($admin)
            ->deleteJson("/api/admin/employees/{$employeeId}")
            ->assertOk();

        $csv = $this->actingAs($admin)
            ->get('/api/admin/reports/export?type=monthly&format=csv');

        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));

        $xlsx = $this->actingAs($admin)
            ->get('/api/admin/reports/export?type=all&format=xlsx');

        $xlsx->assertOk();
        $this->assertStringContainsString(
            'spreadsheetml.sheet',
            (string) $xlsx->headers->get('content-type')
        );
        $this->assertStringStartsWith('PK', (string) $xlsx->streamedContent());

        $employeeXlsx = $this->actingAs($admin)
            ->get('/api/admin/reports/export?type=employees&format=xlsx');
        $employeeXlsx->assertOk();
        $this->assertStringStartsWith('PK', (string) $employeeXlsx->streamedContent());

        $pdf = $this->actingAs($admin)
            ->get('/api/admin/reports/export?type=leave&format=pdf');

        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', (string) $pdf->getContent());

        // Employees cannot download reports.
        $employee = User::where('email', 'karyawan@example.com')->firstOrFail();
        $this->actingAs($employee)
            ->get('/api/admin/reports/export?type=all&format=xlsx')
            ->assertForbidden();
    }
}
