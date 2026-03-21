<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SsoClient extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sso_clients';

    protected $fillable = [
        'name',
        'type',
        'port',
        'url',
        'client_key',
        'client_secret',
        'redirect_url',
        'callback_url',
        'webhook_url',
        'is_active',
    ];
}
