<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_site_id',
        'type',
        'timestamp',
        'timezone',
        'latitude',
        'longitude',
        'accuracy',
        'distance_from_site',
        'method',
        'photo_url',
        'notes',
        'device_info',
        'ip_address',
        'status',
        'validation_notes',
        'validated_by',
        'validated_at',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'distance_from_site' => 'decimal:2',
        'device_info' => 'array',
        'validated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the attendance.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the job site for this attendance.
     */
    public function jobSite()
    {
        return $this->belongsTo(JobSite::class);
    }

    /**
     * Get the user who validated this attendance.
     */
    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    /**
     * Scope for check-ins.
     */
    public function scopeCheckIns($query)
    {
        return $query->where('type', 'check_in');
    }

    /**
     * Scope for check-outs.
     */
    public function scopeCheckOuts($query)
    {
        return $query->where('type', 'check_out');
    }

    /**
     * Scope for valid attendances.
     */
    public function scopeValid($query)
    {
        return $query->where('status', 'valid');
    }

    /**
     * Scope for today's attendances.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('timestamp', Carbon::today());
    }

    /**
     * Scope for date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('timestamp', [$startDate, $endDate]);
    }

    /**
     * Check if attendance is late.
     */
    public function isLate(): bool
    {
        if ($this->type !== 'check_in') {
            return false;
        }

        $workingHours = $this->jobSite->working_hours;
        if (!$workingHours || !isset($workingHours['start'])) {
            return false;
        }

        $expectedTime = Carbon::parse($workingHours['start']);
        $actualTime = $this->timestamp->format('H:i');

        return $actualTime > $expectedTime->format('H:i');
    }

    /**
     * Get formatted timestamp for display.
     */
    public function getFormattedTimestampAttribute(): string
    {
        return $this->timestamp->format('d/m/Y H:i:s');
    }

    /**
     * Get working hours for the day.
     */
    public function getWorkingHoursAttribute(): ?float
    {
        $checkIn = static::where('user_id', $this->user_id)
                        ->where('job_site_id', $this->job_site_id)
                        ->where('type', 'check_in')
                        ->whereDate('timestamp', $this->timestamp->toDateString())
                        ->first();

        $checkOut = static::where('user_id', $this->user_id)
                         ->where('job_site_id', $this->job_site_id)
                         ->where('type', 'check_out')
                         ->whereDate('timestamp', $this->timestamp->toDateString())
                         ->first();

        if (!$checkIn || !$checkOut) {
            return null;
        }

        return $checkOut->timestamp->diffInHours($checkIn->timestamp, true);
    }
}
