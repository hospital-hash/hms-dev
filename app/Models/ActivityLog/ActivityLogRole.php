<?php

namespace App\Models\ActivityLog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLogRole extends Model
{
    use HasFactory;

     protected $table = 'activity_log_roles';

    protected $fillable = [
        'action',
        'target_code',
        'target_name',
        'details',
        'center_code',
        'performed_by_id',
        'performed_by_name',
        'ip_address',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'details' => 'array',
    ];
}
