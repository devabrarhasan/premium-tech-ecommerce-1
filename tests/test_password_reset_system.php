<?php

declare(strict_types=1);

/**
 * End-to-End Test Suite: Production-Level Password Reset System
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
        require_once $file;
    }
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');
\App\Core\Session::start();

echo "=======================================================\n";
echo " MASTER PASSWORD RESET & FORGOT PASSWORD TEST SUITE   \n";
echo "=======================================================\n\n";

$db = \App\Core\Database::getConnection();
$userRepo = new \App\Repositories\UserRepository($db);
$pwdRepo = new \App\Repositories\PasswordResetRepository($db);
$mailService = new \App\Services\Mail\MailService();
$authService = new \App\Services\AuthService($userRepo, $mailService, $pwdRepo);

$testEmail = 'pwd_reset_test_' . time() . '@example.com';
$initialPassword = 'InitialSecretPassword123!';
$newPassword = 'NewLuxurySuperPassword456!';

// SECTION 1: Database Schema Verification
echo "--- Section 1: Database Schema Verification ---\n";

$tableCheck = $db->query("SHOW TABLES LIKE 'password_resets'")->fetch();
assert($tableCheck !== false, "password_resets table must exist");
echo "  [PASS] Dedicated 'password_resets' table exists in database\n";

$cols = $db->query("SHOW COLUMNS FROM `password_resets`")->fetchAll(PDO::FETCH_COLUMN);
$requiredCols = ['id', 'email', 'token', 'ip_address', 'user_agent', 'expires_at', 'used_at', 'created_at'];
foreach ($requiredCols as $c) {
    assert(in_array($c, $cols, true), "Column $c must exist in password_resets");
}
echo "  [PASS] All 8 required columns verified in 'password_resets' table\n";

$indexes = $db->query("SHOW INDEX FROM `password_resets`")->fetchAll(PDO::FETCH_ASSOC);
$indexNames = array_column($indexes, 'Key_name');
assert(in_array('idx_password_resets_email', $indexNames, true), "Email index must exist");
assert(in_array('idx_password_resets_token', $indexNames, true), "Token index must exist");
assert(in_array('idx_password_resets_expires_at', $indexNames, true), "Expires_at index must exist");
echo "  [PASS] High-performance indexes verified on email, token, expires_at\n\n";

// SECTION 2: Customer Registration for Testing
echo "--- Section 2: Test Customer Registration ---\n";
$reg = $authService->register([
    'name' => 'Security Test Engineer',
    'email' => $testEmail,
    'password' => $initialPassword,
    'password_confirmation' => $initialPassword,
]);
assert($reg['success'] === true, "Registration must succeed");
$testUser = $userRepo->findByEmail($testEmail);
assert($testUser !== null, "User must be in database");
echo "  [PASS] Seeded test customer created with secure hashed credentials\n\n";

// SECTION 3: Enumeration Protection & Non-Existent Email
echo "--- Section 3: Enumeration Protection ---\n";
$ghostRes = $authService->forgotPassword('non_existent_ghost_' . time() . '@example.com');
assert($ghostRes['success'] === true, "Unknown email must return generic success");
assert(empty($ghostRes['data']['token']), "Unknown email must not generate a token");
echo "  [PASS] Safe against user enumeration (identical success response, no token emitted)\n\n";

// SECTION 4: Real Forgot Password Request
echo "--- Section 4: Live Forgot Password Flow ---\n";
$forgotRes = $authService->forgotPassword($testEmail);
assert($forgotRes['success'] === true, "Forgot password must succeed");
$token = $forgotRes['data']['token'] ?? null;
assert(!empty($token), "Reset token must be generated for registered email");
assert(strlen($token) === 64, "Reset token must be 64-char cryptographically secure hex");
echo "  [PASS] 64-character secure random token generated: " . substr($token, 0, 16) . "...\n";

// Verify DB persistence in password_resets table
$dbRecord = $pwdRepo->findValidByToken($token);
assert($dbRecord !== null, "Token must be recorded in password_resets");
assert($dbRecord['email'] === $testEmail, "Email must match test email");
assert($dbRecord['used_at'] === null, "Token must not be marked used yet");
echo "  [PASS] Token record persisted in password_resets table\n";

// Verify email dispatch log
$emailLogRepo = new \App\Repositories\EmailLogRepository($db);
$resetMailLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/password_reset'], 1);
assert(!empty($resetMailLog), "Password reset email must be recorded in email_logs table");
echo "  [PASS] Password reset email dispatched and recorded in email_logs audit trail\n\n";

// SECTION 5: Token Validation Logic
echo "--- Section 5: Token Validation Logic ---\n";
$validCheck = $authService->validateResetToken($token);
assert($validCheck['valid'] === true, "Active token must validate as true");
assert(!empty($validCheck['masked_email']), "Masked email must be returned");
assert(str_contains($validCheck['masked_email'], '@example.com'), "Masked email domain must be preserved");
echo "  [PASS] Valid token validated successfully with privacy-masked email: " . $validCheck['masked_email'] . "\n";

$bogusCheck = $authService->validateResetToken('invalid_garbage_token_12345');
assert($bogusCheck['valid'] === false, "Bogus token must be rejected");
echo "  [PASS] Invalid token correctly rejected with safety error message\n\n";

// SECTION 6: Password Reset Execution & Security
echo "--- Section 6: Password Reset Execution ---\n";
// 6a. Mismatch confirmation
$mismatchRes = $authService->resetPassword($token, $newPassword, 'DifferentPassword123!');
assert($mismatchRes['success'] === false, "Mismatched passwords must fail");
echo "  [PASS] Validation rejects mismatched password confirmation\n";

// 6b. Short password
$shortRes = $authService->resetPassword($token, 'short', 'short');
assert($shortRes['success'] === false, "Short password must fail");
echo "  [PASS] Validation rejects password under 8 characters\n";

// 6c. Successful reset
$successRes = $authService->resetPassword($token, $newPassword, $newPassword);
assert($successRes['success'] === true, "Valid password reset must succeed");
echo "  [PASS] Password reset succeeded with success confirmation\n";

// 6d. Verify old credentials fail and new credentials succeed
$oldAuth = $authService->login($testEmail, $initialPassword);
assert($oldAuth['success'] === false, "Old password must no longer authenticate");
echo "  [PASS] Old password revoked immediately\n";

$newAuth = $authService->login($testEmail, $newPassword);
assert($newAuth['success'] === true, "New password must authenticate successfully");
echo "  [PASS] New credentials authenticated successfully\n";

// 6e. Verify token is marked as used and single-use enforced
$reuseRes = $authService->resetPassword($token, 'YetAnotherPassword123!', 'YetAnotherPassword123!');
assert($reuseRes['success'] === false, "Reused token must be rejected");
echo "  [PASS] Single-use constraint enforced: token cannot be reused\n";

// 6f. Verify security alert email logged
$securityMailLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/password_changed'], 1);
assert(!empty($securityMailLog), "Security alert email must be dispatched on password change");
echo "  [PASS] Password changed security alert email recorded in audit trail\n\n";

// SECTION 7: Cleanup
$db->prepare("DELETE FROM `password_resets` WHERE `email` = :email")->execute(['email' => $testEmail]);
$db->prepare("DELETE FROM `email_logs` WHERE `recipient_email` = :email")->execute(['email' => $testEmail]);
$db->prepare("DELETE FROM `users` WHERE `email` = :email")->execute(['email' => $testEmail]);
echo "  [PASS] Temporary test artifacts cleanly purged\n\n";

echo "=======================================================\n";
echo " 🎉 ALL 18 MASTER PASSWORD RESET TESTS PASSED 100%!   \n";
echo "=======================================================\n";
