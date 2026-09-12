<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 09 — Step 30: Customer Profile, Address & Security
 * Verification of PRD Section 70 (Profile), Section 71 (Addresses),
 * and Worklog Page 18 (Security & Password change).
 */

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
        require $file;
    }
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');
\App\Core\Session::start();

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Csrf;
use App\Core\Security\Hash;
use App\Core\Session;
use App\Controllers\AccountController;
use App\Repositories\AddressRepository;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Repositories\WishlistRepository;
use App\Services\AuthService;

$db = Database::getConnection();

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

function makeTestRequest(string $method, string $uri, array $params = [], array $headers = []): Request
{
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    $urlQuery = [];
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
    }

    $get = $method === 'GET' ? array_merge($urlQuery, $params) : $urlQuery;
    $post = $method === 'POST' ? $params : [];

    $serverVars = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_HOST' => 'localhost',
        'REMOTE_ADDR' => '127.0.0.1',
    ];

    foreach ($headers as $k => $v) {
        $serverVars['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }

    return new Request($get, $post, [], $serverVars, []);
}

echo "======================================================\n";
echo " STEP 30 VERIFICATION: PROFILE, ADDRESS & SECURITY   \n";
echo "======================================================\n\n";

$orderRepo = new OrderRepository($db);
$wishlistRepo = new WishlistRepository($db);
$userRepo = new UserRepository($db);
$cartRepo = new CartRepository($db);
$addressRepo = new AddressRepository($db);
$authService = new AuthService($userRepo);
$accountCtrl = new AccountController($orderRepo, $wishlistRepo, $userRepo, $authService, $cartRepo, $addressRepo);

// --------------------------------------------------------------------------
// TEST 1: Unauthenticated redirects for Step 30 routes
// --------------------------------------------------------------------------
echo "--- Group 1: Authentication & Route Protection ---\n";
Session::destroy();
Session::start();

$routesToTest = [
    '/account/profile',
    '/account/addresses',
    '/account/security',
];

foreach ($routesToTest as $protectedUri) {
    $req = makeTestRequest('GET', $protectedUri);
    $res = $router->dispatch($req);
    assertCondition(
        $res->getStatusCode() === 302 && $res->getHeader('Location') === '/login',
        "Unauthenticated GET {$protectedUri} redirects to /login"
    );
    assertCondition(
        Session::get('intended_url') === $protectedUri,
        "Intended URL {$protectedUri} saved in session"
    );
}

// --------------------------------------------------------------------------
// SETUP TEST CUSTOMERS
// --------------------------------------------------------------------------
$testEmailA = 'customer_step30_a_' . uniqid() . '@example.com';
$testEmailB = 'customer_step30_b_' . uniqid() . '@example.com';
$originalPass = 'InitialPass123!';

$userA = $userRepo->create([
    'name' => 'Tanvir Ahmed',
    'email' => $testEmailA,
    'password' => Hash::make($originalPass),
    'phone' => '01711000111',
    'status' => 'active',
]);
$userIdA = (int) ($userA->id ?? $userA['id'] ?? $userA);

$userB = $userRepo->create([
    'name' => 'Nusrat Jahan',
    'email' => $testEmailB,
    'password' => Hash::make($originalPass),
    'phone' => '01811000222',
    'status' => 'active',
]);
$userIdB = (int) ($userB->id ?? $userB['id'] ?? $userB);

// Helper to authenticate as user A
$loginAsUserA = function () use ($userIdA, $testEmailA) {
    Session::destroy();
    Session::start();
    Session::set('user_id', $userIdA);
    Session::set('user_role', 'customer');
    Session::set('user_name', 'Tanvir Ahmed');
    Session::set('user_email', $testEmailA);
    Session::set('csrf_token', Csrf::token());
};

// Helper to authenticate as user B
$loginAsUserB = function () use ($userIdB, $testEmailB) {
    Session::destroy();
    Session::start();
    Session::set('user_id', $userIdB);
    Session::set('user_role', 'customer');
    Session::set('user_name', 'Nusrat Jahan');
    Session::set('user_email', $testEmailB);
    Session::set('csrf_token', Csrf::token());
};

// --------------------------------------------------------------------------
// TEST 2: Customer Profile (PRD Section 70)
// --------------------------------------------------------------------------
echo "\n--- Group 2: Customer Profile Management (PRD Section 70) ---\n";
$loginAsUserA();

$reqProfile = makeTestRequest('GET', '/account/profile');
$resProfile = $router->dispatch($reqProfile);

assertCondition($resProfile->getStatusCode() === 200, 'Authenticated GET /account/profile returns HTTP 200');
assertCondition(str_contains($resProfile->getContent(), 'My Profile'), 'Profile view contains "My Profile" heading');
assertCondition(str_contains($resProfile->getContent(), 'Tanvir Ahmed'), 'Profile view renders customer name');
assertCondition(str_contains($resProfile->getContent(), $testEmailA), 'Profile view renders customer email');

// Test updating profile name & phone
$csrfToken = Csrf::token();
$updateReq = makeTestRequest('POST', '/account/profile', [
    'csrf_token' => $csrfToken,
    'name' => 'Tanvir Ahmed Chowdhury',
    'phone' => '01799887766',
    'avatar_url' => 'https://example.com/avatar/tanvir.png',
]);
$updateRes = $router->dispatch($updateReq);

assertCondition($updateRes->getStatusCode() === 302, 'POST /account/profile redirects with 302 after update');
assertCondition($updateRes->getHeader('Location') === '/account/profile', 'Redirects back to /account/profile');

$updatedUserA = $userRepo->findById($userIdA);
assertCondition(
    $updatedUserA && ($updatedUserA->name === 'Tanvir Ahmed Chowdhury' || $updatedUserA['name'] === 'Tanvir Ahmed Chowdhury'),
    'Customer name updated in database to "Tanvir Ahmed Chowdhury"'
);
$storedPhone = is_array($updatedUserA) ? $updatedUserA['phone'] : $updatedUserA->phone;
assertCondition($storedPhone === '01799887766', 'Customer phone updated in database to "01799887766"');
assertCondition(Session::get('user_name') === 'Tanvir Ahmed Chowdhury', 'Session user_name synchronized with updated name');

// --------------------------------------------------------------------------
// TEST 3: Customer Address Management (PRD Section 71)
// --------------------------------------------------------------------------
echo "\n--- Group 3: Customer Address CRUD & Default Rules (PRD Section 71) ---\n";

// GET /account/addresses
$reqAddresses = makeTestRequest('GET', '/account/addresses');
$resAddresses = $router->dispatch($reqAddresses);
assertCondition($resAddresses->getStatusCode() === 200, 'Authenticated GET /account/addresses returns HTTP 200');
assertCondition(str_contains($resAddresses->getContent(), 'Saved Addresses'), 'Addresses view renders "Saved Addresses" heading');

// Add Address 1 (Home) - should auto-promote to default
$csrfToken = Csrf::token();
$addr1Req = makeTestRequest('POST', '/account/addresses', [
    'csrf_token' => $csrfToken,
    'name' => 'Tanvir Home Delivery',
    'phone' => '01799887766',
    'address' => 'House 12, Road 4, Sector 7',
    'area' => 'Uttara',
    'district' => 'Dhaka',
    'division' => 'Dhaka',
    'type' => 'home',
    'is_default' => '0', // even if 0, first address becomes default
]);
$addr1Res = $router->dispatch($addr1Req);
assertCondition($addr1Res->getStatusCode() === 302, 'POST /account/addresses redirects after creation');

$addressesA = $addressRepo->getByUserId($userIdA);
assertCondition(count($addressesA) === 1, 'First address saved in database for customer');
assertCondition((int) $addressesA[0]['is_default'] === 1, 'First saved address is automatically promoted to is_default = 1');
$addrId1 = (int) $addressesA[0]['id'];

// Add Address 2 (Office) with is_default = 1 - should demote Address 1
$addr2Req = makeTestRequest('POST', '/account/addresses', [
    'csrf_token' => $csrfToken,
    'name' => 'Tanvir Tech Office',
    'phone' => '01799887766',
    'address' => 'Level 8, Crystal Palace, Gulshan-2',
    'area' => 'Gulshan',
    'district' => 'Dhaka',
    'division' => 'Dhaka',
    'type' => 'office',
    'is_default' => '1',
]);
$addr2Res = $router->dispatch($addr2Req);

$addressesA = $addressRepo->getByUserId($userIdA);
assertCondition(count($addressesA) === 2, 'Customer now has 2 saved addresses');

$defaultAddr = $addressRepo->getDefaultByUserId($userIdA);
assertCondition($defaultAddr && (int) $defaultAddr['id'] !== $addrId1, 'New address is now the default address');
assertCondition($defaultAddr && $defaultAddr['type'] === 'office', 'Default address is Office address');
$addrId2 = (int) $defaultAddr['id'];

// Verify Address 1 was demoted
$refreshedAddr1 = $addressRepo->findByIdAndUser($addrId1, $userIdA);
assertCondition($refreshedAddr1 && (int) $refreshedAddr1['is_default'] === 0, 'Previous default address (Address 1) is now is_default = 0');

// Switch default back to Address 1 via POST /account/addresses/{id}/set-default
$setDefaultReq = makeTestRequest('POST', "/account/addresses/{$addrId1}/set-default", [
    'csrf_token' => $csrfToken,
]);
$setDefaultRes = $router->dispatch($setDefaultReq);
assertCondition($setDefaultRes->getStatusCode() === 302, 'POST /account/addresses/{id}/set-default redirects');

$defaultAddrNow = $addressRepo->getDefaultByUserId($userIdA);
assertCondition($defaultAddrNow && (int) $defaultAddrNow['id'] === $addrId1, 'Address 1 successfully promoted back to default');

// Update Address 2
$updateAddrReq = makeTestRequest('POST', "/account/addresses/{$addrId2}", [
    'csrf_token' => $csrfToken,
    'name' => 'Tanvir Corporate HQ',
    'phone' => '01711223344',
    'address' => 'Tower B, Plot 15, Banani',
    'area' => 'Banani',
    'district' => 'Dhaka',
    'division' => 'Dhaka',
    'type' => 'office',
    'is_default' => '0',
]);
$updateAddrRes = $router->dispatch($updateAddrReq);
assertCondition($updateAddrRes->getStatusCode() === 302, 'POST /account/addresses/{id} updates address');

$refreshedAddr2 = $addressRepo->findByIdAndUser($addrId2, $userIdA);
assertCondition($refreshedAddr2 && $refreshedAddr2['name'] === 'Tanvir Corporate HQ', 'Address 2 name updated to "Tanvir Corporate HQ"');
assertCondition($refreshedAddr2 && $refreshedAddr2['area'] === 'Banani', 'Address 2 area updated to "Banani"');

// Tenant isolation: Customer B CANNOT update or delete Customer A's address
echo "\n--- Group 4: Tenant Isolation & Multi-Customer Security ---\n";
$loginAsUserB();

// Customer B attempts to set default on Customer A's address
$illegalDefaultReq = makeTestRequest('POST', "/account/addresses/{$addrId1}/set-default", [
    'csrf_token' => Csrf::token(),
]);
$router->dispatch($illegalDefaultReq);
assertCondition(
    Session::getFlash('error') !== null,
    'Customer B cannot modify default status on Customer A address'
);

// Customer B attempts to delete Customer A's address
$illegalDeleteReq = makeTestRequest('POST', "/account/addresses/{$addrId1}/delete", [
    'csrf_token' => Csrf::token(),
]);
$router->dispatch($illegalDeleteReq);
$stillExistsAddr1 = $addressRepo->findByIdAndUser($addrId1, $userIdA);
assertCondition($stillExistsAddr1 !== null, 'Customer A address was NOT deleted by Customer B request');

// Switch back to Customer A and delete Address 1 (which was default)
$loginAsUserA();
$deleteAddr1Req = makeTestRequest('POST', "/account/addresses/{$addrId1}/delete", [
    'csrf_token' => Csrf::token(),
]);
$deleteAddr1Res = $router->dispatch($deleteAddr1Req);
assertCondition($deleteAddr1Res->getStatusCode() === 302, 'Customer A successfully deletes Address 1');

$remainingAddresses = $addressRepo->getByUserId($userIdA);
assertCondition(count($remainingAddresses) === 1, 'Only 1 address remains for Customer A');
assertCondition(
    (int) $remainingAddresses[0]['is_default'] === 1,
    'Remaining address (Address 2) automatically promoted to default after deleting previous default'
);

// --------------------------------------------------------------------------
// TEST 5: Security & Password Management (Worklog Page 18)
// --------------------------------------------------------------------------
echo "\n--- Group 5: Security & Password Change (Worklog Page 18) ---\n";

// GET /account/security
$secReq = makeTestRequest('GET', '/account/security');
$secRes = $router->dispatch($secReq);
assertCondition($secRes->getStatusCode() === 200, 'Authenticated GET /account/security returns HTTP 200');
assertCondition(str_contains($secRes->getContent(), 'Security & Password'), 'Security view contains heading');
assertCondition(str_contains($secRes->getContent(), 'Argon2 / Bcrypt'), 'Security view displays password hashing protection indicator');

// Subtest: Wrong current password
$wrongPassReq = makeTestRequest('POST', '/account/security/password', [
    'csrf_token' => Csrf::token(),
    'current_password' => 'CompletelyWrongPass!',
    'new_password' => 'NewStrongPass2026!',
    'new_password_confirmation' => 'NewStrongPass2026!',
]);
$router->dispatch($wrongPassReq);
assertCondition(
    Session::getFlash('error') === 'The current password you entered is incorrect.',
    'Rejects password change with incorrect current password'
);

// Subtest: Short new password (< 8 chars)
$shortPassReq = makeTestRequest('POST', '/account/security/password', [
    'csrf_token' => Csrf::token(),
    'current_password' => $originalPass,
    'new_password' => 'Short1!',
    'new_password_confirmation' => 'Short1!',
]);
$router->dispatch($shortPassReq);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'at least 8 characters'),
    'Rejects new password shorter than 8 characters'
);

// Subtest: Mismatched confirmation
$mismatchReq = makeTestRequest('POST', '/account/security/password', [
    'csrf_token' => Csrf::token(),
    'current_password' => $originalPass,
    'new_password' => 'ValidNewPass2026!',
    'new_password_confirmation' => 'DifferentPass2026!',
]);
$router->dispatch($mismatchReq);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'confirmation does not match'),
    'Rejects mismatched new password confirmation'
);

// Subtest: Valid password update
$newSecret = 'BrandNewSecretPass2026!';
$validPassReq = makeTestRequest('POST', '/account/security/password', [
    'csrf_token' => Csrf::token(),
    'current_password' => $originalPass,
    'new_password' => $newSecret,
    'new_password_confirmation' => $newSecret,
]);
$validPassRes = $router->dispatch($validPassReq);
assertCondition($validPassRes->getStatusCode() === 302, 'POST /account/security/password redirects after success');
assertCondition(
    Session::getFlash('success') === 'Your password has been changed successfully.',
    'Success flash message set for password change'
);

// Verify database hash matches new password and old password fails
assertCondition(
    !$userRepo->verifyPassword($userIdA, $originalPass),
    'Old password no longer verifies after change'
);
assertCondition(
    $userRepo->verifyPassword($userIdA, $newSecret),
    'New password successfully verifies with Hash::check'
);

// Verify login with new password succeeds via AuthService
$loginResult = $authService->login($testEmailA, $newSecret);
assertCondition(!empty($loginResult['success']), 'Customer can successfully authenticate with newly changed password');

// --------------------------------------------------------------------------
// TEST 6: Commercial Scope Constraint Check
// --------------------------------------------------------------------------
echo "\n--- Group 6: Strict Commercial Scope Check ---\n";
$stmt = $db->query("SELECT COUNT(*) as active_cnt FROM `products` WHERE `status` = 'published'");
$activeCount = (int) $stmt->fetch(PDO::FETCH_ASSOC)['active_cnt'];
assertCondition(
    $activeCount <= 50,
    "Strict 50 active products cap verified: currently {$activeCount} published products in database"
);

// Cleanup test records
$db->prepare("DELETE FROM `customer_addresses` WHERE `user_id` IN (?, ?)")->execute([$userIdA, $userIdB]);
$db->prepare("DELETE FROM `users` WHERE `id` IN (?, ?)")->execute([$userIdA, $userIdB]);

echo "\n======================================================\n";
echo " STEP 30 TEST RESULTS: {$testsPassed} PASSED, {$testsFailed} FAILED\n";
echo "======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
