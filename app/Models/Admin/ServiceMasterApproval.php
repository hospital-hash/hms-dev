<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Admin\SOC_service;

class ServiceMasterApproval extends Model
{
    protected $table = 'service_master_approval';

    protected $fillable = [
        'uuid',
        'action',
        'requested_by_id',
        'requested_by_name',
        'approved_by_id',
        'approved_by_name',
        'remarks',
        'approved_at',
        'status',
        'old_service_master',
        'new_service_master',
        'old_soc_services',
        'new_soc_services',
    ];

    protected $casts = [
        'approved_at'        => 'datetime',
        'old_service_master' => 'array',
        'new_service_master' => 'array',
        'old_soc_services'   => 'array',
        'new_soc_services'   => 'array',
    ];

    // ─── Status Constants ────────────────────────────────────────

    const STATUS_PENDING  = 0;
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    const STATUS_DELETED  = 3;

    // ─── Action Constants ────────────────────────────────────────

    const ACTION_STORE  = 'store';
    const ACTION_UPDATE = 'update';
    const ACTION_DELETE = 'delete';

    // ─── Auto-generate UUID on create ───────────────────────────

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    // ─── Relationships ───────────────────────────────────────────

    public function serviceMasters()
    {
        return $this->hasMany(Service_master::class, 'service_master_approval_id');
    }

    public function socServices()
    {
        return $this->hasMany(Soc_Service::class, 'service_master_approval_id');
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_APPROVED, self::STATUS_REJECTED]);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING  => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_DELETED  => 'Deleted',
            default               => 'Unknown',
        };
    }

    public function isPending(): bool  { return $this->status === self::STATUS_PENDING; }
    public function isApproved(): bool { return $this->status === self::STATUS_APPROVED; }
    public function isRejected(): bool { return $this->status === self::STATUS_REJECTED; }
}

