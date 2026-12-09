<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use WahyuPuji\ThemeAdmin\Http\Requests\ClockAttendanceRequest;
use WahyuPuji\ThemeAdmin\Models\Attendance;
use WahyuPuji\ThemeAdmin\Services\AttendanceService;

class EmployeeAttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function dashboard(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $now = $this->attendanceService->now();
        $todayDate = $now->toDateString();

        $todayRecord = Attendance::query()
            ->with('shift')
            ->where('user_id', $user->id)
            ->whereDate('work_date', $todayDate)
            ->first();

        $office = $this->attendanceService->resolveOfficeLocation($user);

        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();

        $monthAttendances = Attendance::query()
            ->where('user_id', $user->id)
            ->whereBetween('work_date', [$monthStart, $monthEnd])
            ->get();

        $presentDays = $monthAttendances->whereIn('status', ['hadir', 'terlambat'])->count();
        $lateDays = $monthAttendances->where('status', 'terlambat')->count();

        $history = Attendance::query()
            ->with('shift')
            ->where('user_id', $user->id)
            ->orderByDesc('work_date')
            ->limit(5)
            ->get()
            ->map(fn (Attendance $item): array => $this->formatHistoryItem($item))
            ->values();

        return response()->json([
            'today' => [
                'dateLabel' => $this->attendanceService->formatFullDate($now),
                'shiftLabel' => sprintf(
                    '%s - %s WIB',
                    $this->attendanceService->workHours()['clockInStart'],
                    $this->attendanceService->workHours()['clockOutStart']
                ),
                'clockIn' => $this->attendanceService->formatTime($todayRecord?->clock_in_at),
                'clockOut' => $this->attendanceService->formatTime($todayRecord?->clock_out_at),
                'status' => $todayRecord?->status,
                'overtimeMinutes' => (int) ($todayRecord?->overtime_minutes ?? 0),
            ],
            'serverTime' => $now->getTimestampMs(),
            'timezone' => $this->attendanceService->timezone(),
            'workHours' => $this->attendanceService->workHours(),
            'summary' => [
                'presentDays' => $presentDays,
                'lateDays' => $lateDays,
                'leaveBalance' => (int) $user->leave_balance,
                'workDaysTotal' => $this->countWorkdaysInMonth($now),
            ],
            'office' => $office ? [
                'id' => $office->id,
                'name' => $office->name,
                'address' => $office->address,
                'latitude' => (float) $office->latitude,
                'longitude' => (float) $office->longitude,
                'radiusMeters' => (int) $office->radius_meters,
            ] : null,
            'enforceGeofence' => (bool) config('theme-admin.enforce_geofence', false),
            'history' => $history,
        ]);
    }

    public function clockIn(ClockAttendanceRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $accuracy = $request->filled('accuracy') ? (int) round((float) $request->input('accuracy')) : null;

        $attendance = $this->attendanceService->clockIn(
            $user,
            $request->file('photo'),
            (float) $request->input('latitude'),
            (float) $request->input('longitude'),
            $accuracy
        );

        return response()->json([
            'time' => $this->attendanceService->formatTime($attendance->clock_in_at),
            'status' => $attendance->status,
            'distanceMeters' => $attendance->clock_in_distance_m,
            'record' => $this->formatHistoryItem($attendance),
        ], 201);
    }

    public function clockOut(ClockAttendanceRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $accuracy = $request->filled('accuracy') ? (int) round((float) $request->input('accuracy')) : null;

        $attendance = $this->attendanceService->clockOut(
            $user,
            $request->file('photo'),
            (float) $request->input('latitude'),
            (float) $request->input('longitude'),
            $accuracy
        );

        return response()->json([
            'time' => $this->attendanceService->formatTime($attendance->clock_out_at),
            'status' => $attendance->status,
            'distanceMeters' => $attendance->clock_out_distance_m,
            'record' => $this->formatHistoryItem($attendance),
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $status = $request->query('status');

        $query = Attendance::query()
            ->with('shift')
            ->where('user_id', $user->id)
            ->orderByDesc('work_date');

        if (is_string($status) && in_array($status, ['hadir', 'terlambat', 'izin', 'alpa'], true)) {
            $query->where('status', $status);
        }

        $items = $query->limit(60)->get()
            ->map(fn (Attendance $item): array => $this->formatHistoryItem($item))
            ->values();

        return response()->json(['data' => $items]);
    }

    /**
     * @return array{id: string, date: string, shift: string, clockIn: string, clockOut: string, status: string, overtime: string, overtimeMinutes: int}
     */
    private function formatHistoryItem(Attendance $item): array
    {
        $workDate = $item->work_date instanceof Carbon
            ? $item->work_date
            : Carbon::parse((string) $item->work_date, $this->attendanceService->timezone());

        $shiftLabel = $item->shift
            ? sprintf('%s (%s)', $item->shift->name, substr($item->shift->start_time, 0, 5))
            : 'Reguler (08:00)';

        return [
            'id' => $workDate->toDateString(),
            'date' => $this->attendanceService->formatShortDate($workDate),
            'shift' => $shiftLabel,
            'clockIn' => $this->attendanceService->formatTime($item->clock_in_at) ?? '-',
            'clockOut' => $this->attendanceService->formatTime($item->clock_out_at) ?? '-',
            'status' => $item->status,
            'overtime' => $this->attendanceService->formatOvertime((int) $item->overtime_minutes),
            'overtimeMinutes' => (int) $item->overtime_minutes,
        ];
    }

    private function countWorkdaysInMonth(Carbon $date): int
    {
        $cursor = $date->copy()->startOfMonth();
        $end = $date->copy()->endOfMonth();
        $count = 0;

        while ($cursor->lte($end)) {
            if (! $cursor->isWeekend()) {
                $count++;
            }
            $cursor->addDay();
        }

        return $count;
    }
}
