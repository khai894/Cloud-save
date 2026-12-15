<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TamperLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'slot_name',
        'reason',
        'rule_code',
        'severity',
        'action_taken',
        'ip_address',
        'user_agent',
        'request_id',
        'payload_snippet',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
