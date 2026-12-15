<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaveSnapshot extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'game_save_id',
        'version',
        'turn_number',
        'r2_path',
        'checksum',
        'note',
        'is_milestone',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'is_milestone' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function gameSave(): BelongsTo
    {
        return $this->belongsTo(GameSave::class);
    }
}
