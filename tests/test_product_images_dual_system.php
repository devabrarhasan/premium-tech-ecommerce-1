<?php

declare(strict_types=1);

/**
 * Test Suite: Dual Product Image System (Upload + External URLs with Max 5 Cap)
 */

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

define('ROOT_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');
\App\Core\Session::start();

use App\Core\Database;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\SpecificationRepository;
use App\Services\ProductService;

echo "======================================================\n";
echo " TESTING DUAL PRODUCT IMAGE SYSTEM (UPLOAD + URLS)    \n";
echo "======================================================\n\n";

$db = Database::getInstance();

// Setup Fixtures: Category & Brand
$cat = $db->query("SELECT id FROM `categories` WHERE `status` = 'active' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$cat) {
    $db->exec("INSERT INTO `categories` (`name`, `slug`, `status`) VALUES ('Test Image Cat', 'test-image-cat', 'active')");
    $categoryId = (int) $db->lastInsertId();
} else {
    $categoryId = (int) $cat['id'];
}

$prodRepo = new ProductRepository();
$catRepo = new CategoryRepository();
$brandRepo = new BrandRepository();
$specRepo = new SpecificationRepository();
$prodService = new ProductService($prodRepo, $catRepo, $brandRepo, $specRepo);

$createdProductIds = [];

try {
    // ----------------------------------------------------
    // Test 1: Minimum 1 Image Required Validation
    // ----------------------------------------------------
    echo "[1/6] Testing Minimum 1 Image Required Validation...\n";
    $noImgRes = $prodService->create([
        'name' => 'Zero Image Product',
        'category_id' => $categoryId,
        'price' => 500.00,
        'short_description' => 'Test short desc',
        'description' => 'Test long desc',
        'stock' => 10,
        'status' => 'draft',
    ], []);

    assert($noImgRes['success'] === false, 'Creating product with zero images must fail');
    assert($noImgRes['code'] === 422, 'Must return 422 status code');
    echo "  -> Passed: Zero images rejected with validation error: '{$noImgRes['message']}'\n\n";

    // ----------------------------------------------------
    // Test 2: External URLs Only (up to 3 external URLs)
    // ----------------------------------------------------
    echo "[2/6] Testing Creation with External URLs Only...\n";
    $extUrls = [
        'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?auto=format&fit=crop&w=800&q=80',
        'https://cdn.example.com/gadgets/soundbar-flagship.png',
    ];

    $extRes = $prodService->create([
        'name' => 'External URL Flagship Laptop',
        'category_id' => $categoryId,
        'price' => 1500.00,
        'short_description' => 'External image test',
        'description' => 'Detailed description for external image test',
        'stock' => 5,
        'status' => 'draft',
        'external_image_urls' => $extUrls,
    ], []);

    assert($extRes['success'] === true, 'Creating product with external URLs should succeed: ' . ($extRes['message'] ?? ''));
    $prod1Id = (int) $extRes['data']['product']->id;
    $createdProductIds[] = $prod1Id;

    // Verify thumbnail is the first external URL
    $prod1 = $prodRepo->find($prod1Id);
    assert($prod1->thumbnail === $extUrls[0], 'Product thumbnail must match the 1st external URL');

    // Verify product_images rows
    $dbImgs1 = $prodRepo->getImages($prod1Id);
    assert(count($dbImgs1) === 3, 'Must have exactly 3 images in DB');
    assert($dbImgs1[0]->image_path === $extUrls[0], 'Slot 0 must be URL 1');
    assert($dbImgs1[0]->is_primary == 1, 'Slot 0 must have is_primary = 1');
    assert($dbImgs1[1]->image_path === $extUrls[1], 'Slot 1 must be URL 2');
    assert($dbImgs1[1]->is_primary == 0, 'Slot 1 must have is_primary = 0');
    assert($dbImgs1[2]->image_path === $extUrls[2], 'Slot 2 must be URL 3');
    echo "  -> Passed: 3 External URLs saved, thumbnail set to Slot 1, is_primary verified.\n\n";

    // ----------------------------------------------------
    // Test 3: Local File Uploads Only
    // ----------------------------------------------------
    echo "[3/6] Testing Creation with Local File Uploads Only...\n";
    // Create temporary dummy test images
    $tmpDir = sys_get_temp_dir();
    $tmpFile1 = $tmpDir . '/test_img_1_' . time() . '.png';
    $tmpFile2 = $tmpDir . '/test_img_2_' . time() . '.jpg';
    $pngData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $jpgData = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
    file_put_contents($tmpFile1, $pngData);
    file_put_contents($tmpFile2, $jpgData);

    $mockFiles = [
        'product_images' => [
            'name' => ['test_img_1.png', 'test_img_2.jpg'],
            'type' => ['image/png', 'image/jpeg'],
            'tmp_name' => [$tmpFile1, $tmpFile2],
            'error' => [UPLOAD_ERR_OK, UPLOAD_ERR_OK],
            'size' => [filesize($tmpFile1), filesize($tmpFile2)],
        ],
    ];

    $uploadRes = $prodService->create([
        'name' => 'Uploaded Local Files Headset',
        'category_id' => $categoryId,
        'price' => 250.00,
        'short_description' => 'Local upload test',
        'description' => 'Detailed description for local upload test',
        'stock' => 12,
        'status' => 'draft',
    ], $mockFiles);

    assert($uploadRes['success'] === true, 'Creating product with local uploads should succeed: ' . ($uploadRes['message'] ?? ''));
    $prod2Id = (int) $uploadRes['data']['product']->id;
    $createdProductIds[] = $prod2Id;

    $prod2 = $prodRepo->find($prod2Id);
    assert(str_starts_with($prod2->thumbnail, '/uploads/products/'), 'Thumbnail must be a local /uploads/ path');

    $dbImgs2 = $prodRepo->getImages($prod2Id);
    assert(count($dbImgs2) === 2, 'Must have 2 local images in DB');
    assert($dbImgs2[0]->is_primary == 1, 'First uploaded file must have is_primary = 1');
    echo "  -> Passed: Local files uploaded, stored in /uploads/products/, thumbnail set.\n\n";

    // Clean up temp files
    @unlink($tmpFile1);
    @unlink($tmpFile2);

    // ----------------------------------------------------
    // Test 4: Simultaneous Dual Input (Files + External URLs)
    // ----------------------------------------------------
    echo "[4/6] Testing Simultaneous Dual Input (Files + External URLs)...\n";
    $tmpFileDual = $tmpDir . '/test_dual_' . time() . '.png';
    file_put_contents($tmpFileDual, $pngData);

    $mockDualFiles = [
        'product_images' => [
            'name' => ['dual_upload.png'],
            'type' => ['image/png'],
            'tmp_name' => [$tmpFileDual],
            'error' => [UPLOAD_ERR_OK],
            'size' => [filesize($tmpFileDual)],
        ],
    ];

    $dualUrls = [
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=800',
        'https://cdn.example.com/hardware/keyboard-custom.png',
    ];

    $dualRes = $prodService->create([
        'name' => 'Simultaneous Dual Input Keyboard',
        'category_id' => $categoryId,
        'price' => 180.00,
        'short_description' => 'Dual image test',
        'description' => 'Testing both local file and external URL simultaneously',
        'stock' => 20,
        'status' => 'draft',
        'external_image_urls' => $dualUrls,
    ], $mockDualFiles);

    assert($dualRes['success'] === true, 'Creating product with dual image sources should succeed: ' . ($dualRes['message'] ?? ''));
    $prod3Id = (int) $dualRes['data']['product']->id;
    $createdProductIds[] = $prod3Id;

    $dbImgs3 = $prodRepo->getImages($prod3Id);
    assert(count($dbImgs3) === 3, 'Must have 3 images total (1 file + 2 external URLs)');

    // Check that both types exist
    $hasLocal = false;
    $hasExternal = false;
    foreach ($dbImgs3 as $img) {
        if (str_starts_with($img->image_path, '/uploads/products/')) $hasLocal = true;
        if (str_starts_with($img->image_path, 'https://')) $hasExternal = true;
    }
    assert($hasLocal === true, 'Gallery must contain local uploaded file');
    assert($hasExternal === true, 'Gallery must contain external URL');
    echo "  -> Passed: Simultaneous local file + external URLs combined successfully in DB.\n\n";

    @unlink($tmpFileDual);

    // ----------------------------------------------------
    // Test 5: Strict Maximum 5 Images Cap
    // ----------------------------------------------------
    echo "[5/6] Testing Strict Maximum 5 Images Cap...\n";
    $sevenUrls = [
        'https://example.com/img1.jpg',
        'https://example.com/img2.jpg',
        'https://example.com/img3.jpg',
        'https://example.com/img4.jpg',
        'https://example.com/img5.jpg',
        'https://example.com/img6.jpg', // should be excluded
        'https://example.com/img7.jpg', // should be excluded
    ];

    $capRes = $prodService->create([
        'name' => 'Strict 5 Cap Test Monitor',
        'category_id' => $categoryId,
        'price' => 899.00,
        'short_description' => 'Testing max 5 cap',
        'description' => '7 URLs sent, exactly 5 must be saved',
        'stock' => 10,
        'status' => 'draft',
        'external_image_urls' => $sevenUrls,
    ], []);

    assert($capRes['success'] === true);
    $prod4Id = (int) $capRes['data']['product']->id;
    $createdProductIds[] = $prod4Id;

    $dbImgs4 = $prodRepo->getImages($prod4Id);
    assert(count($dbImgs4) === 5, 'Must be strictly capped at 5 images max (was: ' . count($dbImgs4) . ')');
    assert($dbImgs4[4]->image_path === 'https://example.com/img5.jpg', '5th image must be img5.jpg');
    echo "  -> Passed: 7 URLs provided, strictly capped at 5 in database.\n\n";

    // ----------------------------------------------------
    // Test 6: Custom Image Ordering (Thumbnail Slot Promotion)
    // ----------------------------------------------------
    echo "[6/6] Testing Custom Image Ordering & Slot Reordering...\n";
    $orderedUrls = [
        'https://example.com/alpha.jpg',
        'https://example.com/beta.jpg',
    ];
    // We want beta.jpg to be the 1st image (Main Thumbnail) via image_order!
    $orderRes = $prodService->create([
        'name' => 'Reordered Images Headset',
        'category_id' => $categoryId,
        'price' => 320.00,
        'short_description' => 'Ordering test',
        'description' => 'beta.jpg specified as first in image_order',
        'stock' => 8,
        'status' => 'draft',
        'external_image_urls' => $orderedUrls,
        'image_order' => ['ext:https://example.com/beta.jpg', 'ext:https://example.com/alpha.jpg'],
    ], []);

    assert($orderRes['success'] === true);
    $prod5Id = (int) $orderRes['data']['product']->id;
    $createdProductIds[] = $prod5Id;

    $prod5 = $prodRepo->find($prod5Id);
    assert($prod5->thumbnail === 'https://example.com/beta.jpg', 'Thumbnail must be beta.jpg per image_order');

    $dbImgs5 = $prodRepo->getImages($prod5Id);
    assert($dbImgs5[0]->image_path === 'https://example.com/beta.jpg', 'Slot 0 must be beta.jpg');
    assert($dbImgs5[1]->image_path === 'https://example.com/alpha.jpg', 'Slot 1 must be alpha.jpg');
    echo "  -> Passed: Reordering respected; promoted image became Slot 0 / Main Thumbnail.\n\n";

} finally {
    // Cleanup created test products
    if (!empty($createdProductIds)) {
        $idList = implode(',', $createdProductIds);
        $db->getPdo()->exec("DELETE FROM `product_images` WHERE `product_id` IN ({$idList})");
        $db->getPdo()->exec("DELETE FROM `products` WHERE `id` IN ({$idList})");
        echo "Cleaned up test products ({$idList}).\n";
    }
}

echo "======================================================\n";
echo " ALL 6 DUAL IMAGE SYSTEM TESTS PASSED SUCCESSFULLY!    \n";
echo "======================================================\n";
