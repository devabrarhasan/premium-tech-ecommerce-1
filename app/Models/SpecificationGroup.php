<?php

declare(strict_types=1);

namespace App\Models;

class SpecificationGroup extends Model
{
    protected string $table = 'specification_groups';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'category_id',
        'name',
        'sort_order',
        'category_name',
        'fields_count',
        'fields',
        'created_at',
        'updated_at',
    ];

    public function isGlobal(): bool
    {
        return empty($this->category_id);
    }
}
