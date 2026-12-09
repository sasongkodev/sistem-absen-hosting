<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use WahyuPuji\ThemeAdmin\Models\EmployeeShift;
use WahyuPuji\ThemeAdmin\Services\AttendanceService;

class EmployeeScheduleController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $now = $this->attendanceService->now();
        $todayString = $now->toDateString();
        $weekStart = $now->copy()->startOfWeek();

        $office = $this->attendanceService->resolveOfficeLocation($user);
        $locationName = $office?->name ?? 'Kantor Pusat';

        $shiftsByDay = EmployeeShift::query()
            ->with('shift')
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('day_of_week');

        $schedule = [];

        for ($offset = 0; $offset < 7; $offset++) {
            $date = $weekStart->copy()->addDays($offset);
            $dayOfWeek = $date->dayOfWeekIso;
            $assigned = $shiftsByDay->get($dayOfWeek);

            $isOff = $assigned ? $assigned->is_off : $dayOfWeek > 5;
            $shift = $isOff ? null : ($assigned?->shift ?? $this->attendanceService->resolveShiftForDate($user, $date));

            $note = $date->toDateString() === $todayString
                ? 'Hari ini'
                : ($isOff ? 'Libur' : 'Hari kerja');

            $schedule[] = [
                'id' => $date->toDateString(),
                'dayDate' => $this->attendanceService->formatShortDate($date),
                'shift' => $isOff ? 'Libur akhir pekan' : ($shift?->name ?? 'Reguler'),
                'hours' => $isOff ? '-' : $this->attendanceService->formatShiftRange($shift),
                'location' => $isOff ? '-' : $locationName,
                'note' => $note,
            ];
        }

        return response()->json(['data' => $schedule]);
    }
}
