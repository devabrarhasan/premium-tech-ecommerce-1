<?php

declare(strict_types=1);

namespace App\Models;

class CartItem extends Model
{
    protected string $table = 'cart_items';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'cart_id',
        'product_id',
        'variant_id',
        'quantity',
        'price',
        'created_at',
        'updated_at',
        'product_name',
        'product_slug',
        'product_sku',
        'product_thumbnail',
        'product_stock',
        'category_name',
        'brand_name',
        'variant_name',
        'variant_sku',
    ];
}
