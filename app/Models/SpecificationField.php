<?php

declare(strict_types=1);

namespace App\Models;

class SpecificationField extends Model
{
    protected string $table = 'specification_fields';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'group_id',
        'name',
        'field_type',
        'options',
        'unit',
        'is_filterable',
        'sort_order',
        'group_name',
        'category_id',
        'category_name',
        'created_at',
        'updated_at',
    ];

    public function isFilterable(): bool
    {
        return (bool) $this->is_filterable;
    }

    /**
     * Get options as array for select field type.
     */
    public function getOptionsList(): array
    {
        if (empty($this->options)) {
            return [];
        }

        // Support JSON format or comma/newline separated strings
        if (str_starts_with(trim($this->options), '[') || str_starts_with(trim($this->options), '{')) {
            $decoded = json_decode($this->options, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        $items = preg_split('/[\r\n,]+/', $this->options);
        return array_values(array_filter(array_map('trim', $items)));
    }
}
