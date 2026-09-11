<?php

declare(strict_types=1);

namespace App\Models;

class Brand extends Model
{
    protected string $table = 'brands';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'name',
        'slug',
        'logo',
        'description',
        'website',
        'is_featured',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
        'product_count',
        'created_at',
        'updated_at',
    ];

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isFeatured(): bool
    {
        return (bool) $this->is_featured;
    }
}
