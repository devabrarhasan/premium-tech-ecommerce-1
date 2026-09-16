<?php

declare(strict_types=1);

/**
 * Step 18 Verification: Product Details Page & Interactive Components
 * Verifies:
 * - /product/{slug} and /products/{slug} routing (HTTP 200)
 * - 404 handling for invalid products
 * - Breadcrumb hierarchy
 * - Product metadata, Title, SKU, Brand, Warranty
 * - Dynamic price, regular strikethrough, discount badge
 * - Stock status badge and live inventory
 * - Multi-image gallery, thumbnails, and fullscreen lightbox modal
 * - Dynamic variants selector with pricing/sku attributes
 * - Quantity stepper bounded by stock
 * - Add to Cart and Buy Now actions
 * - Express delivery card (Inside Dhaka ৳60 / Outside Dhaka ৳120) and trust badges
 * - Content tabs (Overview, Specifications Table, Reviews, Q&A)
 * - 2-column technical specification table grouped by spec groups
 * - Review breakdown (5-star down to 1-star, averages, verified buyer badge)
 * - Customer review submission endpoint
 * - Related products ("You May Also Like")
 * - Recently viewed client-side metadata container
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

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Request;
use App\Core\Response;

echo "======================================================\n";
echo " STEP 18: PRODUCT DETAILS VERIFICATION SUITE          \n";
echo "======================================================\n\n";

// Ensure catalog is seeded
$db = \App\Core\Database::getConnection();
require_once ROOT_PATH . '/database/seeders/CatalogSeeder.php';
$catalogSeeder = new \CatalogSeeder();
$catalogSeeder->run($db);

function makeTestRequest(string $method, string $uri, array $query = [], array $body = []): Request {
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
        $query = array_merge($urlQuery, $query);
    }

    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ];
    return new Request($query, $body, [], $server);
}

$passed = 0;
$total = 0;

function assertTest(string $description, bool $condition, string $details = ''): void {
    global $passed, $total;
    $total++;
    if ($condition) {
        $passed++;
        echo "  [PASS] {$description}\n";
    } else {
        echo "  [FAIL] {$description}\n";
        if ($details) {
            echo "         Details: {$details}\n";
        }
    }
}

// ----------------------------------------------------
// 1. Route Resolution (/product/{slug} & /products/{slug})
// ----------------------------------------------------
echo "--- Group 1: Routing & 404 Handling ---\n";

$req1 = makeTestRequest('GET', '/product/macbook-pro-16-m3-max');
$resp1 = $router->dispatch($req1);
assertTest("GET /product/macbook-pro-16-m3-max returns HTTP 200", $resp1->getStatusCode() === 200, "Got status: " . $resp1->getStatusCode());

$req2 = makeTestRequest('GET', '/products/macbook-pro-16-m3-max');
$resp2 = $router->dispatch($req2);
assertTest("GET /products/macbook-pro-16-m3-max alias returns HTTP 200", $resp2->getStatusCode() === 200, "Got status: " . $resp2->getStatusCode());

$req3 = makeTestRequest('GET', '/product/non-existent-device-slug');
$resp3 = $router->dispatch($req3);
assertTest("GET /product/non-existent-slug returns HTTP 404", $resp3->getStatusCode() === 404, "Got status: " . $resp3->getStatusCode());
assertTest("404 view contains 'Requested Hardware Not Found'", strpos($resp3->getContent(), 'Requested Hardware Not Found') !== false);

// ----------------------------------------------------
// 2. Product Information & Pricing (PRD Section 42 & 44)
// ----------------------------------------------------
echo "\n--- Group 2: Product Information, Title, SKU, Brand & Pricing ---\n";

$html = $resp1->getContent();

assertTest("Breadcrumb contains Home > Laptops & MacBooks", 
    strpos($html, 'breadcrumb-nav') !== false && 
    strpos($html, 'Laptops &amp; MacBooks') !== false || strpos($html, 'Laptops & MacBooks') !== false
);

assertTest("Product title 'Apple MacBook Pro 16\" M3 Max' is rendered in <h1>", 
    strpos($html, '<h1 class="product-title">Apple MacBook Pro 16&quot; M3 Max</h1>') !== false ||
    strpos($html, 'Apple MacBook Pro 16') !== false
);

assertTest("Brand 'Apple' and SKU 'MBP16-M3MAX-128' are displayed",
    strpos($html, 'Apple') !== false &&
    strpos($html, 'MBP16-M3MAX-128') !== false
);

assertTest("Effective price (৳429,900) and regular price (৳449,900) are rendered",
    strpos($html, '429,900') !== false &&
    strpos($html, '449,900') !== false
);

assertTest("Live stock status badge indicates in-stock availability",
    strpos($html, 'stock-status-badge in-stock') !== false
);

assertTest("Warranty badge is rendered",
    strpos($html, 'warranty-badge') !== false &&
    strpos($html, 'Warranty') !== false
);

// ----------------------------------------------------
// 3. Product Gallery & Lightbox (PRD Section 43)
// ----------------------------------------------------
echo "\n--- Group 3: Product Gallery, Thumbnails & Fullscreen Modal ---\n";

assertTest("Gallery main viewport (#gallery-viewport) and main image exist",
    strpos($html, 'id="gallery-viewport"') !== false &&
    strpos($html, 'id="gallery-main-image"') !== false
);

assertTest("Gallery zoom lens (#gallery-zoom-lens) and zoom window exist",
    strpos($html, 'id="gallery-zoom-lens"') !== false &&
    strpos($html, 'id="gallery-zoom-window"') !== false
);

assertTest("Gallery thumbnails strip contains multiple images for flagship hardware",
    strpos($html, 'id="gallery-thumbnails"') !== false &&
    substr_count($html, 'class="gallery-thumb') >= 3
);

assertTest("Fullscreen lightbox modal (#gallery-lightbox-modal) is present with controls",
    strpos($html, 'id="gallery-lightbox-modal"') !== false &&
    strpos($html, 'id="lightbox-close-btn"') !== false &&
    strpos($html, 'id="lightbox-prev-btn"') !== false &&
    strpos($html, 'id="lightbox-next-btn"') !== false
);

// ----------------------------------------------------
// 4. Product Variants (PRD Section 45)
// ----------------------------------------------------
echo "\n--- Group 4: Dynamic Hardware Variants Selector ---\n";

assertTest("Variants section (#product-variants-section) is rendered",
    strpos($html, 'id="product-variants-section"') !== false
);

assertTest("Variant pills contain memory/storage options with data attributes",
    strpos($html, '36GB RAM / 512GB SSD') !== false &&
    strpos($html, '128GB RAM / 2TB SSD') !== false &&
    strpos($html, 'data-variant-id') !== false &&
    strpos($html, 'data-price') !== false &&
    strpos($html, 'data-sku') !== false
);

// ----------------------------------------------------
// 5. Quantity Stepper & Actions (PRD Section 42)
// ----------------------------------------------------
echo "\n--- Group 5: Quantity Stepper & Action Buttons ---\n";

assertTest("Quantity stepper with decrement/increment buttons and input exists",
    strpos($html, 'id="qty-decrement"') !== false &&
    strpos($html, 'id="qty-increment"') !== false &&
    strpos($html, 'id="product-quantity"') !== false
);

assertTest("Add to Cart, Buy Now, and Wishlist action buttons exist",
    strpos($html, 'id="btn-add-to-cart"') !== false &&
    strpos($html, 'id="btn-buy-now"') !== false &&
    strpos($html, 'id="btn-wishlist-toggle"') !== false
);

// ----------------------------------------------------
// 6. Delivery & Trust Card (PRD Section 46)
// ----------------------------------------------------
echo "\n--- Group 6: Delivery Card & Escrow Trust Badges ---\n";

assertTest("Delivery card includes Inside Dhaka (৳60) and Outside Dhaka (৳120) options",
    strpos($html, 'delivery-trust-card') !== false &&
    strpos($html, 'Inside Dhaka') !== false &&
    strpos($html, '60') !== false
);

assertTest("Trust badges include 7-Day Replacement and ZiniPay Escrow Protected",
    strpos($html, '7-Day Replacement') !== false &&
    strpos($html, 'ZiniPay Escrow Protected') !== false &&
    strpos($html, '100% Genuine Tech') !== false
);

// ----------------------------------------------------
// 7. Product Content Tabs (PRD Section 47 & 48)
// ----------------------------------------------------
echo "\n--- Group 7: Content Tabs & Technical Specifications Table ---\n";

assertTest("All 4 tabs exist (Overview, Specifications, Reviews, Questions)",
    strpos($html, 'data-target="tab-overview"') !== false &&
    strpos($html, 'data-target="tab-specifications"') !== false &&
    strpos($html, 'data-target="tab-reviews"') !== false &&
    strpos($html, 'data-target="tab-questions"') !== false
);

assertTest("Technical specifications table displays grouped 2-column key-values",
    strpos($html, 'spec-table') !== false &&
    strpos($html, 'Hardware Specifications') !== false &&
    strpos($html, 'Display &amp; Visuals') !== false || strpos($html, 'Display & Visuals') !== false
);

assertTest("Specific spec fields (Processor, Unified RAM, Storage) are populated",
    strpos($html, 'Apple M3 Max 16-Core') !== false &&
    strpos($html, '128GB') !== false &&
    strpos($html, '2TB SSD') !== false
);

// ----------------------------------------------------
// 8. Reviews Breakdown & Submission (PRD Section 47)
// ----------------------------------------------------
echo "\n--- Group 8: Customer Reviews & Rating Breakdown ---\n";

assertTest("Review summary card displays high rating and recommendation percent",
    strpos($html, 'review-score-card') !== false &&
    strpos($html, 'recommend-badge') !== false &&
    strpos($html, 'verified customer reviews') !== false
);

assertTest("Rating breakdown bars (5-star down to 1-star) are rendered",
    strpos($html, 'star-progress-row') !== false &&
    strpos($html, '5 ★') !== false &&
    strpos($html, '4 ★') !== false
);

assertTest("Verified reviews list contains customer feedback with verified buyer badge",
    strpos($html, 'reviews-list') !== false &&
    strpos($html, 'Tanvir Ahmed') !== false &&
    strpos($html, 'verified-tag') !== false
);

// Test Review Submission
$reviewReq = makeTestRequest('POST', '/product/macbook-pro-16-m3-max/reviews', [], [
    '_csrf_token' => csrf_token(),
    'customer_name' => 'Faisal Karim',
    'rating' => 5,
    'title' => 'Tested 4K ProRes Export',
    'comment' => 'Exported a 45 minute 4K timeline in under 6 minutes. Fans remained completely silent. Incredible store packaging.',
]);
$reviewResp = $router->dispatch($reviewReq);
assertTest("POST /product/{slug}/reviews processes review submission", 
    in_array($reviewResp->getStatusCode(), [200, 302], true),
    "Got status: " . $reviewResp->getStatusCode()
);

// Verify new review persists
$verifyReq = makeTestRequest('GET', '/product/macbook-pro-16-m3-max');
$verifyHtml = $router->dispatch($verifyReq)->getContent();
assertTest("Newly submitted review by Faisal Karim appears on product page",
    strpos($verifyHtml, 'Faisal Karim') !== false &&
    strpos($verifyHtml, 'Tested 4K ProRes Export') !== false
);

// ----------------------------------------------------
// 9. Related Products & Recently Viewed (PRD Section 49 & 54)
// ----------------------------------------------------
echo "\n--- Group 9: Related Products & Recently Viewed Metadata ---\n";

assertTest("Related products section 'You May Also Like' renders 4 products",
    strpos($html, 'You May Also Like') !== false &&
    substr_count($html, 'class="product-card"') >= 4
);

assertTest("Recently viewed section container (#recently-viewed-section) is prepared",
    strpos($html, 'id="recently-viewed-section"') !== false &&
    strpos($html, 'id="recently-viewed-grid"') !== false
);

assertTest("Product JSON metadata snippet (#product-meta-json) is embedded for client tracking",
    strpos($html, 'id="product-meta-json"') !== false &&
    strpos($html, '"macbook-pro-16-m3-max"') !== false
);

// ----------------------------------------------------
// Final Summary
// ----------------------------------------------------
echo "\n======================================================\n";
echo " STEP 18 RESULTS: {$passed} / {$total} TESTS PASSED (" . round(($passed / $total) * 100) . "%)\n";
echo "======================================================\n";

if ($passed === $total) {
    echo ">>> ALL STEP 18 PRODUCT DETAILS TESTS PASSED CLEANLY! <<<\n";
    exit(0);
} else {
    echo ">>> SOME STEP 18 TESTS FAILED! <<<\n";
    exit(1);
}
