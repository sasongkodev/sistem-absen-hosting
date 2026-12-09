<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use WahyuPuji\ThemeAdmin\Models\Division;
use WahyuPuji\ThemeAdmin\Models\EmployeeShift;
use WahyuPuji\ThemeAdmin\Models\OfficeLocation;
use WahyuPuji\ThemeAdmin\Models\Shift;
use WahyuPuji\ThemeAdmin\Services\AttendanceService;

class AdminEmployeeController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function divisions(): JsonResponse
    {
        return response()->json([
            'divisions' => Division::query()->orderBy('name')->get(['id', 'name']),
            'offices' => OfficeLocation::query()->orderBy('name')->get(['id', 'name', 'radius_meters']),
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $query = User::query()
            ->with(['division', 'officeLocation'])
            ->where('role', 'karyawan')
            ->orderBy('name');

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        $division = trim((string) $request->query('division', ''));
        if ($division !== '') {
            $query->whereHas('division', fn ($q) => $q->where('name', $division));
        }

        $status = trim((string) $request->query('status', ''));
        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        $employees = $query->get()
            ->map(fn (User $user): array => $this->formatEmployee($user))
            ->values();

        return response()->json(['data' => $employees]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
            'nik' => ['nullable', 'string', 'max:32', 'unique:users,nik'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'office_location_id' => ['nullable', 'integer', 'exists:office_locations,id'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:aktif,nonaktif'],
            'joined_at' => ['nullable', 'date'],
            'leave_balance' => ['sometimes', 'integer', 'min:0', 'max:60'],
        ]);

        $officeId = $validated['office_location_id'] ?? OfficeLocation::query()->where('is_active', true)->value('id');

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'password' => Hash::make($validated['password'] ?? 'karyawan1234'),
            'role' => 'karyawan',
            'nik' => $validated['nik'] ?? null,
            'division_id' => $validated['division_id'] ?? null,
            'office_location_id' => $officeId,
            'job_title' => $validated['job_title'] ?? null,
            'status' => $validated['status'] ?? 'aktif',
            'joined_at' => $validated['joined_at'] ?? now()->toDateString(),
            'leave_balance' => $validated['leave_balance'] ?? 12,
        ]);

        $defaultShift = Shift::query()->where('name', 'Kantor')->first() ?? Shift::query()->first();
        if ($defaultShift) {
            for ($day = 1; $day <= 7; $day++) {
                EmployeeShift::create([
                    'user_id' => $user->id,
                    'shift_id' => $day <= 5 ? $defaultShift->id : null,
                    'day_of_week' => $day,
                    'is_off' => $day > 5,
                ]);
            }
        }

        $user->load(['division', 'officeLocation']);

        return response()->json(['data' => $this->formatEmployee($user)], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'nik' => ['nullable', 'string', 'max:32', Rule::unique('users', 'nik')->ignore($user->id)],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'office_location_id' => ['nullable', 'integer', 'exists:office_locations,id'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:aktif,nonaktif'],
            'joined_at' => ['nullable', 'date'],
            'leave_balance' => ['sometimes', 'integer', 'min:0', 'max:60'],
        ]);

        if (array_key_exists('email', $validated)) {
            $validated['email'] = Str::lower(trim($validated['email']));
        }

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);
        $user->load(['division', 'officeLocation']);

        return response()->json(['data' => $this->formatEmployee($user)]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($request->user()?->id === $user->id) {
            return response()->json([
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ], 422);
        }

        $user->delete();

        return response()->json(['message' => 'Data karyawan berhasil dihapus.']);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatEmployee(User $user): array
    {
        $joinedLabel = $user->joined_at instanceof Carbon
            ? $this->attendanceService->formatSimpleDate($user->joined_at)
            : '-';

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'nik' => $user->nik ?? '-',
            'divisionId' => $user->division_id,
            'division' => $user->division?->name ?? '-',
            'officeLocationId' => $user->office_location_id,
            'officeLocation' => $user->officeLocation?->name ?? '-',
            'role' => $user->job_title ?? 'Karyawan',
            'joined' => $joinedLabel,
            'joinedAt' => $user->joined_at?->toDateString(),
            'leaveBalance' => (int) $user->leave_balance,
            'status' => $user->status === 'nonaktif' ? 'nonaktif' : 'aktif',
        ];
    }
}
