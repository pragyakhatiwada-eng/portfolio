<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'book_title',
        'author',
        'price',
        'status',
        'customer_name',
        'phone',
        'delivery_address',
        'payment_method',
        'payment_status',
        'transaction_id',
        'esewa_transaction_uuid',
        'esewa_reference_code',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
