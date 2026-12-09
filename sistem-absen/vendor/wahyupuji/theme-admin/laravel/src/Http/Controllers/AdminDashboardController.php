<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use WahyuPuji\ThemeAdmin\Models\Attendance;
use WahyuPuji\ThemeAdmin\Models\LeaveRequest;
use WahyuPuji\ThemeAdmin\Services\AttendanceService;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function index(): JsonResponse
    {
        $now = $this->attendanceService->now();
        $todayDate = $now->toDateString();

        $totalEmployees = User::query()
            ->where('role', 'karyawan')
            ->where('status', 'aktif')
            ->count();

        $todayRecords = Attendance::query()
            ->with(['user.division'])
            ->whereDate('work_date', $todayDate)
            ->orderByDesc('clock_in_at')
            ->get();

        $hadir = $todayRecords->where('status', 'hadir')->count();
        $terlambat = $todayRecords->where('status', 'terlambat')->count();
        $izin = $todayRecords->where('status', 'izin')->count();
        $recordedAlpa = $todayRecords->where('status', 'alpa')->count();
        $unrecorded = max(0, $totalEmployees - $todayRecords->count());
        $alpa = $recordedAlpa + $unrecorded;

        $pendingLeaves = LeaveRequest::query()
            ->where('status', 'menunggu')
            ->count();

        $workdays = $this->recentWorkdays($now, 12);
        $seriesStart = $workdays[0]->toDateString();
        $seriesEnd = $workdays[count($workdays) - 1]->toDateString();

        $grouped = Attendance::query()
            ->whereBetween('work_date', [$seriesStart, $seriesEnd])
            ->get()
            ->groupBy(fn (Attendance $item): string => $item->work_date instanceof Carbon
                ? $item->work_date->toDateString()
                : (string) $item->work_date
            );

        $series = [];
        foreach ($workdays as $day) {
            $key = $day->toDateString();
            $rows = $grouped->get($key, collect());
            $dayPresent = $rows->whereIn('status', ['hadir', 'terlambat'])->count();
            $series[] = [
                'date' => $key,
                'label' => $day->format('d/m'),
                'present' => $dayPresent,
                'hadir' => $rows->where('status', 'hadir')->count(),
                'terlambat' => $rows->where('status', 'terlambat')->count(),
                'izin' => $rows->where('status', 'izin')->count(),
                'alpa' => max(0, $totalEmployees - $rows->whereIn('status', ['hadir', 'terlambat', 'izin'])->count()),
                'rate' => $totalEmployees > 0 ? (int) round(($dayPresent / $totalEmployees) * 100) : 0,
            ];
        }

        $recent = $todayRecords->take(10)->map(fn (Attendance $item): array => [
            'id' => $item->id,
            'name' => $item->user?->name ?? '-',
            'division' => $item->user?->division?->name ?? '-',
            'clockIn' => $this->attendanceService->formatTime($item->clock_in_at) ?? 'Belum absen',
            'clockOut' => $item->clock_out_at
                ? $this->attendanceService->formatTime($item->clock_out_at)
                : ($item->clock_in_at ? 'Belum pulang' : 'Belum absen'),
            'status' => $item->status,
            'hasClockInPhoto' => $item->clock_in_photo_path !== null,
            'hasClockOutPhoto' => $item->clock_out_photo_path !== null,
        ])->values();

        return response()->json([
            'dateLabel' => $this->attendanceService->formatFullDate($now),
            'summary' => [
                'totalEmployees' => $totalEmployees,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'izin' => $izin,
                'alpa' => $alpa,
                'pendingLeaves' => $pendingLeaves,
            ],
            'series' => $series,
            'recent' => $recent,
        ]);
    }

    /**
     * @return list<Carbon>
     */
    private function recentWorkdays(Carbon $today, int $count): array
    {
        $days = [];
        $cursor = $today->copy()->startOfDay();

        while (count($days) < $count) {
            if (! $cursor->isWeekend()) {
                $days[] = $cursor->copy();
            }
            $cursor->subDay();
        }

        return array_reverse($days);
    }
}
