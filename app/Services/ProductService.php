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
     * Get aggregated catalog statistics for admin dashboard widgets.
     */
    public function getCatalogStats(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query("
            SELECT 
                COUNT(*) AS total,
                SUM(CASE WHEN status != 'archived' THEN 1 ELSE 0 END) AS active_count,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) AS published_count,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) AS draft_count,
                SUM(CASE WHEN status = 'archived' THEN 1 ELSE 0 END) AS archived_count,
                SUM(CASE WHEN is_featured = 1 THEN 1 ELSE 0 END) AS featured_count,
                SUM(CASE WHEN is_bestseller = 1 THEN 1 ELSE 0 END) AS bestseller_count,
                SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END) AS out_of_stock_count,
                SUM(CASE WHEN stock > 0 AND stock <= 5 THEN 1 ELSE 0 END) AS low_stock_count,
                SUM(CASE WHEN stock > 5 THEN 1 ELSE 0 END) AS in_stock_count
            FROM `products`
        ");
        $stats = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : [];

        return [
            'total' => (int) ($stats['total'] ?? 0),
            'active' => (int) ($stats['active_count'] ?? 0),
            'published' => (int) ($stats['published_count'] ?? 0),
            'draft' => (int) ($stats['draft_count'] ?? 0),
            'archived' => (int) ($stats['archived_count'] ?? 0),
            'featured' => (int) ($stats['featured_count'] ?? 0),
            'bestseller' => (int) ($stats['bestseller_count'] ?? 0),
            'out_of_stock' => (int) ($stats['out_of_stock_count'] ?? 0),
            'low_stock' => (int) ($stats['low_stock_count'] ?? 0),
            'in_stock' => (int) ($stats['in_stock_count'] ?? 0),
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
        $catalogStats = $this->getCatalogStats();

        return [
            'products' => $products,
            'total' => $total,
            'limit_status' => $limitStatus,
            'stats' => $catalogStats,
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
     * Process product images supporting dual sources:
     * 1. Direct local file uploads (JPG, PNG, WEBP, GIF up to 10MB)
     * 2. External image URLs (Unsplash, CDNs, direct web links)
     * 3. Existing retained images (in edit mode)
     * 4. Unified ordering sequence (if image_order array is provided)
     * Strictly capped at a maximum of 5 images.
     */
    private function processImagesAndExternalUrls(array $files, array $data, array $existingImages = []): array
    {
        $uploadDir = ROOT_PATH . '/public/uploads/products';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'avif', 'svg'];
        $maxFileSize = 10 * 1024 * 1024; // 10MB per image

        // 1. Collect Existing Images (edit mode)
        $existingKept = [];
        if (!empty($data['existing_images']) && is_array($data['existing_images'])) {
            foreach ($data['existing_images'] as $img) {
                if (is_string($img) && trim($img) !== '') {
                    $existingKept[] = trim($img);
                }
            }
        } elseif (!empty($existingImages)) {
            foreach ($existingImages as $img) {
                if (is_string($img) && trim($img) !== '') {
                    $existingKept[] = trim($img);
                }
            }
        }

        // 2. Process newly uploaded local files (support product_images[], product_image, images[], image)
        $newlyUploadedPaths = [];
        $fileKeys = ['product_images', 'product_image', 'images', 'image', 'thumbnail'];
        foreach ($fileKeys as $fKey) {
            if (!empty($files[$fKey]['name'])) {
                $names = (array) $files[$fKey]['name'];
                $tmpNames = (array) $files[$fKey]['tmp_name'];
                $errors = (array) $files[$fKey]['error'];
                $sizes = (array) $files[$fKey]['size'];

                for ($i = 0; $i < count($names); $i++) {
                    if (empty($names[$i])) {
                        continue;
                    }
                    if ($errors[$i] === UPLOAD_ERR_OK && !empty($tmpNames[$i]) && (is_uploaded_file($tmpNames[$i]) || file_exists($tmpNames[$i]))) {
                        $origName = $names[$i];
                        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

                        if (in_array($ext, $allowedExtensions, true) && $sizes[$i] <= $maxFileSize) {
                            $safeName = 'prod_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
                            $destination = $uploadDir . '/' . $safeName;

                            $moved = is_uploaded_file($tmpNames[$i])
                                ? move_uploaded_file($tmpNames[$i], $destination)
                                : copy($tmpNames[$i], $destination);

                            if ($moved) {
                                $newlyUploadedPaths[] = '/uploads/products/' . $safeName;
                            }
                        }
                    }
                }
            }
        }

        // 3. Process External Image URLs
        $externalUrls = [];
        $rawExternal = [];
        if (!empty($data['external_image_urls'])) {
            if (is_array($data['external_image_urls'])) {
                $rawExternal = $data['external_image_urls'];
            } elseif (is_string($data['external_image_urls'])) {
                $rawExternal = preg_split('/[\r\n]+/', $data['external_image_urls']);
            }
        }
        // Also support $data['images'] if passed (for test suites & programmatic API)
        if (!empty($data['images']) && is_array($data['images'])) {
            foreach ($data['images'] as $img) {
                if (is_string($img)) {
                    $trimmed = trim($img);
                    if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '//')) {
                        $rawExternal[] = $trimmed;
                    } elseif ($trimmed !== '') {
                        $existingKept[] = $trimmed;
                    }
                }
            }
        }

        foreach ($rawExternal as $url) {
            if (!is_string($url)) continue;
            $trimmed = trim($url);
            if ($trimmed === '') continue;

            // Validate that it looks like a valid web image URL
            if (filter_var($trimmed, FILTER_VALIDATE_URL) || str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '//')) {
                $externalUrls[] = $trimmed;
            }
        }

        // 4. Combine in specific order if image_order is provided
        $finalImages = [];
        if (!empty($data['image_order']) && is_array($data['image_order'])) {
            $uploadIndex = 0;
            foreach ($data['image_order'] as $token) {
                if (count($finalImages) >= 5) break;

                $token = trim((string) $token);
                if (str_starts_with($token, 'existing:')) {
                    $val = substr($token, 9);
                    if (in_array($val, $existingKept, true) && !in_array($val, $finalImages, true)) {
                        $finalImages[] = $val;
                    }
                } elseif (str_starts_with($token, 'ext:')) {
                    $val = substr($token, 4);
                    if (in_array($val, $externalUrls, true) && !in_array($val, $finalImages, true)) {
                        $finalImages[] = $val;
                    }
                } elseif ($token === 'file:new' || str_starts_with($token, 'file:')) {
                    if (isset($newlyUploadedPaths[$uploadIndex])) {
                        $val = $newlyUploadedPaths[$uploadIndex++];
                        if (!in_array($val, $finalImages, true)) {
                            $finalImages[] = $val;
                        }
                    }
                }
            }
        }

        // If any images were not placed yet (or image_order was not sent), append them
        foreach ($newlyUploadedPaths as $img) {
            if (count($finalImages) >= 5) break;
            if (!in_array($img, $finalImages, true)) {
                $finalImages[] = $img;
            }
        }
        foreach ($existingKept as $img) {
            if (count($finalImages) >= 5) break;
            if (!in_array($img, $finalImages, true)) {
                $finalImages[] = $img;
            }
        }
        foreach ($externalUrls as $img) {
            if (count($finalImages) >= 5) break;
            if (!in_array($img, $finalImages, true)) {
                $finalImages[] = $img;
            }
        }

        // Strictly cap at maximum 5 images
        return array_slice($finalImages, 0, 5);
    }

    /**
     * Process direct video file upload (Max 60 seconds).
     */
    private function processVideoUpload(array $files, ?string $existingVideo = null): ?string
    {
        $uploadDir = ROOT_PATH . '/public/uploads/products/videos';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedExtensions = ['mp4', 'webm', 'mov', 'ogg'];
        $maxFileSize = 60 * 1024 * 1024; // 60MB max video file

        if (!empty($files['product_video']['name']) && !empty($files['product_video']['tmp_name'])) {
            $error = $files['product_video']['error'];
            $tmpName = $files['product_video']['tmp_name'];
            $origName = $files['product_video']['name'];
            $size = $files['product_video']['size'];

            if ($error === UPLOAD_ERR_OK && (is_uploaded_file($tmpName) || file_exists($tmpName))) {
                $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExtensions, true) && $size <= $maxFileSize) {
                    $safeName = 'video_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
                    $destination = $uploadDir . '/' . $safeName;

                    $moved = is_uploaded_file($tmpName)
                        ? move_uploaded_file($tmpName, $destination)
                        : copy($tmpName, $destination);

                    if ($moved) {
                        return '/uploads/products/videos/' . $safeName;
                    }
                }
            }
        }

        return $existingVideo;
    }

    /**
     * Save dynamic custom specifications (Key-Value pairs).
     */
    private function saveCustomSpecifications(int $productId, array $customSpecs): void
    {
        $db = Database::getConnection();

        // Normalize both array of rows ['name'=>..., 'value'=>...] and ['keys'=>[...], 'values'=>[...]]
        $normalized = [];
        if (isset($customSpecs['keys'], $customSpecs['values']) && is_array($customSpecs['keys']) && is_array($customSpecs['values'])) {
            foreach ($customSpecs['keys'] as $kIdx => $kName) {
                $normalized[] = [
                    'name' => $kName,
                    'value' => $customSpecs['values'][$kIdx] ?? '',
                ];
            }
        } else {
            $normalized = $customSpecs;
        }

        foreach ($normalized as $cs) {
            if (!is_array($cs)) continue;
            $name = trim((string) ($cs['name'] ?? ''));
            $val = trim((string) ($cs['value'] ?? ''));
            if ($name === '' || $val === '') continue;

            $stmt = $db->prepare("SELECT id FROM `specification_groups` WHERE `name` = 'Additional Specifications' LIMIT 1");
            $stmt->execute();
            $groupId = $stmt->fetchColumn();
            if (!$groupId) {
                $insG = $db->prepare("INSERT INTO `specification_groups` (`name`, `sort_order`) VALUES ('Additional Specifications', 99)");
                $insG->execute();
                $groupId = $db->lastInsertId();
            }

            $fStmt = $db->prepare("SELECT id FROM `specification_fields` WHERE `group_id` = :gid AND `name` = :name LIMIT 1");
            $fStmt->execute(['gid' => $groupId, 'name' => $name]);
            $fieldId = $fStmt->fetchColumn();
            if (!$fieldId) {
                $insF = $db->prepare("INSERT INTO `specification_fields` (`group_id`, `name`, `field_type`, `sort_order`) VALUES (:gid, :name, 'text', 99)");
                $insF->execute(['gid' => $groupId, 'name' => $name]);
                $fieldId = $db->lastInsertId();
            }

            $this->specificationRepository->saveProductSpecification($productId, (int) $fieldId, $val);
        }
    }

    /**
     * Create a new product.
     */
    public function create(array $data, array|int|null $files = [], ?int $adminId = null): array
    {
        if (is_int($files)) {
            $adminId = $files;
            $files = [];
        } elseif (!is_array($files)) {
            $files = [];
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

        if (empty($data['description']) && !empty($data['short_description'])) {
            $data['description'] = $data['short_description'];
        }
        if (empty($data['short_description']) && !empty($data['description'])) {
            $data['short_description'] = mb_substr(strip_tags((string) $data['description']), 0, 250);
        }

        $isMobile = !empty($data['is_mobile']) ? 1 : 0;
        if ($isMobile && !empty($data['variants']) && is_array($data['variants'])) {
            $firstSet = false;
            foreach ($data['variants'] as &$v) {
                if (!is_array($v)) continue;
                if (!$firstSet && isset($v['price']) && is_numeric($v['price'])) {
                    $data['price'] = (float) $v['price'];
                    if (isset($v['sale_price']) && is_numeric($v['sale_price']) && $v['sale_price'] !== '') {
                        $data['sale_price'] = (float) $v['sale_price'];
                    } else {
                        $data['sale_price'] = null;
                    }
                    $firstSet = true;
                }
                if (empty($v['stock']) && !empty($data['stock'])) {
                    $v['stock'] = (int) $data['stock'];
                }
            }
            unset($v);
        }

        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:255',
            'category_id' => 'required|numeric',
            'price' => 'required|numeric',
            'short_description' => 'required',
            'description' => 'required',
            'stock' => 'required|numeric',
            'status' => 'required',
        ], [
            'name.required' => 'Product name is required.',
            'category_id.required' => 'Please select a product category.',
            'price.required' => 'Regular price is required.',
            'short_description.required' => 'Short description is required.',
            'description.required' => 'Big detailed description is required.',
            'stock.required' => 'Total stock in hand is required.',
            'status.required' => 'Publishing status is required.',
        ]);

        if ($validator->fails()) {
            $flat = array_merge(...array_values($validator->errors()));
            return $this->error(!empty($flat) ? implode(' ', $flat) : 'Validation failed.', 422, $validator->errors());
        }

        $price = (float) $data['price'];
        if ($price < 0) {
            return $this->error('Price must be greater than or equal to 0.', 422);
        }

        $salePrice = (!empty($data['sale_price']) && is_numeric($data['sale_price'])) ? (float) $data['sale_price'] : null;
        if ($salePrice !== null && $salePrice >= $price) {
            return $this->error('Sale price must be strictly less than the regular price.', 422);
        }

        // Validate Category & Enforce at least one category exists
        $activeCats = $this->categoryRepository->getAllWithParents(['status' => 'active']);
        if (empty($activeCats)) {
            return $this->error('Cannot add product: No active categories exist in the store. Please create a category first.', 422);
        }

        $categoryId = !empty($data['category_id']) && is_numeric($data['category_id']) ? (int) $data['category_id'] : null;
        if ($categoryId === null || !$this->categoryRepository->find($categoryId)) {
            return $this->error('Please select a valid existing category.', 422);
        }

        // Resolve Brand (supports explicit brand_id and dynamic free-text brand_name)
        $brandId = !empty($data['brand_id']) && is_numeric($data['brand_id']) ? (int) $data['brand_id'] : null;
        if (!empty($data['brand_name']) && is_string($data['brand_name']) && trim($data['brand_name']) !== '') {
            $brandObj = $this->brandRepository->findOrCreateByName(trim($data['brand_name']));
            if ($brandObj) {
                $brandId = (int) $brandObj->id;
            }
        }
        if ($brandId === null) {
            return $this->error('Brand is required. Please specify a brand for the product.', 422);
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
        $defaultThreshold = (int) (function_exists('setting') ? setting('default_stock_threshold', 5) : 5);
        if ($defaultThreshold <= 0) {
            $defaultThreshold = 5;
        }
        $lowStockThreshold = (isset($data['low_stock_threshold']) && is_numeric($data['low_stock_threshold']) && (int) $data['low_stock_threshold'] > 0)
            ? (int) $data['low_stock_threshold']
            : $defaultThreshold;

        // Auto-adjust status if published but stock is 0
        if ($stock <= 0 && $status === 'published' && empty($data['allow_backorder'])) {
            $status = 'out_of_stock';
        }

        // Process Colors JSON
        $colorsJson = null;
        if (!empty($data['colors']) && is_array($data['colors'])) {
            $validColors = [];
            foreach ($data['colors'] as $c) {
                if (!is_array($c)) continue;
                $cName = trim((string) ($c['name'] ?? ''));
                $cHex = trim((string) ($c['hex'] ?? ''));
                $cRgb = trim((string) ($c['rgb'] ?? ''));
                if ($cName !== '' || $cHex !== '' || $cRgb !== '') {
                    $validColors[] = [
                        'name' => $cName ?: 'Color ' . (count($validColors) + 1),
                        'hex' => $cHex ?: '#000000',
                        'rgb' => $cRgb ?: '',
                    ];
                }
            }
            if (!empty($validColors)) {
                $colorsJson = json_encode($validColors, JSON_UNESCAPED_UNICODE);
            }
        }

        // Process Direct File Uploads & External URLs for Images (Minimum 1, Max 5)
        $images = $this->processImagesAndExternalUrls($files, $data);
        if (empty($images) || count($images) < 1) {
            return $this->error('At least 1 product image is required (either an uploaded file or an external URL).', 422);
        }
        $thumbnail = !empty($images[0]) ? $images[0] : null;

        // Process Video Upload
        $video = $this->processVideoUpload($files);

        // Process Specifications Sections JSON
        $specificationsJson = null;
        if (!empty($data['spec_sections']) && is_array($data['spec_sections'])) {
            $cleanSections = [];
            foreach ($data['spec_sections'] as $sec) {
                if (!is_array($sec)) continue;
                $secName = trim((string) ($sec['section_name'] ?? ''));
                $specsList = [];
                if (!empty($sec['specs']) && is_array($sec['specs'])) {
                    foreach ($sec['specs'] as $sp) {
                        if (!is_array($sp)) continue;
                        $spName = trim((string) ($sp['name'] ?? ''));
                        $spVal = trim((string) ($sp['value'] ?? ''));
                        if ($spName !== '' || $spVal !== '') {
                            $specsList[] = ['name' => $spName, 'value' => $spVal];
                        }
                    }
                }
                if ($secName !== '' || !empty($specsList)) {
                    $cleanSections[] = [
                        'section_name' => $secName ?: 'General',
                        'specs' => $specsList,
                    ];
                }
            }
            if (!empty($cleanSections)) {
                $specificationsJson = json_encode($cleanSections, JSON_UNESCAPED_UNICODE);
            }
        }

        $payload = [
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'name' => trim((string) $data['name']),
            'slug' => $slug,
            'sku' => $sku,
            'short_description' => !empty($data['short_description']) ? trim((string) $data['short_description']) : null,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'colors' => $colorsJson,
            'price' => $price,
            'sale_price' => $salePrice,
            'stock' => $stock,
            'low_stock_threshold' => $lowStockThreshold,
            'thumbnail' => $thumbnail,
            'video' => $video,
            'status' => $status,
            'is_featured' => (function() use ($data) {
                if (empty($data['is_featured'])) return 0;
                $db = Database::getConnection();
                $count = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `is_featured` = 1 AND `status` != 'archived'")->fetchColumn();
                return $count < 3 ? 1 : 0;
            })(),
            'is_bestseller' => !empty($data['is_bestseller']) ? 1 : 0,
            'is_mobile' => $isMobile,
            'specifications' => $specificationsJson,
            'warranty' => null,
            'meta_title' => null,
            'meta_description' => null,
        ];

        $productId = (int) $this->productRepository->create($payload);

        // Sync Gallery Images in database
        if (!empty($images)) {
            $this->productRepository->syncImages($productId, $images);
        }

        // Sync Dynamic Specifications (Category template fields)
        if (!empty($data['specifications']) && is_array($data['specifications'])) {
            foreach ($data['specifications'] as $fieldId => $val) {
                if ($val !== null && trim((string) $val) !== '') {
                    $this->specificationRepository->saveProductSpecification($productId, (int) $fieldId, trim((string) $val));
                }
            }
        }

        // Sync Custom Specifications
        if (!empty($data['custom_specs']) && is_array($data['custom_specs'])) {
            $this->saveCustomSpecifications($productId, $data['custom_specs']);
        }

        // Sync Variants
        if (!empty($data['variants']) && is_array($data['variants'])) {
            $this->productRepository->syncVariants($productId, $data['variants']);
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
    public function update(int $id, array $data, array|int|null $files = [], ?int $adminId = null): array
    {
        if (is_int($files)) {
            $adminId = $files;
            $files = [];
        } elseif (!is_array($files)) {
            $files = [];
        }

        $existing = $this->productRepository->find($id);
        if (!$existing) {
            return $this->error('Product not found.', 404);
        }

        // Fill in existing values for any unsupplied fields to allow partial updates
        $data['name'] = $data['name'] ?? $existing->name;
        $data['category_id'] = $data['category_id'] ?? $existing->category_id;
        $data['price'] = $data['price'] ?? $existing->price;
        $data['short_description'] = $data['short_description'] ?? $existing->short_description;
        $data['description'] = $data['description'] ?? $existing->description;
        $data['stock'] = $data['stock'] ?? $existing->stock;
        $data['status'] = $data['status'] ?? $existing->status;

        if (empty($data['description']) && !empty($data['short_description'])) {
            $data['description'] = $data['short_description'];
        }
        if (empty($data['short_description']) && !empty($data['description'])) {
            $data['short_description'] = mb_substr(strip_tags((string) $data['description']), 0, 250);
        }

        $isMobile = isset($data['is_mobile']) ? (!empty($data['is_mobile']) ? 1 : 0) : (int) ($existing->is_mobile ?? 0);
        if ($isMobile && !empty($data['variants']) && is_array($data['variants'])) {
            $firstSet = false;
            foreach ($data['variants'] as &$v) {
                if (!is_array($v)) continue;
                if (!$firstSet && isset($v['price']) && is_numeric($v['price'])) {
                    $data['price'] = (float) $v['price'];
                    if (isset($v['sale_price']) && is_numeric($v['sale_price']) && $v['sale_price'] !== '') {
                        $data['sale_price'] = (float) $v['sale_price'];
                    } else {
                        $data['sale_price'] = null;
                    }
                    $firstSet = true;
                }
                if (empty($v['stock']) && !empty($data['stock'])) {
                    $v['stock'] = (int) $data['stock'];
                } elseif (empty($v['stock']) && !empty($existing->stock)) {
                    $v['stock'] = (int) $existing->stock;
                }
            }
            unset($v);
        }

        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:255',
            'category_id' => 'required|numeric',
            'price' => 'required|numeric',
            'short_description' => 'required',
            'description' => 'required',
            'stock' => 'required|numeric',
            'status' => 'required',
        ], [
            'name.required' => 'Product name is required.',
            'category_id.required' => 'Please select a product category.',
            'price.required' => 'Regular price is required.',
            'short_description.required' => 'Short description is required.',
            'description.required' => 'Big detailed description is required.',
            'stock.required' => 'Total stock in hand is required.',
            'status.required' => 'Publishing status is required.',
        ]);

        if ($validator->fails()) {
            $flat = array_merge(...array_values($validator->errors()));
            return $this->error(!empty($flat) ? implode(' ', $flat) : 'Validation failed.', 422, $validator->errors());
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

        // Validate Category
        $categoryId = !empty($data['category_id']) && is_numeric($data['category_id']) ? (int) $data['category_id'] : null;
        if ($categoryId !== null && !$this->categoryRepository->find($categoryId)) {
            return $this->error('Selected category does not exist.', 422);
        }

        // Resolve Brand (supports explicit brand_id and dynamic free-text brand_name)
        $brandId = !empty($data['brand_id']) && is_numeric($data['brand_id'])
            ? (int) $data['brand_id']
            : null;

        if (isset($data['brand_name']) && is_string($data['brand_name'])) {
            $trimmedBrand = trim($data['brand_name']);
            if ($trimmedBrand !== '') {
                $brandObj = $this->brandRepository->findOrCreateByName($trimmedBrand);
                if ($brandObj) {
                    $brandId = (int) $brandObj->id;
                }
            } else {
                $brandId = null; // User explicitly cleared the brand
            }
        } elseif ($brandId === null && !empty($existing->brand_id)) {
            $brandId = (int) $existing->brand_id;
        }

        if ($brandId === null) {
            return $this->error('Brand is required. Please specify a brand for the product.', 422);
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
        $defaultThreshold = (int) (function_exists('setting') ? setting('default_stock_threshold', 5) : 5);
        if ($defaultThreshold <= 0) {
            $defaultThreshold = 5;
        }
        $lowStockThreshold = (isset($data['low_stock_threshold']) && is_numeric($data['low_stock_threshold']) && (int) $data['low_stock_threshold'] > 0)
            ? (int) $data['low_stock_threshold']
            : (int) ($existing->low_stock_threshold ?? $defaultThreshold);

        if ($stock <= 0 && $status === 'published') {
            $status = 'out_of_stock';
        }

        // Process Colors JSON
        $colorsJson = null;
        if (!empty($data['colors']) && is_array($data['colors'])) {
            $validColors = [];
            foreach ($data['colors'] as $c) {
                if (!is_array($c)) continue;
                $cName = trim((string) ($c['name'] ?? ''));
                $cHex = trim((string) ($c['hex'] ?? ''));
                $cRgb = trim((string) ($c['rgb'] ?? ''));
                if ($cName !== '' || $cHex !== '' || $cRgb !== '') {
                    $validColors[] = [
                        'name' => $cName ?: 'Color ' . (count($validColors) + 1),
                        'hex' => $cHex ?: '#000000',
                        'rgb' => $cRgb ?: '',
                    ];
                }
            }
            if (!empty($validColors)) {
                $colorsJson = json_encode($validColors, JSON_UNESCAPED_UNICODE);
            }
        }

        // Process Images: existing retained + new uploaded + external URLs (Minimum 1, Max 5)
        $imageFieldsProvided = isset($data['existing_images'])
            || isset($data['external_image_urls'])
            || isset($data['images'])
            || !empty($files['product_images']['name']);

        if (!$imageFieldsProvided) {
            $existingKept = array_map(fn($img) => $img->image_path, $this->productRepository->getImages($id));
        } else {
            $existingKept = !empty($data['existing_images']) && is_array($data['existing_images']) ? $data['existing_images'] : [];
        }

        $images = $this->processImagesAndExternalUrls($files, $data, $existingKept);
        if (empty($images) || count($images) < 1) {
            return $this->error('A product must have at least 1 image (either an uploaded file or an external URL).', 422);
        }
        $thumbnail = !empty($images[0]) ? $images[0] : (!empty($existing->thumbnail) && in_array($existing->thumbnail, $images, true) ? $existing->thumbnail : null);

        // Process Video
        $currentVideo = !empty($data['remove_video']) ? null : ($existing->video ?? null);
        $video = $this->processVideoUpload($files, $currentVideo);

        // Process Specifications Sections JSON
        $specificationsJson = $existing->specifications ?? null;
        if (isset($data['spec_sections'])) {
            if (!empty($data['spec_sections']) && is_array($data['spec_sections'])) {
                $cleanSections = [];
                foreach ($data['spec_sections'] as $sec) {
                    if (!is_array($sec)) continue;
                    $secName = trim((string) ($sec['section_name'] ?? ''));
                    $specsList = [];
                    if (!empty($sec['specs']) && is_array($sec['specs'])) {
                        foreach ($sec['specs'] as $sp) {
                            if (!is_array($sp)) continue;
                            $spName = trim((string) ($sp['name'] ?? ''));
                            $spVal = trim((string) ($sp['value'] ?? ''));
                            if ($spName !== '' || $spVal !== '') {
                                $specsList[] = ['name' => $spName, 'value' => $spVal];
                            }
                        }
                    }
                    if ($secName !== '' || !empty($specsList)) {
                        $cleanSections[] = [
                            'section_name' => $secName ?: 'General',
                            'specs' => $specsList,
                        ];
                    }
                }
                $specificationsJson = !empty($cleanSections) ? json_encode($cleanSections, JSON_UNESCAPED_UNICODE) : null;
            } else {
                $specificationsJson = null;
            }
        }

        $payload = [
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'name' => trim((string) $data['name']),
            'slug' => $slug,
            'sku' => $sku,
            'short_description' => !empty($data['short_description']) ? trim((string) $data['short_description']) : null,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'colors' => $colorsJson,
            'price' => $price,
            'sale_price' => $salePrice,
            'stock' => $stock,
            'low_stock_threshold' => $lowStockThreshold,
            'thumbnail' => $thumbnail,
            'video' => $video,
            'status' => $status,
            'is_featured' => (int) ($existing->is_featured ?? 0),
            'is_bestseller' => !empty($data['is_bestseller']) ? 1 : 0,
            'is_mobile' => $isMobile,
            'specifications' => $specificationsJson,
            'warranty' => null,
            'meta_title' => null,
            'meta_description' => null,
        ];

        $this->productRepository->update($id, $payload);

        // Sync Gallery Images
        $this->productRepository->syncImages($id, $images);

        // Sync Dynamic Specifications
        if (isset($data['specifications']) && is_array($data['specifications'])) {
            $this->specificationRepository->deleteProductSpecifications($id);
            foreach ($data['specifications'] as $fieldId => $val) {
                if ($val !== null && trim((string) $val) !== '') {
                    $this->specificationRepository->saveProductSpecification($id, (int) $fieldId, trim((string) $val));
                }
            }
        }

        // Sync Custom Specifications
        if (!empty($data['custom_specs']) && is_array($data['custom_specs'])) {
            $this->saveCustomSpecifications($id, $data['custom_specs']);
        }

        // Sync Variants
        if (isset($data['variants']) && is_array($data['variants'])) {
            $this->productRepository->syncVariants($id, $data['variants']);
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
     * Completely and permanently delete a product from the database, catalog, and store.
     */
    public function delete(int $id, ?int $adminId = null): array
    {
        $existing = $this->productRepository->find($id);
        if (!$existing) {
            return $this->error('Product not found.', 404);
        }

        // Clean up uploaded physical files if any
        try {
            if (!empty($existing->thumbnail)) {
                $thumbPath = ROOT_PATH . '/public/' . ltrim($existing->thumbnail, '/');
                if (file_exists($thumbPath) && !str_contains($existing->thumbnail, 'placeholder') && !str_contains($existing->thumbnail, 'sample')) {
                    @unlink($thumbPath);
                }
            }

            $images = $this->productRepository->getImages($id);
            foreach ($images as $img) {
                if (!empty($img->image_path)) {
                    $imgPath = ROOT_PATH . '/public/' . ltrim($img->image_path, '/');
                    if (file_exists($imgPath) && !str_contains($img->image_path, 'placeholder') && !str_contains($img->image_path, 'sample')) {
                        @unlink($imgPath);
                    }
                }
            }
        } catch (\Throwable $e) {}

        $this->productRepository->permanentDelete($id);

        $this->logAdminAction($adminId, 'delete', $id, "Permanently deleted product '{$existing->name}' (SKU: {$existing->sku}) from database and store");

        return $this->success(null, "Product '{$existing->name}' has been permanently deleted from the entire website.");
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

    /**
     * Toggle featured status of a product.
     */
    public function toggleFeatured(int $id, ?int $featuredStatus = null, ?int $adminId = null): array
    {
        $product = $this->productRepository->find($id);
        if (!$product) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        $newFeatured = $featuredStatus !== null ? ($featuredStatus ? 1 : 0) : ((int) $product->is_featured === 1 ? 0 : 1);
        $db = Database::getConnection();

        // Enforce Maximum 3 Featured Products limit
        if ($newFeatured === 1 && (int) $product->is_featured !== 1) {
            $countStmt = $db->prepare("SELECT COUNT(*) FROM `products` WHERE `is_featured` = 1 AND `status` != 'archived' AND `id` != :id");
            $countStmt->execute([':id' => $id]);
            $currentFeaturedCount = (int) $countStmt->fetchColumn();

            if ($currentFeaturedCount >= 3) {
                return [
                    'success' => false,
                    'is_featured' => (int) $product->is_featured,
                    'message' => 'Maximum 3 featured products are allowed for the showcase. Please unfeature another product first.',
                ];
            }
        }

        $stmt = $db->prepare("UPDATE `products` SET `is_featured` = :featured, `updated_at` = CURRENT_TIMESTAMP WHERE `id` = :id");
        $stmt->execute([':featured' => $newFeatured, ':id' => $id]);

        $this->logAdminAction($adminId, 'toggle_featured', $id, "Updated featured status for '{$product->name}' to " . ($newFeatured ? 'featured' : 'standard'));

        return [
            'success' => true,
            'is_featured' => $newFeatured,
            'message' => $newFeatured 
                ? "Product '{$product->name}' is now marked as Featured." 
                : "Product '{$product->name}' removed from Featured.",
        ];
    }
}

