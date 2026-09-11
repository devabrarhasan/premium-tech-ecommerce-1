<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\TestProduct;

class TestProductRepository extends BaseRepository
{
    protected string $table = 'products';
    protected ?string $modelClass = TestProduct::class;

    /**
     * Sample records for verification of the MVC flow.
     */
    private array $sampleData = [
        [
            'id' => 1,
            'name' => 'ASUS ROG Zephyrus G16',
            'slug' => 'asus-rog-zephyrus-g16',
            'sku' => 'ROG-G16-5070',
            'price' => 245000.00,
            'stock' => 5,
            'specs' => 'Intel Core Ultra 9, RTX 5070, 32GB RAM, 1TB SSD',
        ],
        [
            'id' => 2,
            'name' => 'MacBook Pro 16 M3 Max',
            'slug' => 'macbook-pro-16-m3-max',
            'sku' => 'MBP16-M3-36GB',
            'price' => 385000.00,
            'stock' => 3,
            'specs' => 'Apple M3 Max 16-core, 36GB Unified, 1TB SSD',
        ],
    ];

    public function all(array $columns = ['*']): array
    {
        return array_map(fn($row) => new TestProduct($row), $this->sampleData);
    }

    public function find(int|string $id): ?TestProduct
    {
        foreach ($this->sampleData as $row) {
            if ($row['id'] == $id) {
                return new TestProduct($row);
            }
        }
        return null;
    }
}
