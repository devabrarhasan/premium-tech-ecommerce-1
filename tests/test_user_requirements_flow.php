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
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require_once $file;
});

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Controllers\CartController;
use App\Controllers\WishlistController;
use App\Controllers\ProductController;
use App\Controllers\AuthController;

echo "======================================================\n";
echo " VERIFYING USER'S 5 NEW REQUIREMENTS\n";
echo "======================================================\n\n";

Session::start();
$pass = 0;
$fail = 0;

function check(bool $condition, string $msg): void {
    global $pass, $fail;
    if ($condition) {
        echo "  [PASS] {$msg}\n";
        $pass++;
    } else {
        echo "  [FAIL] {$msg}\n";
        $fail++;
    }
}

// -------------------------------------------------------------------
// 1. Requirement 1: Product details page promotion transparency
// -------------------------------------------------------------------
echo "--- Requirement 1: Product details promotion notice ---\n";
$prodCtrl = new ProductController();
$reqProd = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/products/iphone-18-pro-max']);
$resProd = $prodCtrl->show($reqProd, 'iphone-18-pro-max');
check($resProd->getStatusCode() === 200, "GET /products/iphone-18-pro-max returns HTTP 200");
$prodHtml = $resProd->getContent();
check(str_contains($prodHtml, 'product-promotion-info-card'), "Product details page renders product-promotion-info-card");
check(str_contains($prodHtml, 'Weekend Tech Flash Sale'), "Product details page mentions the specific active campaign name");
check(str_contains($prodHtml, 'Discount applied:') || str_contains($prodHtml, 'OFF'), "Product details page explains the campaign discount amount");

// -------------------------------------------------------------------
// 2. Requirement 2: Cart page cleanliness (no recommendations)
// -------------------------------------------------------------------
echo "\n--- Requirement 2: Cart page cleanliness (no recommendations) ---\n";
$cartCtrl = new CartController();
$reqCart = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/cart']);
$resCart = $cartCtrl->index($reqCart);
check($resCart->getStatusCode() === 200, "GET /cart returns HTTP 200");
$cartHtml = $resCart->getContent();
check(!str_contains($cartHtml, 'Recommended Add-Ons'), "Cart page cleanly omits 'Recommended Add-Ons'");
check(!str_contains($cartHtml, 'cart-recommended-section'), "Cart page has no recommended hardware cross-sell section");

// -------------------------------------------------------------------
// 3. Requirement 3: Wishlist category-based suggestions
// -------------------------------------------------------------------
echo "\n--- Requirement 3: Wishlist category-based suggestions ---\n";
$wishCtrl = new WishlistController();

// A. Empty wishlist test
Session::remove('user_id');
Session::remove('customer_id');
Session::set('guest_session_id', 'empty_test_sess_' . uniqid());
$reqWishEmpty = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/wishlist']);
$resWishEmpty = $wishCtrl->index($reqWishEmpty);
$wishEmptyHtml = $resWishEmpty->getContent();
check(!str_contains($wishEmptyHtml, 'wishlist-suggestions-grid'), "Empty wishlist does NOT show suggestions section");

// -------------------------------------------------------------------
// 4. Requirement 4: Unauthenticated users CANNOT add to Cart or Wishlist
// -------------------------------------------------------------------
echo "\n--- Requirement 4: Unauthenticated users blocked from Cart and Wishlist ---\n";
Session::remove('user_id');
Session::remove('customer_id');

// Cart add without login (JSON)
$reqCartAddNoAuthJson = new Request([], ['product_id' => 1, 'quantity' => 1], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/cart/add',
    'HTTP_ACCEPT' => 'application/json'
]);
$resCartAddNoAuthJson = $cartCtrl->add($reqCartAddNoAuthJson);
check($resCartAddNoAuthJson->getStatusCode() === 401, "Unauthenticated POST /cart/add (JSON) returns HTTP 401");
$cartJson = json_decode($resCartAddNoAuthJson->getContent(), true);
check(($cartJson['redirect'] ?? '') === url('/login'), "JSON response directs to url('/login')");
check(($cartJson['require_login'] ?? false) === true, "JSON response flags require_login: true");

// Cart add without login (Regular form)
$reqCartAddNoAuthForm = new Request([], ['product_id' => 1, 'quantity' => 1], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/cart/add'
]);
$resCartAddNoAuthForm = $cartCtrl->add($reqCartAddNoAuthForm);
check($resCartAddNoAuthForm->getStatusCode() === 302, "Unauthenticated POST /cart/add (Form) redirects (HTTP 302)");
check(str_contains($resCartAddNoAuthForm->getHeader('Location') ?? '', '/login'), "Form POST /cart/add redirects to /login");

// Wishlist toggle without login (JSON)
$reqWishToggleNoAuthJson = new Request([], ['product_id' => 1], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/wishlist/toggle',
    'HTTP_ACCEPT' => 'application/json'
]);
$resWishToggleNoAuthJson = $wishCtrl->toggle($reqWishToggleNoAuthJson);
check($resWishToggleNoAuthJson->getStatusCode() === 401, "Unauthenticated POST /wishlist/toggle (JSON) returns HTTP 401");
$wishJson = json_decode($resWishToggleNoAuthJson->getContent(), true);
check(($wishJson['redirect'] ?? '') === url('/login'), "Wishlist JSON response directs to url('/login')");

// Wishlist toggle without login (Regular form)
$reqWishToggleNoAuthForm = new Request([], ['product_id' => 1], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/wishlist/toggle'
]);
$resWishToggleNoAuthForm = $wishCtrl->toggle($reqWishToggleNoAuthForm);
check($resWishToggleNoAuthForm->getStatusCode() === 302, "Unauthenticated POST /wishlist/toggle (Form) redirects (HTTP 302)");
check(str_contains($resWishToggleNoAuthForm->getHeader('Location') ?? '', '/login'), "Form POST /wishlist/toggle redirects to /login");

// -------------------------------------------------------------------
// 5. Requirement 5: Login and Sign Up redirect to homepage (/)
// -------------------------------------------------------------------
echo "\n--- Requirement 5: Login and Register redirect to homepage (/) ---\n";
// Create a temporary user for login test
$db = \App\Core\Database::getConnection();
$testEmail = 'user_req_test_' . uniqid() . '@example.com';
$hashPass = \App\Core\Security\Hash::make('password123');
$db->prepare("INSERT INTO `users` (`name`, `email`, `password`, `status`) VALUES ('Req Test User', :email, :pass, 'active')")
   ->execute(['email' => $testEmail, 'pass' => $hashPass]);
$createdUserId = (int) $db->lastInsertId();

$authCtrl = new AuthController();

// Test Login redirect (Form)
$reqLogin = new Request([], ['email' => $testEmail, 'password' => 'password123'], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/login'
]);
$resLogin = $authCtrl->login($reqLogin);
check($resLogin->getStatusCode() === 302, "POST /login returns HTTP 302");
check($resLogin->getHeader('Location') === url('/'), "POST /login redirects directly to homepage url('/')");

// Test Login redirect (JSON)
$reqLoginJson = new Request([], ['email' => $testEmail, 'password' => 'password123'], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/login',
    'HTTP_X_REQUESTED_WITH' => 'xmlhttprequest',
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json'
]);
$resLoginJson = $authCtrl->login($reqLoginJson);
$loginJsonData = json_decode($resLoginJson->getContent(), true);
check(($loginJsonData['redirect'] ?? '') === url('/'), "JSON POST /login specifies redirect to url('/')");

// Test Register redirect (Form)
$regEmail = 'user_reg_test_' . uniqid() . '@example.com';
$reqReg = new Request([], [
    'name' => 'New Customer',
    'email' => $regEmail,
    'password' => 'SecurePass123!',
    'password_confirmation' => 'SecurePass123!',
], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/register'
]);
$resReg = $authCtrl->register($reqReg);
check($resReg->getStatusCode() === 302, "POST /register returns HTTP 302");
check($resReg->getHeader('Location') === url('/'), "POST /register redirects directly to homepage url('/')");

// Cleanup test users
$db->exec("DELETE FROM `users` WHERE `id` = {$createdUserId}");
$db->prepare("DELETE FROM `users` WHERE `email` = :email")->execute(['email' => $regEmail]);

echo "\n======================================================\n";
echo " RESULTS: {$pass} PASSED, {$fail} FAILED\n";
echo "======================================================\n";
exit($fail > 0 ? 1 : 0);
