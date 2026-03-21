<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\HR_Payroll\HrMaster;

class HrSalaryComponent extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'hr_salary_components';

    protected $fillable = [
        'salary_structure_id',
        'component_id',
        'calculation_type',
        'value',
        'based_on',
        'sort_order',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'sort_order' => 'integer'
    ];

    // Relationships
    public function salaryStructure()
    {
        return $this->belongsTo(HrMaster::class, 'salary_structure_id')
                    ->where('table_for', 'salary_structures');
    }

    public function component()
    {
        return $this->belongsTo(HrMaster::class, 'component_id')
                    ->where('table_for', 'payment_types');
    }

    public function structure()
    {
        return $this->belongsTo(HrMaster::class, 'salary_structure_id')
                    ->where('table_for', 'salary_structures');
    }


    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by_id');
    }

    // Auto-fill created_by, updated_by, deleted_by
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

        static::deleting(function ($model) {
            if (Auth()->check()) {
                $model->deleted_by_id = Auth()->User()->id;
                $model->saveQuietly();
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForStructure($query, $structureId)
    {
        return $query->where('salary_structure_id', $structureId);
    }

    public function scopeAllowances($query)
    {
        return $query->whereHas('component', function($q) {
            $q->where('component_type', 'allowance');
        });
    }

    public function scopeDeductions($query)
    {
        return $query->whereHas('component', function($q) {
            $q->where('component_type', 'deduction');
        });
    }

    // Helper Methods
    public function isPercentage()
    {
        return $this->calculation_type === 'percentage';
    }

    public function isFixed()
    {
        return $this->calculation_type === 'fixed';
    }

    public function getFormattedValue()
    {
        if ($this->isPercentage()) {
            return $this->value . '%';
        }
        return '₹' . number_format($this->value, 2);
    }

    public function calculateAmount($basicPay, $grossPay = null)
    {
        if ($this->isFixed()) {
            return $this->value;
        }

        // Percentage calculation
        if ($this->based_on === 'basic_pay') {
            return ($basicPay * $this->value) / 100;
        } elseif ($this->based_on === 'gross' && $grossPay) {
            return ($grossPay * $this->value) / 100;
        }

        return 0;
    }
}