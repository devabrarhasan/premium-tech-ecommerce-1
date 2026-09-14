<?php

declare(strict_types=1);

namespace App\Models;

class HomepageSection extends Model
{
    protected string $table = 'homepage_sections';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'section_key',
        'title',
        'subtitle',
        'content',
        'is_active',
        'sort_order',
        'updated_at',
    ];

    /**
     * Determine whether the section is active.
     */
    public function isActive(): bool
    {
        return (bool) ($this->is_active ?? 1);
    }

    /**
     * Decode and return the content as an associative array.
     */
    public function getContentArray(): array
    {
        $content = $this->content ?? '';
        if (is_array($content)) {
            return $content;
        }

        if (empty($content) || !is_string($content)) {
            return [];
        }

        $decoded = json_decode($content, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Retrieve a specific setting from the section's content.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $arr = $this->getContentArray();
        return $arr[$key] ?? $default;
    }
}
