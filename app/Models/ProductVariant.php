<?php

declare(strict_types=1);

namespace App\Models;

class ProductVariant extends Model
{
    protected string $table = 'product_variants';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
        'name',
        'sku',
        'price',
        'sale_price',
        'stock',
        'image',
        'status',
        'created_at',
        'updated_at',
    ];

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function hasDiscount(): bool
    {
        return !empty($this->sale_price) && (float) $this->sale_price > 0 && (float) $this->sale_price < (float) $this->price;
    }

    public function effectivePrice(): float
    {
        return $this->hasDiscount() ? (float) $this->sale_price : (float) $this->price;
    }
}
