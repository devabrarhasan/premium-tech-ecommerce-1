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
    if (strncmp($prefix, $class, strlen($prefix)) === 0) {
        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

\App\Core\Session::start();

echo "========================================\n";
echo " VERIFYING AUTH VIEWS REDESIGN         \n";
echo "========================================\n\n";

$passCount = 0;

function checkFile(string $filePath, array $expectedTerms): void {
    global $passCount;
    if (!file_exists($filePath)) {
        echo "[FAIL] File not found: $filePath\n";
        return;
    }
    ob_start();
    require $filePath;
    $content = ob_get_clean();

    $allPassed = true;
    foreach ($expectedTerms as $term) {
        if (!str_contains($content, $term)) {
            echo "[FAIL] Missing '$term' in " . basename($filePath) . "\n";
            $allPassed = false;
        }
    }
    if ($allPassed) {
        echo "[PASS] " . basename($filePath) . " contains all " . count($expectedTerms) . " required elements.\n";
        $passCount++;
    }
}

// 1. Login View
checkFile(__DIR__ . '/../resources/views/customer/auth/login.php', [
    'action="/login"',
    'name="email"',
    'name="password"',
    'name="remember"',
    'togglePasswordVisibility',
    'auth-brand-badge',
    'SECURE MEMBER ACCESS',
    '256-Bit SSL',
    'Escrow Secured',
    'Official Warranty'
]);

// 2. Register View
checkFile(__DIR__ . '/../resources/views/customer/auth/register.php', [
    'action="/register"',
    'name="name"',
    'name="email"',
    'name="phone"',
    'name="password"',
    'name="password_confirmation"',
    'togglePasswordVisibility',
    'NEW MEMBER REGISTRATION',
    '256-Bit SSL',
    'Escrow Secured',
    'Official Warranty'
]);

// 3. Forgot Password View
checkFile(__DIR__ . '/../resources/views/customer/auth/forgot_password.php', [
    'action="/forgot-password"',
    'name="email"',
    'ACCOUNT RECOVERY',
    'Send Reset Instructions'
]);

// 4. Reset Password View
checkFile(__DIR__ . '/../resources/views/customer/auth/reset_password.php', [
    'action="/reset-password"',
    'name="password"',
    'name="password_confirmation"',
    'CREATE CREDENTIALS',
    'Save New Password'
]);

echo "\n========================================\n";
echo " RESULT: $passCount / 4 VIEWS VERIFIED \n";
echo "========================================\n";
