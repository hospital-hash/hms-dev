<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Role_module extends Model
{
    protected $table = 'role_modules';

    protected $fillable = ['role_id', 'parent_id', 'name'];

    /**
     * Recursive children — loads all depths automatically
     */
    public function children()
    {
        // return $this->hasMany(Role_module::class, 'parent_id', 'id')
        //             ->with('children');
        return $this->hasMany(Role_module::class, 'parent_id')
                    ->with('children');
    }

    /**
     * Parent module
     */
    public function parent()
    {
        return $this->belongsTo(Role_module::class, 'parent_id');
    }

    /**
     * Check if this module has children
     */
    public function hasChildren(): bool
    {
        return $this->children->isNotEmpty();
    }
}