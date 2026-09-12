<?php

declare(strict_types=1);

namespace App\Models;

class WishlistItem extends Model
{
    protected string $table = 'wishlist_items';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'wishlist_id',
        'product_id',
        'created_at',
        'product_name',
        'product_slug',
        'product_sku',
        'product_price',
        'product_sale_price',
        'product_stock',
        'product_thumbnail',
        'product_rating',
        'category_name',
        'brand_name',
    ];
}
