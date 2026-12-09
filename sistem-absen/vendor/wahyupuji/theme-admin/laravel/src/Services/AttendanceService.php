<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use WahyuPuji\ThemeAdmin\Models\Attendance;
use WahyuPuji\ThemeAdmin\Models\EmployeeShift;
use WahyuPuji\ThemeAdmin\Models\OfficeLocation;
use WahyuPuji\ThemeAdmin\Models\Shift;

class AttendanceService
{
    private const DAY_FULL = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    private const DAY_SHORT = [
        1 => 'Sen',
        2 => 'Sel',
        3 => 'Rab',
        4 => 'Kam',
        5 => 'Jum',
        6 => 'Sab',
        7 => 'Min',
    ];

    private const MONTH_FULL = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    private const MONTH_SHORT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public function __construct(
        private readonly GeofenceService $geofence
    ) {}

    public function timezone(): string
    {
        return (string) config('theme-admin.timezone', 'Asia/Jakarta');
    }

    public function now(): Carbon
    {
        return Carbon::now($this->timezone());
    }

    public function resolveOfficeLocation(User $user): ?OfficeLocation
    {
        $user->loadMissing('officeLocation');

        if ($user->officeLocation && $user->officeLocation->is_active) {
            return $user->officeLocation;
        }

        return OfficeLocation::query()->where('is_active', true)->first();
    }

    public function resolveShiftForDate(User $user, Carbon $date): ?Shift
    {
        $employeeShift = EmployeeShift::query()
            ->with('shift')
            ->where('user_id', $user->id)
            ->where('day_of_week', $date->dayOfWeekIso)
            ->first();

        if ($employeeShift) {
            return $employeeShift->is_off ? null : $employeeShift->shift;
        }

        return Shift::query()->where('name', 'Kantor')->first() ?? Shift::query()->first();
    }

    public function clockIn(
        User $user,
        UploadedFile $photo,
        float $latitude,
        float $longitude,
        ?int $accuracyMeters
    ): Attendance {
        $now = $this->now();
        $workDate = $now->toDateString();

        $existing = Attendance::query()
            ->where('user_id', $user->id)
            ->whereDate('work_date', $workDate)
            ->first();

        if ($existing && $existing->clock_in_at !== null) {
            throw ValidationException::withMessages([
                'attendance' => ['Anda sudah mencatat jam masuk hari ini.'],
            ]);
        }

        $clockInStart = $this->todayAt($now, $this->workHours()['clockInStart']);
        if ($now->lt($clockInStart)) {
            throw ValidationException::withMessages([
                'attendance' => [sprintf('Absen masuk baru dibuka pukul %s WIB.', $this->workHours()['clockInStart'])],
            ]);
        }

        $office = $this->resolveOfficeLocation($user);
        $distanceMeters = null;

        if ($office) {
            $check = $this->geofence->check($latitude, $longitude, $office);
            $distanceMeters = $check['distance_meters'];

            if (config('theme-admin.enforce_geofence', false) && ! $check['allowed']) {
                throw ValidationException::withMessages([
                    'location' => [
                        sprintf(
                            'Lokasi Anda berada %d meter dari %s (maksimal %d meter).',
                            $check['distance_meters'],
                            $office->name,
                            $check['radius_meters']
                        ),
                    ],
                ]);
            }
        }

        $shift = $this->resolveShiftForDate($user, $now);
        $status = $this->determineClockInStatus($now);
        $photoPath = $this->storePrivatePhoto($photo, $user->id, 'in', $now);

        if ($existing) {
            $existing->update([
                'shift_id' => $shift?->id ?? $existing->shift_id,
                'office_location_id' => $office?->id,
                'status' => $status,
                'clock_in_at' => $now,
                'clock_in_lat' => $latitude,
                'clock_in_lng' => $longitude,
                'clock_in_accuracy_m' => $accuracyMeters,
                'clock_in_distance_m' => $distanceMeters,
                'clock_in_photo_path' => $photoPath,
            ]);

            return $existing->fresh(['shift', 'officeLocation']);
        }

        return Attendance::create([
            'user_id' => $user->id,
            'shift_id' => $shift?->id,
            'office_location_id' => $office?->id,
            'work_date' => $workDate,
            'status' => $status,
            'clock_in_at' => $now,
            'clock_in_lat' => $latitude,
            'clock_in_lng' => $longitude,
            'clock_in_accuracy_m' => $accuracyMeters,
            'clock_in_distance_m' => $distanceMeters,
            'clock_in_photo_path' => $photoPath,
        ])->load(['shift', 'officeLocation']);
    }

    public function clockOut(
        User $user,
        UploadedFile $photo,
        float $latitude,
        float $longitude,
        ?int $accuracyMeters
    ): Attendance {
        $now = $this->now();
        $workDate = $now->toDateString();

        $attendance = Attendance::query()
            ->where('user_id', $user->id)
            ->whereDate('work_date', $workDate)
            ->first();

        if (! $attendance || $attendance->clock_in_at === null) {
            throw ValidationException::withMessages([
                'attendance' => ['Anda belum mencatat jam masuk hari ini.'],
            ]);
        }

        if ($attendance->clock_out_at !== null) {
            throw ValidationException::withMessages([
                'attendance' => ['Anda sudah mencatat jam keluar hari ini.'],
            ]);
        }

        $clockOutStart = $this->todayAt($now, $this->workHours()['clockOutStart']);
        if ($now->lt($clockOutStart)) {
            throw ValidationException::withMessages([
                'attendance' => [sprintf('Absen pulang baru dibuka pukul %s WIB.', $this->workHours()['clockOutStart'])],
            ]);
        }

        $office = $this->resolveOfficeLocation($user);
        $distanceMeters = null;

        if ($office) {
            $check = $this->geofence->check($latitude, $longitude, $office);
            $distanceMeters = $check['distance_meters'];

            if (config('theme-admin.enforce_geofence', false) && ! $check['allowed']) {
                throw ValidationException::withMessages([
                    'location' => [
                        sprintf(
                            'Lokasi Anda berada %d meter dari %s (maksimal %d meter).',
                            $check['distance_meters'],
                            $office->name,
                            $check['radius_meters']
                        ),
                    ],
                ]);
            }
        }

        $photoPath = $this->storePrivatePhoto($photo, $user->id, 'out', $now);

        $attendance->update([
            'clock_out_at' => $now,
            'clock_out_lat' => $latitude,
            'clock_out_lng' => $longitude,
            'clock_out_accuracy_m' => $accuracyMeters,
            'clock_out_distance_m' => $distanceMeters,
            'clock_out_photo_path' => $photoPath,
            'overtime_minutes' => $this->calculateOvertimeMinutes($now),
        ]);

        return $attendance->fresh(['shift', 'officeLocation']);
    }

    /**
     * @return array{clockInStart: string, lateAfter: string, clockOutStart: string, clockOutEnd: string}
     */
    public function workHours(): array
    {
        $config = (array) config('theme-admin.work_hours', []);
        $clockInStart = (string) ($config['clock_in_start'] ?? '08:00');
        $tolerance = (int) ($config['late_tolerance_minutes'] ?? 5);

        return [
            'clockInStart' => $clockInStart,
            'lateAfter' => Carbon::createFromFormat('H:i', $clockInStart)->addMinutes($tolerance)->format('H:i'),
            'clockOutStart' => (string) ($config['clock_out_start'] ?? '16:00'),
            'clockOutEnd' => (string) ($config['clock_out_end'] ?? '17:00'),
        ];
    }

    public function determineClockInStatus(Carbon $now): string
    {
        $lateAfter = $this->todayAt($now, $this->workHours()['lateAfter']);

        return $now->gt($lateAfter) ? 'terlambat' : 'hadir';
    }

    public function calculateOvertimeMinutes(Carbon $clockOutAt): int
    {
        $clockOutEnd = $this->todayAt($clockOutAt, $this->workHours()['clockOutEnd']);

        if ($clockOutAt->lte($clockOutEnd)) {
            return 0;
        }

        return (int) floor($clockOutEnd->diffInMinutes($clockOutAt, true));
    }

    public function formatOvertime(int $minutes): string
    {
        if ($minutes <= 0) {
            return '-';
        }

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        if ($hours === 0) {
            return sprintf('%d mnt', $rest);
        }

        return $rest === 0 ? sprintf('%d jam', $hours) : sprintf('%d jam %d mnt', $hours, $rest);
    }

    private function todayAt(Carbon $reference, string $time): Carbon
    {
        return Carbon::parse($reference->copy()->timezone($this->timezone())->toDateString().' '.$time, $this->timezone());
    }

    public function formatFullDate(Carbon $date): string
    {
        return sprintf(
            '%s, %d %s %d',
            self::DAY_FULL[$date->dayOfWeekIso],
            $date->day,
            self::MONTH_FULL[$date->month],
            $date->year
        );
    }

    public function formatShortDate(Carbon $date): string
    {
        return sprintf(
            '%s, %d %s %d',
            self::DAY_SHORT[$date->dayOfWeekIso],
            $date->day,
            self::MONTH_SHORT[$date->month],
            $date->year
        );
    }

    public function formatSimpleDate(Carbon $date): string
    {
        return sprintf(
            '%02d %s %d',
            $date->day,
            self::MONTH_SHORT[$date->month],
            $date->year
        );
    }

    public function formatTime(?Carbon $timestamp): ?string
    {
        if (! $timestamp) {
            return null;
        }

        return $timestamp->copy()->timezone($this->timezone())->format('H:i');
    }

    public function formatShiftRange(?Shift $shift): string
    {
        if (! $shift) {
            return 'Libur';
        }

        return sprintf(
            '%s - %s WIB',
            substr($shift->start_time, 0, 5),
            substr($shift->end_time, 0, 5)
        );
    }

    private function storePrivatePhoto(UploadedFile $photo, int $userId, string $direction, Carbon $now): string
    {
        $disk = (string) config('theme-admin.photo_disk', 'local');
        $directory = sprintf('attendances/%s/%s', $now->format('Y'), $now->format('m'));
        $extension = $photo->getClientOriginalExtension() ?: 'jpg';
        $filename = sprintf('u%d_%s_%s_%s.%s', $userId, $now->format('Ymd_His'), $direction, Str::lower(Str::random(6)), $extension);

        return (string) $photo->storeAs($directory, $filename, $disk);
    }
}
