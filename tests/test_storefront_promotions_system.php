<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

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
        require_once $file;
    }
});

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Router;
use App\Repositories\PromotionRepository;
use App\Repositories\CartRepository;

echo "======================================================\n";
echo " TEST: STOREFRONT PROMOTIONS & FLASH SALES SYSTEM \n";
echo "======================================================\n\n";

Session::start();
$testsPassed = 0;
$testsFailed = 0;

function assertCondition(bool $cond, string $msg): void {
    global $testsPassed, $testsFailed;
    if ($cond) {
        echo "  [PASS] {$msg}\n";
        $testsPassed++;
    } else {
        echo "  [FAIL] {$msg}\n";
        $testsFailed++;
    }
}

function makeTestRequest(string $method, string $uri, array $get = [], array $post = []): Request {
    return new Request(
        get: $get,
        post: $post,
        server: [
            'REQUEST_METHOD' => $method,
            'REQUEST_URI' => $uri,
            'HTTP_HOST' => 'localhost',
            'SCRIPT_NAME' => '/premium-tech-ecommerce-1/public/index.php',
        ]
    );
}

// ----------------------------------------------------
// 1. Router & PromotionController Endpoints
// ----------------------------------------------------
echo "\n--- 1. Router & PromotionController Endpoints ---\n";

$router = new Router();
require ROOT_PATH . '/routes/web.php';

// Test GET /promotions redirects to /deals
$reqHub = makeTestRequest('GET', '/promotions');
$resHub = $router->dispatch($reqHub);
assertCondition($resHub instanceof Response && $resHub->getStatusCode() === 301, "GET /promotions redirects to /deals (HTTP 301)");

// Test GET /promotions/{slug} redirects to /deals
$reqShow = makeTestRequest('GET', '/promotions/some-promo-slug');
$resShow = $router->dispatch($reqShow);
assertCondition($resShow instanceof Response && $resShow->getStatusCode() === 301, "GET /promotions/{slug} redirects to /deals (HTTP 301)");

// Test GET /deals loads shop catalog with deals
$reqDeals = makeTestRequest('GET', '/deals');
$resDeals = $router->dispatch($reqDeals);
assertCondition($resDeals instanceof Response && $resDeals->getStatusCode() === 200, "GET /deals returns HTTP 200");

// ----------------------------------------------------
// 2. Promotion Pricing Logic & Calculations
// ----------------------------------------------------
echo "\n--- 2. Promotional Discount Calculation Engine ---\n";

$promoRepo = new PromotionRepository();

$pctPromo = [
    'discount_type' => 'percentage',
    'discount_value' => 20.00,
];
$fixedPromo = [
    'discount_type' => 'fixed',
    'discount_value' => 5000.00,
];

$pctPrice = $promoRepo->calculatePromotionalPrice(100000.00, $pctPromo);
assertCondition($pctPrice === 80000.00, "20% discount on 100,000 BDT correctly evaluates to 80,000 BDT");

$fixedPrice = $promoRepo->calculatePromotionalPrice(100000.00, $fixedPromo);
assertCondition($fixedPrice === 95000.00, "5,000 BDT fixed discount on 100,000 BDT correctly evaluates to 95,000 BDT");

// ----------------------------------------------------
// 3. Homepage Cleanliness (No Extra Promo Banner)
// ----------------------------------------------------
echo "\n--- 3. Homepage Cleanliness Verification ---\n";

$reqHome = makeTestRequest('GET', '/');
$resHome = $router->dispatch($reqHome);
assertCondition($resHome instanceof Response && $resHome->getStatusCode() === 200, "GET / returns HTTP 200");
$homeContent = $resHome->getContent();
assertCondition(!str_contains($homeContent, 'home-flash-deals-section'), "Homepage cleanly omits separate promotional banner section as requested");

// ----------------------------------------------------
// 4. Product Details Cleanliness (No Separate Promo Box)
// ----------------------------------------------------
echo "\n--- 4. Product Details Cleanliness Verification ---\n";

// Get product 1
$reqProd = makeTestRequest('GET', '/products/iphone-18-pro-max');
$resProd = $router->dispatch($reqProd);
assertCondition($resProd instanceof Response && $resProd->getStatusCode() === 200, "GET /products/iphone-18-pro-max returns HTTP 200");
$prodContent = $resProd->getContent();
assertCondition(!str_contains($prodContent, 'product-promo-deal-box'), "Product details page omits separate promotion deal alert box");

// ----------------------------------------------------
// 5. Cart Promotion Integration
// ----------------------------------------------------
echo "\n--- 5. Cart Promotional Discount Auto-Application ---\n";

$cartRepo = new CartRepository();
$cart = $cartRepo->getOrCreateCart(userId: null, sessionId: 'test_promo_session_789');
$testCartId = (int) $cart->id;
assertCondition($testCartId > 0, "Created test cart ID: {$testCartId}");

// Add product 1 to cart
$addRes = $cartRepo->addItem($testCartId, 1, 1);
assertCondition($addRes['success'] === true, "Added promotional product 1 to cart");

$cartDetails = $cartRepo->getCartDetails($testCartId);
assertCondition(!empty($cartDetails['items']), "Retrieved cart items");

if (!empty($cartDetails['items'])) {
    $firstItem = $cartDetails['items'][0];
    assertCondition(!empty($firstItem['promotion_name']), "Cart item includes promotion_name metadata: '{$firstItem['promotion_name']}'");
    assertCondition((float)$firstItem['unit_price'] < (float)$firstItem['regular_price'], "Promotional unit price ({$firstItem['unit_price']} BDT) is lower than regular price ({$firstItem['regular_price']} BDT)");
}

// Clean up test cart
$db = \App\Core\Database::getConnection();
$db->exec("DELETE FROM `cart_items` WHERE `cart_id` = {$testCartId}");
$db->exec("DELETE FROM `carts` WHERE `id` = {$testCartId}");

// ----------------------------------------------------
// Summary
// ----------------------------------------------------
echo "\n======================================================\n";
echo " STOREFRONT PROMOTIONS TEST RESULTS: {$testsPassed} PASSED, {$testsFailed} FAILED\n";
echo "======================================================\n";

exit($testsFailed > 0 ? 1 : 0);
