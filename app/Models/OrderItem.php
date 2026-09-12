<?php

declare(strict_types=1);

namespace App\Models;

class OrderItem extends Model
{
    protected string $table = 'order_items';

    protected array $fillable = [
        'id',
        'order_id',
        'product_id',
        'variant_id',
        'product_name',
        'sku',
        'price',
        'variant_info',
        'quantity',
        'subtotal',
        'thumbnail',
        'created_at',
    ];

    public function formattedPrice(): string
    {
        return '৳' . number_format((float) ($this->attributes['price'] ?? 0), 0);
    }

    public function formattedSubtotal(): string
    {
        return '৳' . number_format((float) ($this->attributes['subtotal'] ?? 0), 0);
    }
}
