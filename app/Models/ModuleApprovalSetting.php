<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Role_module;

class ModuleApprovalSetting extends Model
{
    protected $table = 'module_approval_settings';

    protected $fillable = [
        'role_id',
        'module_id',
        'module_name',
        'is_approval_active',
    ];

    protected $casts = [
        'is_approval_active' => 'boolean',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function module()
    {
        return $this->belongsTo(Role_module::class, 'module_id');
    }

    // ─── Helper ──────────────────────────────────────────────────

    /**
     * Check if approval is active for a given role + module
     *
     * Usage: ModuleApprovalSetting::isActive($roleId, 'service_master')
     */
    public static function isActive(int $roleId, string $moduleName): bool
    {
        $setting = self::where('role_id', $roleId)
                       ->where('module_name', $moduleName)
                       ->first();

        // If no setting found, default to TRUE (approval required)
        return $setting ? $setting->is_approval_active : true;
    }
}