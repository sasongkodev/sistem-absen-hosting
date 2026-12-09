<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;
use WahyuPuji\ThemeAdmin\Http\Requests\StoreLeaveRequest;
use WahyuPuji\ThemeAdmin\Models\LeaveRequest;
use WahyuPuji\ThemeAdmin\Services\AttendanceService;

class EmployeeLeaveController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $requests = LeaveRequest::query()
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (LeaveRequest $item): array => $this->formatLeaveRequest($item))
            ->values();

        return response()->json([
            'leaveBalance' => (int) $user->leave_balance,
            'data' => $requests,
        ]);
    }

    public function store(StoreLeaveRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $tz = $this->attendanceService->timezone();

        $start = Carbon::parse($request->string('start_date')->toString(), $tz)->startOfDay();
        $end = Carbon::parse($request->string('end_date')->toString(), $tz)->startOfDay();
        $days = (int) $start->diffInDays($end) + 1;
        $type = $request->string('type')->toString();

        if ($type === 'cuti' && $days > (int) $user->leave_balance) {
            throw ValidationException::withMessages([
                'start_date' => [
                    sprintf('Sisa cuti tahunan Anda (%d hari) tidak mencukupi untuk %d hari.', $user->leave_balance, $days),
                ],
            ]);
        }

        $leaveRequest = LeaveRequest::create([
            'request_code' => $this->generateRequestCode($start->year),
            'user_id' => $user->id,
            'type' => $type,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'days' => $days,
            'reason' => trim($request->string('reason')->toString()),
            'status' => 'menunggu',
        ]);

        return response()->json([
            'data' => $this->formatLeaveRequest($leaveRequest),
        ], 201);
    }

    public function destroy(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($leaveRequest->user_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak berwenang menghapus pengajuan ini.',
            ], 403);
        }

        if ($leaveRequest->status !== 'menunggu') {
            return response()->json([
                'message' => 'Hanya pengajuan berstatus menunggu yang dapat dibatalkan.',
            ], 422);
        }

        $leaveRequest->delete();

        return response()->json(['message' => 'Pengajuan izin berhasil dibatalkan.']);
    }

    private function generateRequestCode(int $year): string
    {
        $prefix = sprintf('REQ-%d-', $year);
        $latest = LeaveRequest::query()
            ->where('request_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('request_code');

        $nextNumber = 1;
        if (is_string($latest) && preg_match('/(\d+)$/', $latest, $matches) === 1) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('%s%03d', $prefix, $nextNumber);
    }

    /**
     * @return array{id: int, code: string, type: string, startDate: string, endDate: string, days: int, reason: string, status: string}
     */
    private function formatLeaveRequest(LeaveRequest $item): array
    {
        return [
            'id' => $item->id,
            'code' => $item->request_code,
            'type' => $item->type,
            'startDate' => $item->start_date->toDateString(),
            'endDate' => $item->end_date->toDateString(),
            'days' => (int) $item->days,
            'reason' => $item->reason,
            'status' => $item->status,
        ];
    }
}
