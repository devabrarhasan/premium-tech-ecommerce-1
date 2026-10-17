<?php

declare(strict_types=1);

namespace App\Models;

class FeaturedProductHighlight extends Model
{
    protected string $table = 'featured_product_highlights';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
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
        'created_at',
        'updated_at',
    ];

    /**
     * Get feature details formatted as an indexed list (1..3).
     */
    public function getFeatures(): array
    {
        $features = [];
        for ($i = 1; $i <= 3; $i++) {
            $titleKey = "feature{$i}_title";
            $subtitleKey = "feature{$i}_subtitle";
            $iconKey = "feature{$i}_icon";

            $title = (string) ($this->{$titleKey} ?? '');
            $subtitle = (string) ($this->{$subtitleKey} ?? '');
            $icon = (string) ($this->{$iconKey} ?? '');

            if ($title !== '' || $subtitle !== '' || $icon !== '') {
                $features[] = [
                    'index' => $i,
                    'title' => $title,
                    'subtitle' => $subtitle,
                    'icon' => $icon,
                ];
            }
        }
        return $features;
    }
}
