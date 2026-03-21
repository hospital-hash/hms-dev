<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\{
    User,
    UserLeave
};
use App\Models\HR_Payroll\HrSalaryComponent;



class HrMaster extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'hr_masters';

    protected $fillable = [
        'foreign_table',
        'foreign_id',
        'table_for',
        'title',
        'days',           
        'is_required',
        'type',
        'status',
        'sort_order',
        'meta_data',
        'created_by_id',
        'updated_by_id'
    ];
    protected $casts = [
        'meta_data' => 'array',
        'is_required' => 'boolean' 
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function deletedBy()  // ← ADD THIS
    {
        return $this->belongsTo(User::class, 'deleted_by_id');
    }

    // Auto-fill created_by, updated_by, and deleted_by
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (Auth()->check()) {
                $model->created_by_id = Auth()->User()->id;
                $model->updated_by_id = Auth()->User()->id;
            }
        });

        static::updating(function ($model) {
            if (Auth()->check()) {
                $model->updated_by_id = Auth()->User()->id;
            }
        });

        static::deleting(function ($model) {  // ← ADD THIS
            if (Auth()->check()) {
                $model->deleted_by_id = Auth()->User()->id;
                $model->saveQuietly(); // Save without triggering events
            }
        });
    }


    /**
     * Users who have this leave type allocated
     * (Only works for leave_type masters)
     */
    public function leaveUsers()
    {
        return $this->belongsToMany(
            User::class,
            'user_leaves',
            'leave_type_id',
            'user_id'
        )
        ->withPivot([
            'allocated_days',
            'used_days',
            'remaining_days',
            'carry_forward',
            'valid_from',
            'valid_to',
            'status',
            'created_at',
            'updated_at'
        ])
        ->withTimestamps();
    }

    /**
     * Get all user leave allocations for this leave type
     */
    public function userLeaveAllocations()
    {
        return $this->hasMany(UserLeave::class, 'leave_type_id');
    }

    /**
     * Scope to get only leave type masters
     */
    public function scopeLeaveTypes($query)
    {
        return $query->where('table_for', 'leave_type');
    }
    /**
     * Salary components for this structure
     * (Only for salary_structure type)
     */
    public function salaryComponents()
    {
        return $this->hasMany(HrSalaryComponent::class, 'salary_structure_id');
    }

    /**
     * Get active salary components
    */
    public function activeSalaryComponents()
    {
        return $this->hasMany(HrSalaryComponent::class, 'salary_structure_id')
                    ->where('status', 'active')
                    ->orderBy('sort_order');
    }

    /* ======================
     | Query Scopes
     ======================*/
    public function scopeForType($query, $type)
    {
        return $query->where('table_for', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
