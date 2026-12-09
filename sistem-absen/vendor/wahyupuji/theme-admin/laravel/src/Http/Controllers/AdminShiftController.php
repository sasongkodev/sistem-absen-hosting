<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use WahyuPuji\ThemeAdmin\Models\OfficeLocation;
use WahyuPuji\ThemeAdmin\Models\Shift;

class AdminShiftController extends Controller
{
    public function index(): JsonResponse
    {
        $shifts = Shift::query()
            ->with('division')
            ->orderBy('start_time')
            ->get()
            ->map(function (Shift $shift): array {
                $peopleCount = $shift->employeeShifts()
                    ->where('is_off', false)
                    ->distinct('user_id')
                    ->count('user_id');

                return [
                    'id' => $shift->id,
                    'name' => $shift->name,
                    'startTime' => substr($shift->start_time, 0, 5),
                    'endTime' => substr($shift->end_time, 0, 5),
                    'time' => sprintf('%s - %s', substr($shift->start_time, 0, 5), substr($shift->end_time, 0, 5)),
                    'graceMinutes' => (int) $shift->grace_minutes,
                    'divisionId' => $shift->division_id,
                    'division' => $shift->division?->name ?? 'Semua divisi',
                    'people' => $peopleCount,
                ];
            })
            ->values();

        return response()->json(['data' => $shifts]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'grace_minutes' => ['sometimes', 'integer', 'min:0', 'max:120'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
        ]);

        $shift = Shift::create([
            'name' => trim($validated['name']),
            'start_time' => $validated['start_time'].':00',
            'end_time' => $validated['end_time'].':00',
            'grace_minutes' => $validated['grace_minutes'] ?? 5,
            'division_id' => $validated['division_id'] ?? null,
        ])->load('division');

        return response()->json([
            'data' => [
                'id' => $shift->id,
                'name' => $shift->name,
                'startTime' => substr($shift->start_time, 0, 5),
                'endTime' => substr($shift->end_time, 0, 5),
                'time' => sprintf('%s - %s', substr($shift->start_time, 0, 5), substr($shift->end_time, 0, 5)),
                'graceMinutes' => (int) $shift->grace_minutes,
                'divisionId' => $shift->division_id,
                'division' => $shift->division?->name ?? 'Semua divisi',
                'people' => 0,
            ],
        ], 201);
    }

    public function update(Request $request, Shift $shift): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'start_time' => ['sometimes', 'required', 'date_format:H:i'],
            'end_time' => ['sometimes', 'required', 'date_format:H:i'],
            'grace_minutes' => ['sometimes', 'integer', 'min:0', 'max:120'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
        ]);

        if (isset($validated['start_time'])) {
            $validated['start_time'] .= ':00';
        }
        if (isset($validated['end_time'])) {
            $validated['end_time'] .= ':00';
        }

        $shift->update($validated);
        $shift->load('division');

        return response()->json([
            'data' => [
                'id' => $shift->id,
                'name' => $shift->name,
                'startTime' => substr($shift->start_time, 0, 5),
                'endTime' => substr($shift->end_time, 0, 5),
                'time' => sprintf('%s - %s', substr($shift->start_time, 0, 5), substr($shift->end_time, 0, 5)),
                'graceMinutes' => (int) $shift->grace_minutes,
                'divisionId' => $shift->division_id,
                'division' => $shift->division?->name ?? 'Semua divisi',
            ],
        ]);
    }

    public function officeLocations(): JsonResponse
    {
        $locations = OfficeLocation::query()
            ->orderBy('name')
            ->get()
            ->map(fn (OfficeLocation $office): array => [
                'id' => $office->id,
                'name' => $office->name,
                'address' => $office->address,
                'latitude' => (float) $office->latitude,
                'longitude' => (float) $office->longitude,
                'radiusMeters' => (int) $office->radius_meters,
                'isActive' => (bool) $office->is_active,
            ])
            ->values();

        return response()->json(['data' => $locations]);
    }

    public function storeOfficeLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:50000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $office = OfficeLocation::create([
            'name' => trim($validated['name']),
            'address' => $validated['address'] ?? null,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'radius_meters' => $validated['radius_meters'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'data' => [
                'id' => $office->id,
                'name' => $office->name,
                'address' => $office->address,
                'latitude' => (float) $office->latitude,
                'longitude' => (float) $office->longitude,
                'radiusMeters' => (int) $office->radius_meters,
                'isActive' => (bool) $office->is_active,
            ],
        ], 201);
    }

    public function updateOfficeLocation(Request $request, OfficeLocation $officeLocation): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['sometimes', 'required', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['sometimes', 'required', 'integer', 'min:10', 'max:50000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $officeLocation->update($validated);

        return response()->json([
            'data' => [
                'id' => $officeLocation->id,
                'name' => $officeLocation->name,
                'address' => $officeLocation->address,
                'latitude' => (float) $officeLocation->latitude,
                'longitude' => (float) $officeLocation->longitude,
                'radiusMeters' => (int) $officeLocation->radius_meters,
                'isActive' => (bool) $officeLocation->is_active,
            ],
        ]);
    }
}
