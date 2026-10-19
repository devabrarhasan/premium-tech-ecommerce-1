<?php

declare(strict_types=1);

namespace App\Models;

class Product extends Model
{
    protected string $table = 'products';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'sale_price',
        'stock',
        'low_stock_threshold',
        'thumbnail',
        'status',
        'is_featured',
        'is_bestseller',
        'rating',
        'reviews_count',
        'views_count',
        'sales_count',
        'colors',
        'is_mobile',
        'specifications',
        'video',
        'warranty',
        'meta_title',
        'meta_description',
        'category_name',
        'category_slug',
        'brand_name',
        'brand_slug',
        'tagline',
        'custom_image',
        'feature1_title',
        'feature1_subtitle',
        'feature1_icon',
        'feature2_title',
        'feature2_subtitle',
        'feature2_icon',
        'feature3_title',
        'feature3_subtitle',
        'feature3_icon',
        'real_review_count',
        'real_rating',
        'gallery_images',
        'created_at',
        'updated_at',
    ];

    public function colors(): array
    {
        if (empty($this->colors)) {
            return [];
        }
        if (is_array($this->colors)) {
            return $this->colors;
        }
        $decoded = json_decode((string) $this->colors, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function hasColors(): bool
    {
        return !empty($this->colors());
    }

    public function isMobile(): bool
    {
        return !empty($this->is_mobile);
    }

    public function specifications(): array
    {
        if (empty($this->specifications)) {
            return [];
        }
        if (is_array($this->specifications)) {
            return $this->specifications;
        }
        $decoded = json_decode((string) $this->specifications, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function hasVideo(): bool
    {
        return !empty($this->video);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }

    public function isOutOfStock(): bool
    {
        return (int) $this->stock <= 0 || $this->status === 'out_of_stock';
    }

    public function isLowStock(): bool
    {
        $defaultThreshold = function_exists('setting') ? (int) setting('default_stock_threshold', 5) : 5;
        $threshold = (int) ($this->low_stock_threshold ?? ($defaultThreshold > 0 ? $defaultThreshold : 5));
        $currentStock = (int) $this->stock;
        return $currentStock > 0 && $currentStock <= $threshold;
    }

    public function isFeatured(): bool
    {
        return (bool) $this->is_featured;
    }

    public function isBestseller(): bool
    {
        return (bool) $this->is_bestseller;
    }

    public function isNew(bool $requirePublished = false): bool
    {
        if ($requirePublished && $this->status !== 'published') {
            return false;
        }

        if (empty($this->created_at)) {
            return false;
        }

        $createdAtTimestamp = strtotime((string) $this->created_at);
        if ($createdAtTimestamp === false) {
            return false;
        }

        // 48 hours = 48 * 3600 = 172800 seconds
        return (time() - $createdAtTimestamp) <= 172800;
    }

    public function hasDiscount(): bool
    {
        return !empty($this->sale_price) && (float) $this->sale_price > 0 && (float) $this->sale_price < (float) $this->price;
    }

    public function effectivePrice(): float
    {
        return $this->hasDiscount() ? (float) $this->sale_price : (float) $this->price;
    }

    public function discountPercent(): int
    {
        if (!$this->hasDiscount() || (float) $this->price <= 0) {
            return 0;
        }

        $discount = (float) $this->price - (float) $this->sale_price;
        return (int) round(($discount / (float) $this->price) * 100);
    }
}
