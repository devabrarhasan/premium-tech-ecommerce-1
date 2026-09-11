<?php

declare(strict_types=1);

namespace App\Models;

class ProductSpecification extends Model
{
    protected string $table = 'product_specifications';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
        'field_id',
        'value',
        'field_name',
        'field_type',
        'unit',
        'group_name',
        'group_id',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
