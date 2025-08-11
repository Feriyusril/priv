<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSite extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'radius_meters',
        'supervisor_id',
        'active',
        'description',
        'working_hours',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'active' => 'boolean',
        'working_hours' => 'array',
    ];

    /**
     * Get the supervisor for this job site.
     */
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Get the users assigned to this job site.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_job_sites')
                    ->withPivot('assigned_at', 'unassigned_at')
                    ->withTimestamps();
    }

    /**
     * Get the attendances for this job site.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Calculate distance from given coordinates.
     */
    public function distanceFrom(float $latitude, float $longitude): float
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($latitude);
        $lonTo = deg2rad($longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Check if coordinates are within geofence.
     */
    public function isWithinGeofence(float $latitude, float $longitude): bool
    {
        $distance = $this->distanceFrom($latitude, $longitude);
        return $distance <= $this->radius_meters;
    }

    /**
     * Scope for active job sites.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
