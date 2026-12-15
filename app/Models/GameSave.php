<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameSave extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'slot_name',
        'version',
        'turn_number',
        'resources',
        'sanity_state',
        'r2_path',
        'checksum',
        'file_size',
    ];

    protected function casts(): array
    {
        return [
            'resources' => 'array',
            'sanity_state' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(SaveSnapshot::class);
    }
}
