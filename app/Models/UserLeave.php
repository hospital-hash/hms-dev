<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\HR_Payroll\HrMaster;

class UserLeave extends Model
{
    use HasFactory;

    protected $table = 'user_leaves';

    protected $fillable = [
        'user_id',
        'leave_type_id',
        'allocated_days',
        'used_days',
        'remaining_days',
        'carry_forward',
        'valid_from',
        'valid_to',
        'status',
        'created_by_id',
        'updated_by_id'
    ];

    protected $casts = [
        'carry_forward' => 'boolean',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'allocated_days' => 'integer',
        'used_days' => 'integer',
        'remaining_days' => 'integer'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(HrMaster::class, 'leave_type_id')
                    ->where('table_for', 'leave_types');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    // Auto-fill created_by and updated_by
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (Auth()->check()) {
                $model->created_by_id = Auth()->User()->id;
                $model->updated_by_id = Auth()->User()->id;
            }
            
            // Auto-calculate remaining days
            if ($model->remaining_days === 0 || $model->remaining_days === null) {
                $model->remaining_days = $model->allocated_days - $model->used_days;
            }
        });

        static::updating(function ($model) {
            if (Auth()->check()) {
                $model->updated_by_id = Auth()->User()->id;
            }
            
            // Auto-recalculate remaining days when allocated or used days change
            if ($model->isDirty(['allocated_days', 'used_days'])) {
                $model->remaining_days = $model->allocated_days - $model->used_days;
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForLeaveType($query, $leaveTypeId)
    {
        return $query->where('leave_type_id', $leaveTypeId);
    }

    // Helper Methods
    public function hasRemainingDays()
    {
        return $this->remaining_days > 0;
    }

    public function isExpired()
    {
        return $this->valid_to && $this->valid_to->isPast();
    }

    public function isActive()
    {
        return $this->status === 'active' && 
               (!$this->valid_to || $this->valid_to->isFuture());
    }
}
