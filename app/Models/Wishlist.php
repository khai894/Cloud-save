<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'product_sku',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
