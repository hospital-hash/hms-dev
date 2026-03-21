<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\HR_Payroll\HrMaster;

class HrLoan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'hr_loans';

    protected $fillable = [
        'user_id',
        'loan_option_id',
        'title',
        'type',
        'amount',
        'reason',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    /**
     * Get the user (employee) that owns this loan record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the loan option from hr_master.
     */
    public function loanOption(): BelongsTo
    {
        return $this->belongsTo(HrMaster::class, 'loan_option_id');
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
