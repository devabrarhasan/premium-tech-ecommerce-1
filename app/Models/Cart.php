<?php

declare(strict_types=1);

namespace App\Models;

class Cart extends Model
{
    protected string $table = 'carts';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'user_id',
        'session_id',
        'coupon_code',
        'discount_amount',
        'created_at',
        'updated_at',
    ];
}
