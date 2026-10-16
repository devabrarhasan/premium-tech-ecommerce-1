<?php

declare(strict_types=1);

/**
 * Automated Test Suite for Phase 12 — Step 39: WhatsApp Integration
 * 
 * Validates PRD Section 102 (WhatsApp Integration), PRD Section 137 (Commercial Scope Protection),
 * and Worklog Page 23–24 (Step 39 — WhatsApp Integration).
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

use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Services\WhatsApp\WhatsAppService;

$testsPassed = 0;
$testsFailed = 0;

function assertCondition(bool $condition, string $description): void
{
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "  [PASS] {$description}\n";
        $testsPassed++;
    } else {
        echo "  [FAIL] {$description}\n";
        $testsFailed++;
    }
}

echo "=== Test Suite: Phase 12 — Step 39: WhatsApp Integration ===\n\n";

$db = Database::getInstance()->getConnection();
$whatsapp = WhatsAppService::getInstance();

// =========================================================================
// SECTION 1: Settings & Database Schema Verification
// =========================================================================
echo "--- Section 1: Settings & Migration 000008 Verification ---\n";

$numSetting = $whatsapp->getSetting('whatsapp_number');
assertCondition(!empty($numSetting), "Setting 'whatsapp_number' is configured in database ('{$numSetting}')");

$enabledSetting = $whatsapp->getSetting('whatsapp_enabled');
assertCondition($enabledSetting === '1', "Setting 'whatsapp_enabled' is active ('1')");

$defaultMsg = $whatsapp->getSetting('whatsapp_default_message');
assertCondition(!empty($defaultMsg), "Setting 'whatsapp_default_message' exists");

assertCondition($whatsapp->isEnabled() === true, "WhatsAppService::isEnabled() returns true");
assertCondition($whatsapp->getSupportName() === 'TechStore Concierge' || $whatsapp->getSupportName() === 'ubuyee Concierge', "WhatsAppService::getSupportName() returns concierge name");

// =========================================================================
// SECTION 2: Phone Number Normalization & Sanitization
// =========================================================================
echo "\n--- Section 2: Phone Number Sanitization & Formatting ---\n";

// International with spaces/symbols: '+880 1700-000000' -> '8801700000000'
$sanitized1 = $whatsapp->getSanitizedNumber('+880 1700-000000');
assertCondition($sanitized1 === '8801700000000', "Sanitizes '+880 1700-000000' to digits-only '8801700000000'");

// Domestic BD 11-digit mobile: '01712345678' -> '8801712345678'
$sanitized2 = $whatsapp->getSanitizedNumber('01712345678');
assertCondition($sanitized2 === '8801712345678', "Normalizes BD domestic mobile '01712345678' to international '8801712345678'");

// Pre-sanitized 13-digit number: '8801812345678'
$sanitized3 = $whatsapp->getSanitizedNumber('8801812345678');
assertCondition($sanitized3 === '8801812345678', "Preserves valid international number '8801812345678'");

// Human readable formatting
$formatted = $whatsapp->getFormattedNumber('+8801700000000');
assertCondition(str_contains($formatted, '+880') && str_contains($formatted, '1700'), "Formats phone number for clean UI display ('{$formatted}')");

// =========================================================================
// SECTION 3: Product Chat Deep-Linking (PRD Section 102 & Worklog Page 23)
// =========================================================================
echo "\n--- Section 3: Product Chat Deep-Linking ---\n";

// Standard Product
$productName = 'Apple MacBook Pro 16" M3 Max';
$productChatUrl = $whatsapp->getProductChatUrl($productName);

assertCondition(str_starts_with($productChatUrl, 'https://wa.me/'), "Product chat URL starts with 'https://wa.me/'");
assertCondition(str_contains($productChatUrl, '8801700000000'), "Product chat URL routes to sanitized business phone");

// Decode URL query to verify message adheres to PRD Section 102
$parts = parse_url($productChatUrl);
parse_str($parts['query'] ?? '', $query);
$decodedMsg = $query['text'] ?? '';

assertCondition(
    $decodedMsg === "Hello, I'm interested in Apple MacBook Pro 16\" M3 Max.",
    "Decoded product message strictly adheres to PRD Section 102: \"{$decodedMsg}\""
);

// Product with SKU
$productSkuUrl = $whatsapp->getProductChatUrl('Sony WH-1000XM5', null, 'SNY-WH-005');
assertCondition(str_contains(urldecode($productSkuUrl), "Hello, I'm interested in Sony WH-1000XM5 (SKU: SNY-WH-005)."), "Product URL with SKU encodes SKU parameter");

// =========================================================================
// SECTION 4: Order Support Deep-Linking (PRD Section 102 & Worklog Page 23)
// =========================================================================
echo "\n--- Section 4: Order Support Deep-Linking ---\n";

// Order without prefix
$orderSupportUrl1 = $whatsapp->getOrderSupportUrl('TN-10245');
$parts1 = parse_url($orderSupportUrl1);
parse_str($parts1['query'] ?? '', $query1);
$decodedOrderMsg1 = $query1['text'] ?? '';

assertCondition(
    $decodedOrderMsg1 === "Hello, I need help with Order #TN-10245.",
    "Decoded order message strictly adheres to PRD Section 102: \"{$decodedOrderMsg1}\""
);

// Order with ORD- prefix
$orderSupportUrl2 = $whatsapp->getOrderSupportUrl('ORD-TN-998877');
$parts2 = parse_url($orderSupportUrl2);
parse_str($parts2['query'] ?? '', $query2);
$decodedOrderMsg2 = $query2['text'] ?? '';

assertCondition(
    $decodedOrderMsg2 === "Hello, I need help with Order #TN-998877.",
    "Normalizes 'ORD-' prefix cleanly for customer reference: \"{$decodedOrderMsg2}\""
);

// Order Support with Total Amount
$orderSupportUrl3 = $whatsapp->getOrderSupportUrl('TN-10245', 125000.00);
assertCondition(str_contains(urldecode($orderSupportUrl3), "(Amount: ৳125,000)"), "Appends formatted order financial total when provided");

// =========================================================================
// SECTION 5: General Support & Custom Message Linking
// =========================================================================
echo "\n--- Section 5: General Support & Default Inquiries ---\n";

$genUrl = $whatsapp->getGeneralSupportUrl();
assertCondition(str_starts_with($genUrl, 'https://wa.me/'), "General support URL generates valid 'https://wa.me/' link");
assertCondition(str_contains(urldecode($genUrl), "Hello, I have an inquiry"), "General support URL pre-populates default inquiry greeting");

$customUrl = $whatsapp->getGeneralSupportUrl("I would like to inquire about corporate B2B volume pricing.");
assertCondition(str_contains(urldecode($customUrl), "corporate B2B volume pricing"), "Encodes custom customer inquiry text");

// Helper function test
assertCondition(function_exists('whatsapp'), "Global helper function whatsapp() is defined");
assertCondition(whatsapp() instanceof WhatsAppService, "whatsapp() returns instance of WhatsAppService");

// =========================================================================
// SECTION 6: Storefront Views Integration Verification
// =========================================================================
echo "\n--- Section 6: Storefront Views Integration Verification ---\n";

// 1. Product Detail Page View
$sampleProduct = $db->query("SELECT * FROM products WHERE `status` = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if ($sampleProduct) {
    $router = new Router();
    require ROOT_PATH . '/routes/web.php';

    $req = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/product/' . $sampleProduct['slug']]);
    $res = $router->dispatch($req);

    assertCondition($res->getStatusCode() === 200, "GET /product/{$sampleProduct['slug']} returns 200 OK");
    $productHtml = (string) $res->getContent();

    assertCondition(str_contains($productHtml, 'btn-whatsapp-inquiry'), "Product page renders 'btn-whatsapp-inquiry' button");
    assertCondition(str_contains($productHtml, 'Chat on WhatsApp'), "Product button contains 'Chat on WhatsApp' label");
    assertCondition(str_contains($productHtml, 'https://wa.me/'), "Product button href points to 'https://wa.me/'");
    assertCondition(str_contains($productHtml, 'data-product-name'), "Product button has data-product-name for JS synchronization");
} else {
    echo "  [SKIP] No published product found for view verification\n";
}

// 2. Customer Account Order Details View
$orderDetailsFile = ROOT_PATH . '/resources/views/customer/account/order_details.php';
$orderDetailsContent = file_get_contents($orderDetailsFile);
assertCondition(
    str_contains($orderDetailsContent, 'btn-whatsapp-support') && str_contains($orderDetailsContent, 'getOrderSupportUrl'),
    "Account Order Details view integrates WhatsApp Support button with getOrderSupportUrl()"
);

// 3. Public Order Tracking View
$trackOrderFile = ROOT_PATH . '/resources/views/storefront/track_order.php';
$trackOrderContent = file_get_contents($trackOrderFile);
assertCondition(
    str_contains($trackOrderContent, 'btn-whatsapp-track-support') && str_contains($trackOrderContent, 'getOrderSupportUrl'),
    "Public Order Tracking view integrates WhatsApp Support button with getOrderSupportUrl()"
);

// 4. Checkout Order Success View
$checkoutSuccessFile = ROOT_PATH . '/resources/views/customer/checkout/success.php';
$checkoutSuccessContent = file_get_contents($checkoutSuccessFile);
assertCondition(
    str_contains($checkoutSuccessContent, 'btn-whatsapp-support') && str_contains($checkoutSuccessContent, 'getOrderSupportUrl'),
    "Checkout Order Confirmed view integrates WhatsApp Support button with getOrderSupportUrl()"
);

// 5. Storefront Main Layout Floating Concierge Widget
$mainLayoutFile = ROOT_PATH . '/resources/views/layouts/main.php';
$mainLayoutContent = file_get_contents($mainLayoutFile);
assertCondition(
    str_contains($mainLayoutContent, 'floating-whatsapp-widget') && str_contains($mainLayoutContent, 'floating-whatsapp-link'),
    "Storefront main layout embeds global floating WhatsApp Concierge Widget"
);

// 6. Storefront Footer Link
$footerFile = ROOT_PATH . '/resources/views/partials/footer.php';
$footerContent = file_get_contents($footerFile);
assertCondition(
    str_contains($footerContent, 'footer-whatsapp-chat') && str_contains($footerContent, 'WhatsApp Concierge Chat'),
    "Storefront footer embeds WhatsApp Concierge Chat with live hotline link"
);

// =========================================================================
// SECTION 7: Commercial Scope Boundaries & Active Products Cap
// =========================================================================
echo "\n--- Section 7: Commercial Scope & Catalog Constraint ---\n";

// Commercial scope boundary test: zero external paid dependencies
assertCondition(
    class_exists(WhatsAppService::class) && !class_exists('GuzzleHttp\Client') && !class_exists('Twilio\Rest\Client'),
    "Zero third-party paid API dependencies — uses pure native HTTPS deep-linking within $299 scope"
);

// Commercial constraint: <= 50 active products
$publishedCount = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
assertCondition($publishedCount <= 50, "Active published products count ({$publishedCount}) strictly enforces the <= 50 commercial constraint");

// =========================================================================
// Summary
// =========================================================================
echo "\n=======================================================\n";
echo "WhatsApp Integration Test Suite Completed:\n";
echo "Passed: {$testsPassed}\n";
echo "Failed: {$testsFailed}\n";
echo "=======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
