<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SSOToken extends Model
{
    use HasFactory;

    protected $table = 'sso_tokens';

    protected $fillable = [
        'token',
        'user_id',
        'expires_at',
        'used',
        'used_at'
    ];

    protected $casts = [
        'used' => 'boolean',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    // Relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Generate new SSO token
    public static function generateForUser($userId)
    {
        $token = Str::random(64);

        return self::create([
            'token'       => $token,
            'user_id'     => $userId,
            'expires_at'  => Carbon::now()->addMinutes(config('sso.token_lifetime', 10)),
            'used'        => false,
        ]);
    }

    // Validate token
    public static function validateToken($token)
    {
        return self::where('token', $token)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();
    }

    // Mark token used
    public function markUsed()
    {
        $this->used = true;
        $this->used_at = now();
        $this->save();
    }

    // Cleanup expired tokens
    public static function cleanup()
    {
        return self::where('expires_at', '<', now())->delete();
    }
}
