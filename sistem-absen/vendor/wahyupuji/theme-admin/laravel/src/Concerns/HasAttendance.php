<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Concerns;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use WahyuPuji\ThemeAdmin\Models\Attendance;
use WahyuPuji\ThemeAdmin\Models\Division;
use WahyuPuji\ThemeAdmin\Models\EmployeeShift;
use WahyuPuji\ThemeAdmin\Models\LeaveRequest;
use WahyuPuji\ThemeAdmin\Models\OfficeLocation;

trait HasAttendance
{
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function officeLocation(): BelongsTo
    {
        return $this->belongsTo(OfficeLocation::class);
    }

    public function employeeShifts(): HasMany
    {
        return $this->hasMany(EmployeeShift::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'karyawan';
    }
}
