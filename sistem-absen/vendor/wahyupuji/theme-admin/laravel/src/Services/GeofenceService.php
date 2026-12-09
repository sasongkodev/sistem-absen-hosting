<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin\Services;

use WahyuPuji\ThemeAdmin\Models\OfficeLocation;

class GeofenceService
{
    private const EARTH_RADIUS_METERS = 6371000.0;

    public function distanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round(self::EARTH_RADIUS_METERS * $c);
    }

    /**
     * @return array{allowed: bool, distance_meters: int, radius_meters: int}
     */
    public function check(float $latitude, float $longitude, OfficeLocation $office): array
    {
        $distance = $this->distanceMeters(
            $latitude,
            $longitude,
            (float) $office->latitude,
            (float) $office->longitude
        );

        $radius = max(1, (int) $office->radius_meters);

        return [
            'allowed' => $distance <= $radius,
            'distance_meters' => $distance,
            'radius_meters' => $radius,
        ];
    }
}
