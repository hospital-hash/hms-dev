<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'user_id',
        'attendance_date',
        'check_in_time',
        'check_out_time',
        'check_in_datetime',
        'check_out_datetime',
        'working_hours',
        'status',
        'late_minutes',
        'early_out_minutes',
        'overtime_minutes',
        'remarks',
        'check_in_ip',
        'check_out_ip',
        'is_manual',
        'marked_by_id',
        'created_by_id',
        'updated_by_id'
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'check_in_datetime' => 'datetime',
        'check_out_datetime' => 'datetime',
        'working_hours' => 'decimal:2',
        'is_manual' => 'boolean',
        'late_minutes' => 'integer',
        'early_out_minutes' => 'integer',
        'overtime_minutes' => 'integer'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    // Auto-fill and calculations
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (Auth()->check() && !$model->created_by_id) {
                $model->created_by_id = Auth()->User()->id;
                $model->updated_by_id = Auth()->User()->id;
            }
        });

        static::updating(function ($model) {
            if (Auth()->check() && !$model->updated_by_id) {
                $model->updated_by_id = Auth()->User()->id;
            }
            
            // Auto-calculate working hours when check-out is added
            if ($model->isDirty('check_out_datetime') && $model->check_in_datetime && $model->check_out_datetime) {
                $model->calculateWorkingHours();
            }
        });
    }

    // Calculate working hours, late, overtime
    public function calculateWorkingHours()
    {
        if (!$this->check_in_datetime || !$this->check_out_datetime) {
            return;
        }

        $checkIn = Carbon::parse($this->check_in_datetime);
        $checkOut = Carbon::parse($this->check_out_datetime);

        // Calculate total working hours
        $totalMinutes = $checkOut->diffInMinutes($checkIn);
        $this->working_hours = round($totalMinutes / 60, 2);

        // Office timings (You can make this configurable)
        $officeStartTime = Carbon::parse($this->attendance_date . ' 09:00:00');
        $officeEndTime = Carbon::parse($this->attendance_date . ' 18:00:00');
        $gracePeriodMinutes = 15;

        // Calculate late minutes
        if ($checkIn->greaterThan($officeStartTime->addMinutes($gracePeriodMinutes))) {
            $this->late_minutes = $checkIn->diffInMinutes($officeStartTime);
        } else {
            $this->late_minutes = 0;
        }

        // Calculate early out minutes
        if ($checkOut->lessThan($officeEndTime)) {
            $this->early_out_minutes = $officeEndTime->diffInMinutes($checkOut);
        } else {
            $this->early_out_minutes = 0;
        }

        // Calculate overtime
        if ($checkOut->greaterThan($officeEndTime)) {
            $this->overtime_minutes = $checkOut->diffInMinutes($officeEndTime);
        } else {
            $this->overtime_minutes = 0;
        }

        // Determine status
        if ($this->late_minutes > $gracePeriodMinutes) {
            $this->status = 'late';
        } elseif ($this->working_hours < 4) {
            $this->status = 'half_day';
        } else {
            $this->status = 'present';
        }
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('attendance_date', today());
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('attendance_date', $date);
    }

    public function scopePresent($query)
    {
        return $query->whereIn('status', ['present', 'late', 'half_day']);
    }

    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    // Helper Methods
    public function hasCheckedIn()
    {
        return !is_null($this->check_in_datetime);
    }

    public function hasCheckedOut()
    {
        return !is_null($this->check_out_datetime);
    }

    public function isComplete()
    {
        return $this->hasCheckedIn() && $this->hasCheckedOut();
    }

    public function getFormattedWorkingHours()
    {
        if (!$this->working_hours) {
            return '0h 0m';
        }

        $hours = floor($this->working_hours);
        $minutes = round(($this->working_hours - $hours) * 60);

        return "{$hours}h {$minutes}m";
    }
}
