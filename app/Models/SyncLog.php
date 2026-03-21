<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type',
        'entity_id',
        'action',
        'target_system',
        'status',
        'request_payload',
        'response_payload',
        'error_message',
        'retry_count',
        'synced_at',
    ];

    protected $casts = [
        'synced_at' => 'datetime',
    ];

    // Mark as success
    public function markSuccess($response = null)
    {
        $this->update([
            'status' => 'success',
            'response_payload' => $response ? json_encode($response) : null,
            'synced_at' => now(),
        ]);
    }

    // Mark as failed
    public function markFailed($error)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $error,
            'retry_count' => $this->retry_count + 1,
        ]);
    }

    // Scope for failed syncs
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // Scope for pending syncs
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}