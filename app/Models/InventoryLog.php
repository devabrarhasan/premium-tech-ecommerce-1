<?php

declare(strict_types=1);

namespace App\Models;

class InventoryLog extends Model
{
    protected string $table = 'inventory_logs';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
        'variant_id',
        'admin_id',
        'order_id',
        'change_type',
        'quantity_change',
        'previous_stock',
        'current_stock',
        'reason',
        'product_name',
        'sku',
        'variant_name',
        'admin_name',
        'created_at',
    ];

    public function isAddition(): bool
    {
        return (int) $this->quantity_change > 0;
    }

    public function formattedChange(): string
    {
        $val = (int) $this->quantity_change;
        return $val > 0 ? "+{$val}" : (string) $val;
    }
}
