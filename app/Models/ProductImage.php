<?php

declare(strict_types=1);

namespace App\Models;

class ProductImage extends Model
{
    protected string $table = 'product_images';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
        'image_path',
        'alt_text',
        'sort_order',
        'is_primary',
        'created_at',
        'updated_at',
    ];
}
