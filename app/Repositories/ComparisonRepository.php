<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use PDO;

class ComparisonRepository extends BaseRepository
{
    protected string $table = 'products';
    protected ?string $modelClass = Product::class;

    /**
     * Fetch complete comparison data for up to 4 products.
     *
     * @param array<int> $productIds
     * @return array
     */
    public function getComparisonData(array $productIds): array
    {
        // Sanitize and limit to 4 products
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $productIds))));
        $cleanIds = array_slice($cleanIds, 0, 4);

        if (empty($cleanIds)) {
            return [
                'products' => [],
                'count' => 0,
                'core_attributes' => [],
                'spec_groups' => [],
                'has_differences' => false,
            ];
        }

        $db = $this->getConnection();
        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));

        // 1. Fetch published products maintaining the requested order
        $sql = "SELECT p.*, 
                       c.name AS category_name, c.slug AS category_slug,
                       b.name AS brand_name, b.slug AS brand_slug
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE p.id IN ({$placeholders}) AND p.status = 'published'
                ORDER BY FIELD(p.id, {$placeholders})";

        $stmt = $db->prepare($sql);
        $params = array_merge($cleanIds, $cleanIds);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = [];
        $validIds = [];
        foreach ($rows as $row) {
            $p = new Product($row);
            $products[(int) $p->id] = $p;
            $validIds[] = (int) $p->id;
        }

        if (empty($products)) {
            return [
                'products' => [],
                'count' => 0,
                'core_attributes' => [],
                'spec_groups' => [],
                'has_differences' => false,
            ];
        }

        // 2. Fetch specifications for these products
        $valPlaceholders = implode(',', array_fill(0, count($validIds), '?'));
        $specSql = "
            SELECT ps.product_id, ps.value,
                   f.id AS field_id, f.name AS field_name, f.unit, f.field_type,
                   g.id AS group_id, g.name AS group_name, g.sort_order AS group_order,
                   f.sort_order AS field_order
            FROM `product_specifications` ps
            JOIN `specification_fields` f ON ps.field_id = f.id
            JOIN `specification_groups` g ON f.group_id = g.id
            WHERE ps.product_id IN ({$valPlaceholders})
            ORDER BY g.sort_order ASC, g.id ASC, f.sort_order ASC, f.id ASC
        ";

        $specStmt = $db->prepare($specSql);
        $specStmt->execute($validIds);
        $specRows = $specStmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Build organized spec matrix: group -> field -> [values per product]
        $specGroups = [];
        foreach ($specRows as $s) {
            $gName = $s['group_name'] ?: 'Technical Specifications';
            $fName = $s['field_name'];
            $fId = (int) $s['field_id'];
            $pid = (int) $s['product_id'];
            $unit = $s['unit'] ? ' ' . $s['unit'] : '';
            $displayVal = trim((string) $s['value']) . $unit;

            if (!isset($specGroups[$gName])) {
                $specGroups[$gName] = [];
            }

            if (!isset($specGroups[$gName][$fName])) {
                $specGroups[$gName][$fName] = [
                    'field_id' => $fId,
                    'field_name' => $fName,
                    'unit' => $s['unit'],
                    'values' => [],
                    'is_different' => false,
                ];
            }

            $specGroups[$gName][$fName]['values'][$pid] = $displayVal;
        }

        // 4. Fill missing values with "—" and evaluate difference flag for each spec field
        foreach ($specGroups as $gName => &$fields) {
            foreach ($fields as $fName => &$fieldData) {
                $distinctValues = [];
                foreach ($validIds as $pid) {
                    $val = $fieldData['values'][$pid] ?? '—';
                    $fieldData['values'][$pid] = $val;
                    $distinctValues[] = strtolower(trim((string) $val));
                }
                $fieldData['is_different'] = count(array_unique($distinctValues)) > 1;
            }
        }
        unset($fields, $fieldData);

        // 5. Evaluate Core Attributes
        $coreAttributes = [
            'price' => [
                'label' => 'Price',
                'values' => [],
                'is_different' => false,
            ],
            'rating' => [
                'label' => 'Rating & Reviews',
                'values' => [],
                'is_different' => false,
            ],
            'stock' => [
                'label' => 'Availability',
                'values' => [],
                'is_different' => false,
            ],
            'brand' => [
                'label' => 'Brand',
                'values' => [],
                'is_different' => false,
            ],
            'warranty' => [
                'label' => 'Warranty',
                'values' => [],
                'is_different' => false,
            ],
        ];

        foreach ($validIds as $pid) {
            $prod = $products[$pid];
            $effPrice = !empty($prod->sale_price) && $prod->sale_price > 0 && $prod->sale_price < $prod->price
                ? (float) $prod->sale_price
                : (float) $prod->price;

            $coreAttributes['price']['values'][$pid] = [
                'effective_price' => $effPrice,
                'regular_price' => (float) $prod->price,
                'sale_price' => !empty($prod->sale_price) ? (float) $prod->sale_price : null,
                'has_discount' => !empty($prod->sale_price) && $prod->sale_price < $prod->price,
            ];

            $coreAttributes['rating']['values'][$pid] = [
                'rating' => (float) ($prod->rating ?? 4.9),
                'reviews_count' => (int) ($prod->reviews_count ?? 0),
            ];

            $coreAttributes['stock']['values'][$pid] = [
                'stock' => (int) ($prod->stock ?? 0),
                'is_in_stock' => (int) ($prod->stock ?? 0) > 0,
            ];

            $coreAttributes['brand']['values'][$pid] = (string) ($prod->brand_name ?? 'Flagship');
            $coreAttributes['warranty']['values'][$pid] = (string) ($prod->warranty ?: '1 Year Official Warranty');
        }

        // Determine differences for core attributes
        $prices = array_map(fn($v) => $v['effective_price'], $coreAttributes['price']['values']);
        $coreAttributes['price']['is_different'] = count(array_unique($prices)) > 1;

        $ratings = array_map(fn($v) => $v['rating'], $coreAttributes['rating']['values']);
        $coreAttributes['rating']['is_different'] = count(array_unique($ratings)) > 1;

        $stocks = array_map(fn($v) => $v['is_in_stock'], $coreAttributes['stock']['values']);
        $coreAttributes['stock']['is_different'] = count(array_unique($stocks)) > 1;

        $brands = array_map('strtolower', $coreAttributes['brand']['values']);
        $coreAttributes['brand']['is_different'] = count(array_unique($brands)) > 1;

        $warranties = array_map('strtolower', $coreAttributes['warranty']['values']);
        $coreAttributes['warranty']['is_different'] = count(array_unique($warranties)) > 1;

        return [
            'products' => array_values($products),
            'count' => count($products),
            'product_ids' => $validIds,
            'core_attributes' => $coreAttributes,
            'spec_groups' => $specGroups,
        ];
    }
}
