<?php

declare(strict_types=1);

/**
 * Test Suite: Google & Facebook Social Authentication (Sign In & Sign Up)
 * Verifies Frontend, Backend, Database, Security, Account Linking & Session Management.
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
        require_once $file;
    }
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');

use App\Core\Database;
use App\Core\Session;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\SocialAuthService;
use App\Services\AuthService;
use App\Services\Admin\SettingService;

echo "====================================================================\n";
echo " Nexora Social Authentication Test Suite (Google & Facebook)\n";
echo "====================================================================\n\n";

$db = Database::getConnection();
$userRepo = new UserRepository($db);
$authService = new AuthService($userRepo);
$socialAuthService = new SocialAuthService($userRepo, $authService);
$passed = 0;
$failed = 0;

function assertTest(string $description, bool $condition, string $detail = '') {
    global $passed, $failed;
    if ($condition) {
        echo " [PASS] " . $description . "\n";
        $passed++;
    } else {
        echo " [FAIL] " . $description . ($detail ? " => " . $detail : "") . "\n";
        $failed++;
    }
}

// -------------------------------------------------------------------------
// 1. Database Schema Verification
// -------------------------------------------------------------------------
echo "--- 1. Database Schema Verification ---\n";

$colsStmt = $db->query("SHOW COLUMNS FROM users");
$columns = $colsStmt->fetchAll(PDO::FETCH_ASSOC);
$colNames = array_column($columns, 'Field');
$colDetails = [];
foreach ($columns as $c) {
    $colDetails[$c['Field']] = $c;
}

assertTest("users table contains 'google_id' column", in_array('google_id', $colNames, true));
assertTest("users table contains 'facebook_id' column", in_array('facebook_id', $colNames, true));
assertTest("users table contains 'auth_provider' column", in_array('auth_provider', $colNames, true));
assertTest("users table 'password' column is nullable", isset($colDetails['password']) && $colDetails['password']['Null'] === 'YES');

// Check indexes
$idxStmt = $db->query("SHOW INDEX FROM users");
$indexes = $idxStmt->fetchAll(PDO::FETCH_ASSOC);
$keyNames = array_column($indexes, 'Key_name');
assertTest("users table has index for 'google_id'", in_array('idx_users_google_id', $keyNames, true));
assertTest("users table has index for 'facebook_id'", in_array('idx_users_facebook_id', $keyNames, true));
assertTest("users table has index for 'auth_provider'", in_array('idx_users_auth_provider', $keyNames, true));

// -------------------------------------------------------------------------
// 2. User Model Methods
// -------------------------------------------------------------------------
echo "\n--- 2. User Model Helper Methods ---\n";

$googleUser = new User([
    'id' => 9991,
    'name' => 'Google Tester',
    'email' => 'google.tester@example.com',
    'google_id' => 'goog_1234567890',
    'auth_provider' => 'google',
    'status' => 'active',
    'email_verified_at' => date('Y-m-d H:i:s'),
]);

assertTest("User::isGoogleUser() returns true for google_id", $googleUser->isGoogleUser() === true);
assertTest("User::isFacebookUser() returns false for Google user", $googleUser->isFacebookUser() === false);
assertTest("User::isSocialUser() returns true for Google user", $googleUser->isSocialUser() === true);
assertTest("User::getAuthProvider() returns 'google'", $googleUser->getAuthProvider() === 'google');

$fbUser = new User([
    'id' => 9992,
    'name' => 'Facebook Tester',
    'email' => 'fb.tester@example.com',
    'facebook_id' => 'fb_9876543210',
    'auth_provider' => 'facebook',
    'status' => 'active',
]);

assertTest("User::isFacebookUser() returns true for facebook_id", $fbUser->isFacebookUser() === true);
assertTest("User::isGoogleUser() returns false for Facebook user", $fbUser->isGoogleUser() === false);
assertTest("User::isSocialUser() returns true for Facebook user", $fbUser->isSocialUser() === true);
assertTest("User::getAuthProvider() returns 'facebook'", $fbUser->getAuthProvider() === 'facebook');

// -------------------------------------------------------------------------
// 3. SocialAuthService URLs & CSRF State Security
// -------------------------------------------------------------------------
echo "\n--- 3. SocialAuthService URLs & CSRF State Security ---\n";

Session::start();

$googleUrl = $socialAuthService->getGoogleAuthUrl('login');
$savedState = Session::get('oauth_state');
assertTest("Google Auth URL is generated", !empty($googleUrl));
assertTest("CSRF OAuth state is stored in session", !empty($savedState) && strlen($savedState) === 64);
assertTest("State validation succeeds with correct token", $socialAuthService->validateState($savedState) === true);
assertTest("State validation fails with invalid token", $socialAuthService->validateState('invalid_tampered_state') === false);
assertTest("State validation fails with null/empty token", $socialAuthService->validateState('') === false);

$fbUrl = $socialAuthService->getFacebookAuthUrl('register');
assertTest("Facebook Auth URL is generated", !empty($fbUrl));

// -------------------------------------------------------------------------
// 4. Registration Flow via Social Auth (New User)
// -------------------------------------------------------------------------
echo "\n--- 4. Registration via Social Auth (Google & Facebook) ---\n";

$testGoogleEmail = 'test.google.signup.' . time() . '@nexora-social-test.internal';
$testGoogleId = 'goog_sub_' . bin2hex(random_bytes(10));
$testGoogleName = 'Test Google Customer';
$testGoogleAvatar = 'https://lh3.googleusercontent.com/a/test-avatar-photo';

$result = $socialAuthService->processSocialUser('google', $testGoogleId, $testGoogleEmail, $testGoogleName, $testGoogleAvatar);

assertTest("processSocialUser returns success for new Google user", $result['success'] === true);
assertTest("processSocialUser marks user as new registration", ($result['data']['is_new'] ?? false) === true);

$createdUser = $userRepo->findByGoogleId($testGoogleId);
assertTest("New user is queryable via UserRepository::findByGoogleId()", $createdUser !== null);
assertTest("Created user email matches", $createdUser && $createdUser->email === $testGoogleEmail);
assertTest("Created user auth_provider is 'google'", $createdUser && $createdUser->auth_provider === 'google');
assertTest("Created user avatar is persisted", $createdUser && $createdUser->avatar === $testGoogleAvatar);
assertTest("Created user email_verified_at is automatically set", $createdUser && !empty($createdUser->email_verified_at));
assertTest("Created user session is established", Session::get('user_id') === (int) $createdUser->id);

// -------------------------------------------------------------------------
// 5. Existing Account Linking Flow (Matching Email)
// -------------------------------------------------------------------------
echo "\n--- 5. Existing Account Linking Flow ---\n";

// Create existing traditional user first
$existingEmail = 'traditional.shopper.' . time() . '@example.com';
$createdId = $userRepo->create([
    'name' => 'Traditional Shopper',
    'email' => $existingEmail,
    'password' => \App\Core\Security\Hash::make('Secret12345!'),
    'auth_provider' => 'local',
    'status' => 'active',
]);

$existingUser = $userRepo->find($createdId);
assertTest("Traditional user created in DB", $existingUser !== null);
assertTest("Traditional user initially has null facebook_id", empty($existingUser->facebook_id));

// Now user clicks "Sign in with Facebook" with the same email address
$fbSocialId = 'fb_meta_' . bin2hex(random_bytes(10));
$fbAvatar = 'https://graph.facebook.com/v19.0/picture/sample.jpg';

$linkResult = $socialAuthService->processSocialUser('facebook', $fbSocialId, $existingEmail, 'Traditional Shopper', $fbAvatar);

assertTest("processSocialUser succeeds on account linking", $linkResult['success'] === true);
assertTest("processSocialUser does NOT mark user as new", ($linkResult['data']['is_new'] ?? true) === false);

$updatedUser = $userRepo->find($createdId);
assertTest("Existing user record is updated with facebook_id", $updatedUser->facebook_id === $fbSocialId);
assertTest("Existing user record auth_provider updated to 'facebook'", $updatedUser->auth_provider === 'facebook');
assertTest("User is findable via UserRepository::findByFacebookId()", $userRepo->findByFacebookId($fbSocialId) !== null);
assertTest("Session updated to linked user ID", Session::get('user_id') === (int) $updatedUser->id);

// -------------------------------------------------------------------------
// 6. Account Status Protection (Banned / Inactive User)
// -------------------------------------------------------------------------
echo "\n--- 6. Account Status Protection ---\n";

$bannedEmail = 'banned.fraud.' . time() . '@example.com';
$bannedId = $userRepo->create([
    'name' => 'Banned User',
    'email' => $bannedEmail,
    'password' => \App\Core\Security\Hash::make('Secret12345!'),
    'auth_provider' => 'google',
    'google_id' => 'goog_banned_' . time(),
    'status' => 'banned',
]);

$bannedUser = $userRepo->find($bannedId);
$bannedResult = $socialAuthService->processSocialUser('google', (string)$bannedUser->google_id, $bannedEmail, 'Banned User');
assertTest("Banned user is prevented from logging in via OAuth", $bannedResult['success'] === false && $bannedResult['code'] === 403);

// -------------------------------------------------------------------------
// 7. Frontend Views Verification
// -------------------------------------------------------------------------
echo "\n--- 7. Frontend Views Verification ---\n";

$loginViewContent = file_get_contents(ROOT_PATH . '/resources/views/customer/auth/login.php');
assertTest("login.php contains 'Continue with Google' button", str_contains($loginViewContent, 'Continue with Google'));
assertTest("login.php contains 'Continue with Facebook' button", str_contains($loginViewContent, 'Continue with Facebook'));
assertTest("login.php links to /auth/google?mode=login", str_contains($loginViewContent, '/auth/google?mode=login'));
assertTest("login.php links to /auth/facebook?mode=login", str_contains($loginViewContent, '/auth/facebook?mode=login'));
assertTest("login.php contains email divider", str_contains($loginViewContent, 'auth-divider'));

$registerViewContent = file_get_contents(ROOT_PATH . '/resources/views/customer/auth/register.php');
assertTest("register.php contains 'Sign up with Google' button", str_contains($registerViewContent, 'Sign up with Google'));
assertTest("register.php contains 'Sign up with Facebook' button", str_contains($registerViewContent, 'Sign up with Facebook'));
assertTest("register.php links to /auth/google?mode=register", str_contains($registerViewContent, '/auth/google?mode=register'));
assertTest("register.php links to /auth/facebook?mode=register", str_contains($registerViewContent, '/auth/facebook?mode=register'));
assertTest("register.php contains email divider", str_contains($registerViewContent, 'auth-divider'));

// -------------------------------------------------------------------------
// 8. Admin Settings Decoupling & Environment Config Verification
// -------------------------------------------------------------------------
echo "\n--- 8. Admin Settings Decoupling & Environment Config Verification ---\n";

$adminSettingsContent = file_get_contents(ROOT_PATH . '/resources/views/admin/settings/index.php');
assertTest("admin settings does NOT contain Google Client ID field (decoupled)", !str_contains($adminSettingsContent, 'google_client_id'));
assertTest("admin settings does NOT contain Google Client Secret field (decoupled)", !str_contains($adminSettingsContent, 'google_client_secret'));
assertTest("admin settings does NOT contain Facebook App ID field (decoupled)", !str_contains($adminSettingsContent, 'facebook_client_id'));
assertTest("admin settings does NOT contain Facebook App Secret field (decoupled)", !str_contains($adminSettingsContent, 'facebook_client_secret'));
assertTest("services config defines Google OAuth provider", is_array(config('services.google')) && isset(config('services.google')['redirect_uri']));
assertTest("services config defines Facebook OAuth provider", is_array(config('services.facebook')) && isset(config('services.facebook')['redirect_uri']));

// Cleanup test users
try {
    if (!empty($createdUser)) {
        $db->exec("DELETE FROM users WHERE id = " . (int)$createdUser->id);
    }
    if (!empty($updatedUser)) {
        $db->exec("DELETE FROM users WHERE id = " . (int)$updatedUser->id);
    }
    if (!empty($bannedUser)) {
        $db->exec("DELETE FROM users WHERE id = " . (int)$bannedUser->id);
    }
} catch (\Throwable $e) {}

echo "\n====================================================================\n";
echo " Test Summary: {$passed} Passed, {$failed} Failed\n";
echo "====================================================================\n";

exit($failed > 0 ? 1 : 0);
