<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\HR_Payroll\HrMaster;


class UserSalary extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'user_salaries';

    protected $fillable = [
        'user_id',
        'payslip_type_id',
        'salary_structure_id',
        'basic_pay',
        'gross_salary',
        'total_deductions',
        'net_salary',
        'effective_from',
        'effective_to',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
    ];

    protected $casts = [
        'basic_pay'        => 'float',
        'gross_salary'     => 'float',
        'total_deductions' => 'float',
        'net_salary'       => 'float',
        'effective_from'   => 'date',
        'effective_to'     => 'date',
    ];

    /**
     * Get the employee that owns this salary record.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the salary structure from hr_master (table_for = salary_structures).
     */
    public function salaryStructure(): BelongsTo
    {
        return $this->belongsTo(HrMaster::class, 'salary_structure_id');
    }

    public function payslipType(): BelongsTo
    {
        return $this->belongsTo(HrMaster::class, 'payslip_type_id');
    }

    /**
     * Get the user who created this record.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * Get the user who last updated this record.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    /**
     * Get the user who deleted this record.
     */
    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by_id');
    }
}
