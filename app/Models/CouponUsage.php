<?php

declare(strict_types=1);

namespace App\Models;

class CouponUsage extends Model
{
    protected string $table = 'coupon_usages';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'coupon_id',
        'user_id',
        'order_id',
        'discount_amount',
        'used_at',
    ];
}
