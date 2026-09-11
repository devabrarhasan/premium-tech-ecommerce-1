<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\TestProductRepository;

class TestProductService extends BaseService
{
    private TestProductRepository $repository;

    public function __construct(?TestProductRepository $repository = null)
    {
        $this->repository = $repository ?? new TestProductRepository();
    }

    /**
     * Get products with calculated business metrics.
     */
    public function getFeaturedProducts(): array
    {
        $products = $this->repository->all();
        $formatted = [];

        foreach ($products as $product) {
            $formatted[] = [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) $product->price,
                'formatted_price' => config('app.currency.symbol', '৳') . number_format((float) $product->price, 0),
                'stock' => (int) $product->stock,
                'in_stock' => (int) $product->stock > 0,
                'specs' => $product->specs,
            ];
        }

        return $this->success($formatted, 'Featured products retrieved successfully');
    }
}
