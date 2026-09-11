<?php

declare(strict_types=1);

namespace App\Models;

class TestProduct extends Model
{
    protected string $table = 'products';
    protected array $fillable = ['id', 'name', 'slug', 'sku', 'price', 'stock', 'specs'];
}
