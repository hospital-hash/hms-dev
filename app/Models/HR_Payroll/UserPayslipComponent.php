<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\HR_Payroll\HrMaster;



class UserPayslipComponent extends Model
{
    use HasFactory;

    use SoftDeletes;

    protected $table = 'user_payslip_components';

    protected $fillable = [
        'payslip_id',
        'salary_component_id',
        'component_type',
        'calculation_type',
        'value',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
    ];

    protected $casts = [
        'value' => 'float',
    ];

    /**
     * Get the payslip this component belongs to.
     */
    public function payslip(): BelongsTo
    {
        return $this->belongsTo(UserPayslip::class, 'payslip_id');
    }

    /**
     * Get the original salary component (snapshot reference).
     */
    public function salaryComponent(): BelongsTo
    {
        return $this->belongsTo(HrMaster::class, 'salary_component_id');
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
