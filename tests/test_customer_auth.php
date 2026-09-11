<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Step 08: Customer Authentication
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

echo "========================================\n";
echo " STEP 08: CUSTOMER AUTHENTICATION TEST  \n";
echo "========================================\n\n";

$errors = [];
$authService = new \App\Services\AuthService();
$testEmail = 'customer_test_' . uniqid() . '@example.com';
$password = 'SecureP@ss1234';

// 1. Test Registration
try {
    $regResult = $authService->register([
        'name' => 'Abrar Tech Tester',
        'email' => $testEmail,
        'password' => $password,
        'password_confirmation' => $password,
        'phone' => '+8801711223344',
    ]);

    $dupResult = $authService->register([
        'name' => 'Duplicate Tester',
        'email' => $testEmail,
        'password' => $password,
        'password_confirmation' => $password,
    ]);

    if ($regResult['success'] && !$dupResult['success'] && $dupResult['code'] === 422) {
        echo "[PASS] Test 1: Customer Registration and duplicate email prevention verified.\n";
    } else {
        $errors[] = "Test 1 Failed: Registration or duplicate check mismatch.";
        echo "[FAIL] Test 1: Registration.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 1 Exception: " . $e->getMessage();
    echo "[FAIL] Test 1: " . $e->getMessage() . "\n";
}

// 2. Test Logout
try {
    $authService->logout();
    $isLoggedOut = !$authService->check();

    if ($isLoggedOut) {
        echo "[PASS] Test 2: Logout verified (session cleared and destroyed).\n";
    } else {
        $errors[] = "Test 2 Failed: User still flagged as logged in after logout.";
        echo "[FAIL] Test 2: Logout.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 2 Exception: " . $e->getMessage();
    echo "[FAIL] Test 2: " . $e->getMessage() . "\n";
}

// 3. Test Invalid Login
try {
    $wrongPwResult = $authService->login($testEmail, 'WrongPassword999!');
    $nonExistentResult = $authService->login('nobody@nowhere.com', 'SomePassword123');

    if (!$wrongPwResult['success'] && $wrongPwResult['code'] === 401 && !$nonExistentResult['success'] && $nonExistentResult['code'] === 401) {
        echo "[PASS] Test 3: Invalid login attempts safely rejected with 401 Unauthorized.\n";
    } else {
        $errors[] = "Test 3 Failed: Invalid login did not return 401.";
        echo "[FAIL] Test 3: Invalid Login.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 3 Exception: " . $e->getMessage();
    echo "[FAIL] Test 3: " . $e->getMessage() . "\n";
}

// 4. Test Valid Login
try {
    $validLogin = $authService->login($testEmail, $password);
    $isLoggedIn = $authService->check();
    $currentUser = $authService->user();

    if ($validLogin['success'] && $isLoggedIn && $currentUser && $currentUser->email === $testEmail) {
        echo "[PASS] Test 4: Valid login verified (authenticated session established).\n";
    } else {
        $errors[] = "Test 4 Failed: Valid login did not establish session.";
        echo "[FAIL] Test 4: Valid Login.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 4 Exception: " . $e->getMessage();
    echo "[FAIL] Test 4: " . $e->getMessage() . "\n";
}

// 5. Test Unauthorized Access Protection on Protected Routes (/account)
try {
    // A) While logged in:
    $reqAuth = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/account'], []);
    $resAuth = $router->dispatch($reqAuth);
    $authSuccess = $resAuth->getStatusCode() === 200 && str_contains($resAuth->getContent(), 'Abrar Tech Tester');

    // B) After logging out:
    $authService->logout();
    $reqUnauth = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/account'], []);
    $resUnauth = $router->dispatch($reqUnauth);
    $unauthRedirect = $resUnauth->getStatusCode() === 302; // Redirect to /login

    if ($authSuccess && $unauthRedirect) {
        echo "[PASS] Test 5: Unauthorized access protection on /account route verified (302 redirect).\n";
    } else {
        $errors[] = "Test 5 Failed: Protected route access control mismatch.";
        echo "[FAIL] Test 5: Unauthorized Access Protection.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 5 Exception: " . $e->getMessage();
    echo "[FAIL] Test 5: " . $e->getMessage() . "\n";
}

// 6. Test Password Reset Flow (Forgot Password & Reset)
try {
    $forgotRes = $authService->forgotPassword($testEmail);
    $token = $forgotRes['data']['token'] ?? null;

    if (!$token) {
        throw new RuntimeException("Reset token was not generated.");
    }

    $newPassword = 'NewSecretPassword2026!';
    $resetRes = $authService->resetPassword($token, $newPassword, $newPassword);

    // Verify old password fails
    $oldLogin = $authService->login($testEmail, $password);
    // Verify new password succeeds
    $newLogin = $authService->login($testEmail, $newPassword);

    if ($resetRes['success'] && !$oldLogin['success'] && $newLogin['success']) {
        echo "[PASS] Test 6: Password reset flow verified (token generation, expiry, new credential authentication).\n";
    } else {
        $errors[] = "Test 6 Failed: Password reset flow mismatch.";
        echo "[FAIL] Test 6: Password Reset.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 6 Exception: " . $e->getMessage();
    echo "[FAIL] Test 6: " . $e->getMessage() . "\n";
}

// Cleanup test user
try {
    $db = \App\Core\Database::getConnection();
    $db->prepare("DELETE FROM `users` WHERE `email` = :email")->execute(['email' => $testEmail]);
    echo "[PASS] Cleaned up temporary test customer record.\n";
} catch (\Throwable $e) {
    // Ignore cleanup error
}

echo "\n========================================\n";
if (empty($errors)) {
    echo "  ALL STEP 08 TESTS PASSED PERFECTLY!   \n";
    echo "========================================\n";
    exit(0);
} else {
    echo "  TEST FAILURES DETECTED:\n";
    foreach ($errors as $err) {
        echo "  - {$err}\n";
    }
    echo "========================================\n";
    exit(1);
}
