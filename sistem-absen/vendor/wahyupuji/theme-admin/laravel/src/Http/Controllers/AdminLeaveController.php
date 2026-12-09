<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use WahyuPuji\ThemeAdmin\Models\LeaveRequest;

class AdminLeaveController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = LeaveRequest::query()
            ->with(['user.division', 'reviewer'])
            ->orderByDesc('created_at');

        $status = $request->query('status');
        if (is_string($status) && in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        $items = $query->get()->map(fn (LeaveRequest $item): array => [
            'id' => $item->id,
            'code' => $item->request_code,
            'employeeName' => $item->user?->name ?? '-',
            'division' => $item->user?->division?->name ?? '-',
            'type' => $item->type,
            'startDate' => $item->start_date->toDateString(),
            'endDate' => $item->end_date->toDateString(),
            'days' => (int) $item->days,
            'reason' => $item->reason,
            'status' => $item->status,
            'reviewedBy' => $item->reviewer?->name,
            'reviewedAt' => $item->reviewed_at?->toIso8601String(),
        ])->values();

        return response()->json(['data' => $items]);
    }

    public function update(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
        ]);

        if ($leaveRequest->status !== 'menunggu') {
            return response()->json([
                'message' => 'Pengajuan ini sudah diproses sebelumnya.',
            ], 422);
        }

        /** @var User $admin */
        $admin = $request->user();

        DB::transaction(function () use ($leaveRequest, $validated, $admin): void {
            $leaveRequest->update([
                'status' => $validated['status'],
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            // Annual leave approval deducts balance atomically with the status change.
            if ($validated['status'] === 'disetujui' && $leaveRequest->type === 'cuti') {
                $employee = User::query()->lockForUpdate()->find($leaveRequest->user_id);
                if ($employee) {
                    $employee->update([
                        'leave_balance' => max(0, (int) $employee->leave_balance - (int) $leaveRequest->days),
                    ]);
                }
            }
        });

        $leaveRequest->refresh()->load(['user.division', 'reviewer']);

        return response()->json([
            'data' => [
                'id' => $leaveRequest->id,
                'code' => $leaveRequest->request_code,
                'employeeName' => $leaveRequest->user?->name ?? '-',
                'division' => $leaveRequest->user?->division?->name ?? '-',
                'type' => $leaveRequest->type,
                'startDate' => $leaveRequest->start_date->toDateString(),
                'endDate' => $leaveRequest->end_date->toDateString(),
                'days' => (int) $leaveRequest->days,
                'reason' => $leaveRequest->reason,
                'status' => $leaveRequest->status,
                'reviewedBy' => $leaveRequest->reviewer?->name,
                'reviewedAt' => $leaveRequest->reviewed_at?->toIso8601String(),
            ],
        ]);
    }
}
