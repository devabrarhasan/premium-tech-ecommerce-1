<?php

declare(strict_types=1);

namespace App\Models;

class Review extends Model
{
    protected string $table = 'reviews';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
        'user_id',
        'customer_name',
        'rating',
        'title',
        'comment',
        'is_verified_purchase',
        'status',
        'product_name',
        'product_slug',
        'product_thumbnail',
        'created_at',
        'updated_at',
    ];

    public function isVerified(): bool
    {
        return (bool) ($this->attributes['is_verified_purchase'] ?? false);
    }
}
