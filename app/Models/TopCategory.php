<?php

declare(strict_types=1);

namespace App\Models;

class TopCategory extends Model
{
    protected string $table = 'top_categories';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'category_id',
        'title',
        'subtitle',
        'image',
        'custom_url',
        'sort_order',
        'is_active',
        'created_at',
        'updated_at',
        // Virtual/joined fields
        'category_name',
        'category_slug',
    ];

    /**
     * Get effective display title (custom title or category name).
     */
    public function getEffectiveTitle(): string
    {
        if (!empty($this->title)) {
            return (string) $this->title;
        }
        return (string) ($this->category_name ?? 'Category');
    }

    /**
     * Get destination URL (custom URL override or automatic category product link).
     */
    public function getEffectiveUrl(): string
    {
        if (!empty($this->custom_url)) {
            return (string) $this->custom_url;
        }
        $slug = (string) ($this->category_slug ?? '');
        return !empty($slug) ? url('/products?category=' . urlencode($slug)) : url('/products');
    }

    /**
     * Check if slot is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
