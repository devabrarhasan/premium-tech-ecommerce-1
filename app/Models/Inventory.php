<?php

declare(strict_types=1);

namespace App\Models;

class Inventory extends Model
{
    protected string $table = 'inventory';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
        'variant_id',
        'sku',
        'quantity',
        'low_stock_threshold',
        'status',
        'product_name',
        'product_slug',
        'product_thumbnail',
        'product_price',
        'category_name',
        'variant_name',
        'created_at',
        'updated_at',
    ];

    public function isInStock(): bool
    {
        return $this->status === 'in_stock' && (int) $this->quantity > (int) $this->low_stock_threshold;
    }

    public function isLowStock(): bool
    {
        $qty = (int) $this->quantity;
        $defaultThreshold = function_exists('setting') ? (int) setting('default_stock_threshold', 5) : 5;
        $threshold = (int) ($this->low_stock_threshold ?? ($defaultThreshold > 0 ? $defaultThreshold : 5));
        return $qty > 0 && $qty <= $threshold;
    }

    public function isOutOfStock(): bool
    {
        return (int) $this->quantity <= 0 || $this->status === 'out_of_stock';
    }
}
