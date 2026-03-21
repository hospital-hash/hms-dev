<?php

namespace App\Models\HR_Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;


class HrOvertime extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'hr_overtime';

    protected $fillable = [
        'user_id',
        'title',
        'number_of_days',
        'hours',
        'rate',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
    ];

    protected $casts = [
        'number_of_days' => 'integer',
        'hours'          => 'float',
        'rate'           => 'float',
    ];

    /**
     * Get the user that owns this overtime record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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

    /**
     * Calculate total overtime amount (hours * rate).
     */
    public function getTotalAmountAttribute(): float
    {
        return $this->hours * $this->rate;
    }
}
