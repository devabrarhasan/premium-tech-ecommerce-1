<?php

declare(strict_types=1);

/**
 * Step 09 Verification: Admin Authentication & Console Security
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

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Hash;
use App\Core\Session;
use App\Models\Admin;
use App\Repositories\AdminRepository;
use App\Services\AdminAuthService;

echo "============================================\n";
echo " STEP 09: ADMIN AUTHENTICATION VERIFICATION \n";
echo "============================================\n\n";

$adminRepo = new AdminRepository();
$adminAuthService = new AdminAuthService($adminRepo);
$db = Database::getConnection();

function makeRequest(string $method, string $uri, array $post = []): Request {
    return new Request([], $post, [], [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ]);
}

// ----------------------------------------------------
// Test 1: Seeded Admin Exists
// ----------------------------------------------------
echo "[1/7] Testing Seeded Admin Existence...\n";
$admin = $adminRepo->findByEmail('admin@techstore.com');
assert($admin !== null, 'Seeded admin admin@techstore.com should exist');
assert($admin->role === 'superadmin', 'Seeded admin role should be superadmin');
assert($admin->isActive() === true, 'Seeded admin should have active status');
echo "  ✓ Seeded superadmin confirmed (ID: {$admin->id}, Role: {$admin->role})\n";

// ----------------------------------------------------
// Test 2: Admin Authentication Service (Valid & Invalid Credentials)
// ----------------------------------------------------
echo "[2/7] Testing AdminAuthService Credentials Validation...\n";

// Invalid Password
$badPassResult = $adminAuthService->login('admin@techstore.com', 'WrongPassword123!', '192.168.1.50');
assert($badPassResult['success'] === false, 'Login with wrong password must fail');
assert($badPassResult['code'] === 401, 'Login with wrong password should return 401');

// Non-existent Email
$badEmailResult = $adminAuthService->login('nobody@techstore.com', 'SomePassword123!', '192.168.1.50');
assert($badEmailResult['success'] === false, 'Login with non-existent email must fail');
assert($badEmailResult['code'] === 401, 'Login with non-existent email should return 401');

// Valid Login
$validResult = $adminAuthService->login('admin@techstore.com', 'AdminPassword2026!', '127.0.0.1');
assert($validResult['success'] === true, 'Login with valid credentials must succeed');
assert($adminAuthService->check() === true, 'AdminAuthService::check() must return true');
assert(Session::get('admin_id') === (int) $admin->id, 'Session admin_id must match');
assert(Session::get('admin_role') === 'superadmin', 'Session admin_role must match');
echo "  ✓ Valid & invalid admin login attempts correctly evaluated\n";

// ----------------------------------------------------
// Test 3: Admin Audit Logging (PRD Section 141)
// ----------------------------------------------------
echo "[3/7] Testing Admin Audit Logging in admin_logs...\n";
$stmt = $db->prepare("SELECT * FROM `admin_logs` WHERE `admin_id` = :aid AND `action` = 'login' ORDER BY `id` DESC LIMIT 1");
$stmt->execute(['aid' => $admin->id]);
$log = $stmt->fetch();
assert($log !== false, 'Admin login action must be logged into admin_logs table');
assert($log['target_type'] === 'auth', 'Audit log target_type must be auth');
assert($log['ip_address'] === '127.0.0.1', 'Audit log ip_address must be logged');
echo "  ✓ Audit log recorded in admin_logs (Log ID: {$log['id']}, Action: {$log['action']}, Time: {$log['created_at']})\n";

// ----------------------------------------------------
// Test 4: Inactive Administrator Access Block
// ----------------------------------------------------
// Clean up any previous test leftovers
$db->exec("DELETE FROM `admins` WHERE `email` LIKE 'suspended%'");

$suspEmail = 'suspended_' . uniqid() . '@techstore.com';
$tempAdmin = $adminRepo->create([
    'name' => 'Suspended Admin',
    'email' => $suspEmail,
    'password' => Hash::make('SecretPassword123!'),
    'role' => 'manager',
    'status' => 'inactive',
]);
$suspendedResult = $adminAuthService->login($suspEmail, 'SecretPassword123!', '127.0.0.1');
assert($suspendedResult['success'] === false, 'Inactive admin login must fail');
assert($suspendedResult['code'] === 403, 'Inactive admin login must return 403 Forbidden');
$db->exec("DELETE FROM `admins` WHERE `id` = " . (int) $tempAdmin);
echo "  ✓ Suspended/inactive admin accounts strictly forbidden\n";

// ----------------------------------------------------
// Test 5: Admin Logout & Session Cleanup
// ----------------------------------------------------
echo "[5/7] Testing Admin Logout...\n";
$adminAuthService->logout();
assert($adminAuthService->check() === false, 'AdminAuthService::check() must be false after logout');
assert(Session::get('admin_id') === null, 'Session admin_id must be null after logout');
assert(Session::get('admin_role') === null, 'Session admin_role must be null after logout');
echo "  ✓ Admin session successfully wiped on logout\n";

// ----------------------------------------------------
// Test 6: Cross-Panel Isolation (Customer vs Admin Route Guards)
// ----------------------------------------------------
echo "[6/7] Testing Access Separation between Customer & Admin...\n";

// A. Unauthenticated user accessing /admin/dashboard -> redirect to /admin/login
$reqGuest = makeRequest('GET', '/admin/dashboard');
$resGuest = $router->dispatch($reqGuest);
assert($resGuest->isRedirect(), 'Guest requesting /admin/dashboard must be redirected');
assert(str_contains($resGuest->getHeader('Location') ?? '', '/admin/login'), 'Guest must be redirected to /admin/login');

// B. Customer session accessing /admin/dashboard -> blocked & redirected to /admin/login
Session::set('user_id', 999);
Session::set('user_email', 'customer@example.com');
Session::remove('admin_id');
$reqCustOnAdmin = makeRequest('GET', '/admin/dashboard');
$resCustOnAdmin = $router->dispatch($reqCustOnAdmin);
assert($resCustOnAdmin->isRedirect(), 'Customer session accessing admin console must be redirected');
assert(str_contains($resCustOnAdmin->getHeader('Location') ?? '', '/admin/login'), 'Customer must be redirected to /admin/login');

// C. Admin session accessing /account customer dashboard -> blocked & redirected to /login
Session::remove('user_id');
Session::set('admin_id', (int) $admin->id);
$reqAdminOnCust = makeRequest('GET', '/account');
$resAdminOnCust = $router->dispatch($reqAdminOnCust);
assert($resAdminOnCust->isRedirect(), 'Admin without customer session accessing /account must be redirected to /login');
assert(str_contains($resAdminOnCust->getHeader('Location') ?? '', '/login'), 'Admin accessing customer /account redirected to /login');

echo "  ✓ Customer and Admin panel authentication domains strictly isolated\n";

// ----------------------------------------------------
// Test 7: Admin Console Routes & Dashboard Render
// ----------------------------------------------------
echo "[7/7] Testing Admin Console HTTP Flow & Dashboard Views...\n";

// Clear session to test unauthenticated login page
Session::remove('admin_id');
Session::remove('admin_name');
Session::remove('admin_role');

// GET /admin/login (200 OK)
$reqLogin = makeRequest('GET', '/admin/login');
$resLogin = $router->dispatch($reqLogin);
assert($resLogin->getStatusCode() === 200, 'GET /admin/login must return 200');
assert(str_contains($resLogin->getContent(), 'Admin Console'), 'Login page must contain Admin Console badge');
assert(str_contains($resLogin->getContent(), 'csrf_token'), 'Login page must include CSRF field');

// GET /admin/dashboard as authenticated Admin (200 OK)
Session::set('admin_id', (int) $admin->id);
Session::set('admin_name', (string) $admin->name);
Session::set('admin_role', (string) $admin->role);

$reqDash = makeRequest('GET', '/admin/dashboard');
$resDash = $router->dispatch($reqDash);
assert($resDash->getStatusCode() === 200, 'GET /admin/dashboard must return 200 for authenticated admin');
assert(str_contains($resDash->getContent(), 'Commercial Catalog Limit'), 'Dashboard must display PRD Commercial Catalog Limit banner');
assert(str_contains($resDash->getContent(), '50'), 'Dashboard must display PRD 50 product commercial cap');
assert(str_contains($resDash->getContent(), 'Recent Admin Audit Log'), 'Dashboard must render recent audit log section');

echo "  ✓ Admin dashboard renders complete with KPI cards, commercial 50-limit tracker, and audit log\n";

echo "\n============================================\n";
echo "✓ ALL 7 STEP 09 ADMIN AUTH TESTS PASSED!\n";
echo "============================================\n";
