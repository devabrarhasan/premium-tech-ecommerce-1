<?php

declare(strict_types=1);

namespace App\Models;

class RecentlyViewed extends Model
{
    protected string $table = 'recently_viewed';

    protected array $fillable = [
        'id',
        'user_id',
        'product_id',
        'viewed_at',
    ];
}
