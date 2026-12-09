<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'shift_id',
        'office_location_id',
        'work_date',
        'status',
        'clock_in_at',
        'clock_in_lat',
        'clock_in_lng',
        'clock_in_accuracy_m',
        'clock_in_distance_m',
        'clock_in_photo_path',
        'clock_out_at',
        'clock_out_lat',
        'clock_out_lng',
        'clock_out_accuracy_m',
        'clock_out_distance_m',
        'clock_out_photo_path',
        'overtime_minutes',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'clock_in_at' => 'datetime',
            'clock_in_lat' => 'float',
            'clock_in_lng' => 'float',
            'clock_in_accuracy_m' => 'integer',
            'clock_in_distance_m' => 'integer',
            'clock_out_at' => 'datetime',
            'clock_out_lat' => 'float',
            'clock_out_lng' => 'float',
            'clock_out_accuracy_m' => 'integer',
            'clock_out_distance_m' => 'integer',
            'overtime_minutes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function officeLocation(): BelongsTo
    {
        return $this->belongsTo(OfficeLocation::class);
    }
}
