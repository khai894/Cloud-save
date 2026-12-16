<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_code',
        'customer_name',
        'email',
        'phone',
        'address',
        'items',
        'total_vnd',
        'paid_amount',
        'status',
        'sepay_transaction_id',
        'sepay_reference_code',
        'sepay_gateway',
        'sepay_payload',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'sepay_payload' => 'array',
            'total_vnd' => 'integer',
            'paid_amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sepayQrUrl(): string
    {
        $amountDue = $this->paid_amount > 0 && $this->paid_amount < $this->total_vnd
            ? $this->total_vnd - $this->paid_amount
            : $this->total_vnd;

        $query = http_build_query([
            'acc' => config('sepay.account_number'),
            'bank' => config('sepay.bank'),
            'amount' => $amountDue,
            'des' => $this->order_code,
            'template' => config('sepay.qr_template', 'compact'),
        ]);

        return 'https://qr.sepay.vn/img?' . $query;
    }
}
