<?php

declare(strict_types=1);

namespace App\Models;

class Category extends Model
{
    protected string $table = 'categories';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'banner',
        'is_featured',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
        'parent_name',
        'product_count',
        'subcategory_count',
        'created_at',
        'updated_at',
    ];

    public function isSubcategory(): bool
    {
        return !empty($this->parent_id);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isFeatured(): bool
    {
        return (bool) $this->is_featured;
    }
}
