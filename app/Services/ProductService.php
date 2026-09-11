<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Session;
use App\Models\Product;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\SpecificationRepository;
use App\Validators\Validator;

class ProductService extends BaseService
{
    public const COMMERCIAL_LIMIT = 50;

    private ProductRepository $productRepository;
    private CategoryRepository $categoryRepository;
    private BrandRepository $brandRepository;
    private SpecificationRepository $specificationRepository;

    public function __construct(
        ?ProductRepository $productRepository = null,
        ?CategoryRepository $categoryRepository = null,
        ?BrandRepository $brandRepository = null,
        ?SpecificationRepository $specificationRepository = null
    ) {
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
        $this->brandRepository = $brandRepository ?? new BrandRepository();
        $this->specificationRepository = $specificationRepository ?? new SpecificationRepository();
    }

    /**
     * Check if a product can be created or activated under the commercial 50-product cap.
     */
    public function canAddOrActivateProduct(?int $currentProductId = null, ?string $targetStatus = null): bool
    {
        $targetStatus = $targetStatus ?? 'draft';

        // Archived products do NOT count towards the active 50 limit
        if ($targetStatus === 'archived') {
            return true;
        }

        $activeCount = $this->productRepository->countActiveProducts();

        if ($currentProductId !== null) {
            $existing = $this->productRepository->find($currentProductId);
            if ($existing) {
                // If existing product was already active (not archived), it already occupies a slot
                if ($existing->status !== 'archived') {
                    return true;
                }
            }
        }

        return $activeCount < self::COMMERCIAL_LIMIT;
    }

    /**
     * Get active products count and remaining slots under the commercial limit.
     */
    public function getCommercialLimitStatus(): array
    {
        $active = $this->productRepository->countActiveProducts();
        $limit = self::COMMERCIAL_LIMIT;
        $remaining = max(0, $limit - $active);
        $percent = $limit > 0 ? (int) round(($active / $limit) * 100) : 0;

        return [
            'active_count' => $active,
            'limit' => $limit,
            'remaining_slots' => $remaining,
            'percentage' => $percent,
            'is_limit_reached' => $active >= $limit,
        ];
    }

    /**
     * Get filtered, paginated list of products for admin.
     */
    public function list(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $products = $this->productRepository->getAllWithRelations($filters, $limit, $offset);
        $total = $this->productRepository->countTotal($filters);
        $limitStatus = $this->getCommercialLimitStatus();

        return [
            'products' => $products,
            'total' => $total,
            'limit_status' => $limitStatus,
        ];
    }

    /**
     * Get a single product with images, variants, and specifications.
     */
    public function get(int $id): ?array
    {
        $product = $this->productRepository->findWithRelations($id);
        if (!$product) {
            return null;
        }

        $images = $this->productRepository->getImages($id);
        $variants = $this->productRepository->getVariants($id);
        $specifications = $this->specificationRepository->getProductSpecifications($id);

        return [
            'product' => $product,
            'images' => $images,
            'variants' => $variants,
            'specifications' => $specifications,
        ];
    }

    /**
     * Create a new product.
     */
    public function create(array $data, ?int $adminId = null): array
    {
        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:255',
            'price' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $status = $data['status'] ?? 'draft';
        if (!in_array($status, ['draft', 'published', 'hidden', 'out_of_stock', 'archived'], true)) {
            $status = 'draft';
        }

        // Enforce Commercial 50-Product Limit
        if (!$this->canAddOrActivateProduct(null, $status)) {
            return $this->error(
                'Commercial catalog limit reached. Maximum ' . self::COMMERCIAL_LIMIT . ' active products allowed in this package.',
                422
            );
        }

        $price = (float) $data['price'];
        if ($price < 0) {
            return $this->error('Price must be greater than or equal to 0.', 422);
        }

        $salePrice = (!empty($data['sale_price']) && is_numeric($data['sale_price'])) ? (float) $data['sale_price'] : null;
        if ($salePrice !== null && $salePrice >= $price) {
            return $this->error('Sale price must be strictly less than the regular price.', 422);
        }

        // Validate Category & Brand if provided
        $categoryId = !empty($data['category_id']) && is_numeric($data['category_id']) ? (int) $data['category_id'] : null;
        if ($categoryId !== null && !$this->categoryRepository->find($categoryId)) {
            return $this->error('Selected category does not exist.', 422);
        }

        $brandId = !empty($data['brand_id']) && is_numeric($data['brand_id']) ? (int) $data['brand_id'] : null;
        if ($brandId !== null && !$this->brandRepository->find($brandId)) {
            return $this->error('Selected brand does not exist.', 422);
        }

        // Auto-generate or validate unique SKU
        $sku = !empty($data['sku']) ? strtoupper(trim((string) $data['sku'])) : $this->generateUniqueSku();
        if ($this->productRepository->skuExists($sku)) {
            return $this->error("A product with SKU '{$sku}' already exists.", 422);
        }

        // Unique Slug
        $rawSlug = !empty($data['slug']) ? trim((string) $data['slug']) : trim((string) $data['name']);
        $slug = $this->generateUniqueSlug($rawSlug);

        $stock = isset($data['stock']) && is_numeric($data['stock']) ? (int) $data['stock'] : 0;
        $lowStockThreshold = isset($data['low_stock_threshold']) && is_numeric($data['low_stock_threshold'])
            ? (int) $data['low_stock_threshold']
            : 5;

        // Auto-adjust status if published but stock is 0
        if ($stock <= 0 && $status === 'published' && empty($data['allow_backorder'])) {
            $status = 'out_of_stock';
        }

        $payload = [
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'name' => trim((string) $data['name']),
            'slug' => $slug,
            'sku' => $sku,
            'short_description' => !empty($data['short_description']) ? trim((string) $data['short_description']) : null,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'price' => $price,
            'sale_price' => $salePrice,
            'stock' => $stock,
            'low_stock_threshold' => $lowStockThreshold,
            'thumbnail' => !empty($data['thumbnail']) ? trim((string) $data['thumbnail']) : null,
            'status' => $status,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'is_bestseller' => !empty($data['is_bestseller']) ? 1 : 0,
            'warranty' => !empty($data['warranty']) ? trim((string) $data['warranty']) : null,
            'meta_title' => !empty($data['meta_title']) ? trim((string) $data['meta_title']) : null,
            'meta_description' => !empty($data['meta_description']) ? trim((string) $data['meta_description']) : null,
        ];

        $productId = (int) $this->productRepository->create($payload);

        // Sync Gallery Images
        if (!empty($data['images']) && is_array($data['images'])) {
            $this->productRepository->syncImages($productId, $data['images']);
        }

        // Sync Product Variants
        if (!empty($data['variants']) && is_array($data['variants'])) {
            $this->productRepository->syncVariants($productId, $data['variants']);
        }

        // Sync Dynamic Specifications
        if (!empty($data['specifications']) && is_array($data['specifications'])) {
            foreach ($data['specifications'] as $fieldId => $val) {
                if ($val !== null && trim((string) $val) !== '') {
                    $this->specificationRepository->saveProductSpecification($productId, (int) $fieldId, trim((string) $val));
                }
            }
        }

        // Sync Inventory & Log
        $this->productRepository->syncInventory(
            $productId,
            $stock,
            $lowStockThreshold,
            'Initial catalog entry',
            $adminId,
            $sku
        );

        $this->logAdminAction($adminId, 'create', $productId, "Created product '{$payload['name']}' (SKU: {$sku})");

        return $this->success(
            $this->get($productId),
            "Product '{$payload['name']}' created successfully.",
            201
        );
    }

    /**
     * Update an existing product.
     */
    public function update(int $id, array $data, ?int $adminId = null): array
    {
        $existing = $this->productRepository->find($id);
        if (!$existing) {
            return $this->error('Product not found.', 404);
        }

        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:255',
            'price' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $status = $data['status'] ?? $existing->status;
        if (!in_array($status, ['draft', 'published', 'hidden', 'out_of_stock', 'archived'], true)) {
            $status = $existing->status;
        }

        // Commercial limit check if unarchiving
        if (!$this->canAddOrActivateProduct($id, $status)) {
            return $this->error(
                'Commercial catalog limit reached. Maximum ' . self::COMMERCIAL_LIMIT . ' active products allowed in this package.',
                422
            );
        }

        $price = (float) $data['price'];
        if ($price < 0) {
            return $this->error('Price must be greater than or equal to 0.', 422);
        }

        $salePrice = (!empty($data['sale_price']) && is_numeric($data['sale_price'])) ? (float) $data['sale_price'] : null;
        if ($salePrice !== null && $salePrice >= $price) {
            return $this->error('Sale price must be strictly less than the regular price.', 422);
        }

        // Validate Category & Brand if provided
        $categoryId = !empty($data['category_id']) && is_numeric($data['category_id']) ? (int) $data['category_id'] : null;
        if ($categoryId !== null && !$this->categoryRepository->find($categoryId)) {
            return $this->error('Selected category does not exist.', 422);
        }

        $brandId = !empty($data['brand_id']) && is_numeric($data['brand_id']) ? (int) $data['brand_id'] : null;
        if ($brandId !== null && !$this->brandRepository->find($brandId)) {
            return $this->error('Selected brand does not exist.', 422);
        }

        // SKU check
        $sku = !empty($data['sku']) ? strtoupper(trim((string) $data['sku'])) : $existing->sku;
        if ($this->productRepository->skuExists($sku, $id)) {
            return $this->error("A product with SKU '{$sku}' already exists.", 422);
        }

        // Slug check
        $rawSlug = !empty($data['slug']) ? trim((string) $data['slug']) : trim((string) $data['name']);
        $slug = $this->generateUniqueSlug($rawSlug, $id);

        $stock = isset($data['stock']) && is_numeric($data['stock']) ? (int) $data['stock'] : (int) $existing->stock;
        $lowStockThreshold = isset($data['low_stock_threshold']) && is_numeric($data['low_stock_threshold'])
            ? (int) $data['low_stock_threshold']
            : (int) ($existing->low_stock_threshold ?? 5);

        if ($stock <= 0 && $status === 'published') {
            $status = 'out_of_stock';
        }

        $payload = [
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'name' => trim((string) $data['name']),
            'slug' => $slug,
            'sku' => $sku,
            'short_description' => !empty($data['short_description']) ? trim((string) $data['short_description']) : null,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'price' => $price,
            'sale_price' => $salePrice,
            'stock' => $stock,
            'low_stock_threshold' => $lowStockThreshold,
            'thumbnail' => !empty($data['thumbnail']) ? trim((string) $data['thumbnail']) : $existing->thumbnail,
            'status' => $status,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'is_bestseller' => !empty($data['is_bestseller']) ? 1 : 0,
            'warranty' => !empty($data['warranty']) ? trim((string) $data['warranty']) : null,
            'meta_title' => !empty($data['meta_title']) ? trim((string) $data['meta_title']) : null,
            'meta_description' => !empty($data['meta_description']) ? trim((string) $data['meta_description']) : null,
        ];

        $this->productRepository->update($id, $payload);

        // Sync Gallery Images if explicitly passed
        if (isset($data['images']) && is_array($data['images'])) {
            $this->productRepository->syncImages($id, $data['images']);
        }

        // Sync Variants if explicitly passed
        if (isset($data['variants']) && is_array($data['variants'])) {
            $this->productRepository->syncVariants($id, $data['variants']);
        }

        // Sync Specifications if explicitly passed
        if (isset($data['specifications']) && is_array($data['specifications'])) {
            $this->specificationRepository->deleteProductSpecifications($id);
            foreach ($data['specifications'] as $fieldId => $val) {
                if ($val !== null && trim((string) $val) !== '') {
                    $this->specificationRepository->saveProductSpecification($id, (int) $fieldId, trim((string) $val));
                }
            }
        }

        // Sync Inventory & Log
        $this->productRepository->syncInventory(
            $id,
            $stock,
            $lowStockThreshold,
            'Product details update',
            $adminId,
            $sku
        );

        $this->logAdminAction($adminId, 'update', $id, "Updated product '{$payload['name']}' (SKU: {$sku})");

        return $this->success(
            $this->get($id),
            "Product '{$payload['name']}' updated successfully."
        );
    }

    /**
     * Soft-archive a product (retaining order history and freeing up a commercial slot).
     */
    public function delete(int $id, ?int $adminId = null): array
    {
        $existing = $this->productRepository->find($id);
        if (!$existing) {
            return $this->error('Product not found.', 404);
        }

        $this->productRepository->archive($id);

        $this->logAdminAction($adminId, 'delete', $id, "Archived product '{$existing->name}' (SKU: {$existing->sku})");

        return $this->success(null, "Product '{$existing->name}' has been archived.");
    }

    /**
     * Toggle product status (e.g. published <-> draft, or specific status change).
     */
    public function toggleStatus(int $id, ?string $targetStatus = null, ?int $adminId = null): array
    {
        $product = $this->productRepository->find($id);
        if (!$product) {
            return $this->error('Product not found.', 404);
        }

        if ($targetStatus === null) {
            $newStatus = ($product->status === 'published') ? 'draft' : 'published';
        } else {
            $newStatus = $targetStatus;
        }

        if (!in_array($newStatus, ['draft', 'published', 'hidden', 'out_of_stock', 'archived'], true)) {
            return $this->error('Invalid product status.', 422);
        }

        if (!$this->canAddOrActivateProduct($id, $newStatus)) {
            return $this->error(
                'Commercial catalog limit reached. Maximum ' . self::COMMERCIAL_LIMIT . ' active products allowed in this package.',
                422
            );
        }

        $this->productRepository->update($id, ['status' => $newStatus]);

        $this->logAdminAction($adminId, 'update_status', $id, "Changed product status to '{$newStatus}'");

        return $this->success(
            ['id' => $id, 'status' => $newStatus],
            "Product status updated to '{$newStatus}'."
        );
    }

    /**
     * Generate unique SKU with prefix (e.g. TECH-A1B2C3D4).
     */
    public function generateUniqueSku(string $prefix = 'TECH-'): string
    {
        do {
            $sku = $prefix . strtoupper(bin2hex(random_bytes(4)));
        } while ($this->productRepository->skuExists($sku));

        return $sku;
    }

    /**
     * Generate a unique slug for products.
     */
    public function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = str_slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'tech-product';
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->productRepository->slugExists($slug, $excludeId)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function logAdminAction(?int $adminId, string $action, int $targetId, string $description): void
    {
        if ($adminId === null) {
            $adminId = Session::get('admin_id');
        }

        if (!$adminId) {
            return;
        }

        try {
            $db = Database::getConnection();
            $db->prepare("INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`)
                VALUES (:aid, :action, 'product', :tid, :desc, :ip)")
                ->execute([
                    'aid' => $adminId,
                    'action' => $action,
                    'tid' => $targetId,
                    'desc' => $description,
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                ]);
        } catch (\Throwable $e) {
            // Non-critical logging failure
        }
    }
}
