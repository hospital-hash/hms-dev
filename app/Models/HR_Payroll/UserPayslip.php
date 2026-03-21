<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\HR_Payroll\HrMaster;

class UserPayslip extends Model
{
    use HasFactory;

    use SoftDeletes;

    protected $table = 'user_payslips';

    protected $fillable = [
        'user_id',
        'salary_structure_id',
        'payslip_month',
        'basic_pay',
        'gross_salary',
        'total_allowances',
        'total_deductions',
        'total_overtime',
        'total_commission',
        'total_loan_deduction',
        'net_salary',
        'status',
        'approved_by_id',
        'paid_at',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
    ];

    protected $casts = [
        'payslip_month'         => 'date',
        'basic_pay'             => 'float',
        'gross_salary'          => 'float',
        'total_allowances'      => 'float',
        'total_deductions'      => 'float',
        'total_overtime'        => 'float',
        'total_commission'      => 'float',
        'total_loan_deduction'  => 'float',
        'net_salary'            => 'float',
        'paid_at'               => 'datetime',
    ];

    /**
     * Get the user (employee) that owns this payslip.
     */
    public function user(): BelongsTo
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

    /**
     * Get all component snapshots for this payslip.
     */
    public function components(): HasMany
    {
        return $this->hasMany(UserPayslipComponent::class, 'payslip_id');
    }

    /**
     * Get the user who approved this payslip.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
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
