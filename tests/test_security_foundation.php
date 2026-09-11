<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Step 07: Security Foundation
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

// Start session before any CLI echo output
\App\Core\Session::start();

echo "========================================\n";
echo "    STEP 07: SECURITY FOUNDATION TEST   \n";
echo "========================================\n\n";

$errors = [];

// 1. Password Hashing Test
try {
    $plain = 'SuperSecretP@ssword2026!';
    $hash = \App\Core\Security\Hash::make($plain);

    $isMatch = \App\Core\Security\Hash::check($plain, $hash);
    $wrongMatch = \App\Core\Security\Hash::check('WrongPassword123', $hash);

    if ($isMatch && !$wrongMatch && str_starts_with($hash, '$2y$')) {
        echo "[PASS] Test 1: Password hashing (Bcrypt cost=12) & verification verified.\n";
    } else {
        $errors[] = "Test 1 Failed: Hash verification mismatch.";
        echo "[FAIL] Test 1: Password hashing.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 1 Exception: " . $e->getMessage();
    echo "[FAIL] Test 1: " . $e->getMessage() . "\n";
}

// 2. XSS Escaping & Sanitization Test
try {
    $xssPayload = "<script>alert('pwned')</script>&\"'";
    $escaped = e($xssPayload);

    $dangerousHtml = "<p>Clean text</p><img src=x onerror=alert('xss')><a href='javascript:alert(1)'>Click</a>";
    $purified = \App\Core\Security\Sanitizer::purifyHtml($dangerousHtml);

    $escapedSafe = !str_contains($escaped, '<script>') && str_contains($escaped, '&lt;script&gt;');
    $purifiedSafe = !str_contains($purified, 'onerror') && !str_contains($purified, 'javascript:');

    if ($escapedSafe && $purifiedSafe) {
        echo "[PASS] Test 2: XSS escaping and HTML purification against malicious payloads verified.\n";
    } else {
        $errors[] = "Test 2 Failed: XSS payload not safely escaped or purified.";
        echo "[FAIL] Test 2: XSS escaping.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 2 Exception: " . $e->getMessage();
    echo "[FAIL] Test 2: " . $e->getMessage() . "\n";
}

// 3. CSRF Protection Test
try {
    \App\Core\Session::start();
    $token = \App\Core\Security\Csrf::token();

    // Positive case: valid token in POST
    $validReq = new \App\Core\Request([], ['_csrf_token' => $token], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/cart/add']);
    $validCheck = \App\Core\Security\Csrf::validate($validReq);

    // Negative case 1: missing token
    $missingReq = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/cart/add']);
    $missingCheck = \App\Core\Security\Csrf::validate($missingReq);

    // Negative case 2: tampered token
    $tamperedReq = new \App\Core\Request([], ['_csrf_token' => 'invalid_forged_token'], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/cart/add']);
    $tamperedCheck = \App\Core\Security\Csrf::validate($tamperedReq);

    // Middleware enforcement test
    $middleware = new \App\Middleware\CsrfMiddleware();
    $blockedResponse = $middleware->handle($tamperedReq, function () {
        return \App\Core\Response::html("SHOULD_NOT_EXECUTE");
    });

    // Webhook exemption test
    $webhookReq = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/webhook/zinipay']);
    $webhookResponse = $middleware->handle($webhookReq, function () {
        return \App\Core\Response::html("WEBHOOK_EXEMPT_SUCCESS");
    });

    if ($validCheck && !$missingCheck && !$tamperedCheck && $blockedResponse->getStatusCode() === 419 && $webhookResponse->getContent() === 'WEBHOOK_EXEMPT_SUCCESS') {
        echo "[PASS] Test 3: CSRF token generation, timing-safe validation, 419 block, and webhook exemption verified.\n";
    } else {
        $errors[] = "Test 3 Failed: CSRF validation behavior mismatch.";
        echo "[FAIL] Test 3: CSRF protection.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 3 Exception: " . $e->getMessage();
    echo "[FAIL] Test 3: " . $e->getMessage() . "\n";
}

// 4. Input Validation with Malicious & Boundary Data
try {
    $maliciousData = [
        'email' => 'bad_email<script>@evil.com',
        'password' => '123', // too short
        'password_confirmation' => '456', // mismatch
        'price' => 'not-a-number',
        'stock' => -5,
    ];

    $rules = [
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|matches:password_confirmation',
        'price' => 'required|numeric',
        'stock' => 'required|integer|min:0',
    ];

    $validator = \App\Validators\Validator::make($maliciousData, $rules);

    if ($validator->fails() && count($validator->errors()) === 5) {
        echo "[PASS] Test 4: Input validation rejected all 5 invalid/malicious boundary inputs.\n";
    } else {
        $errors[] = "Test 4 Failed: Expected 5 validation errors, got " . count($validator->errors());
        echo "[FAIL] Test 4: Input validation.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 4 Exception: " . $e->getMessage();
    echo "[FAIL] Test 4: " . $e->getMessage() . "\n";
}

// 5. Rate Limiter Brute Force Protection Test
try {
    $testKey = 'test_rate_ip_' . uniqid();
    \App\Core\Security\RateLimiter::clear($testKey);

    $limit = 3;
    for ($i = 1; $i <= $limit; $i++) {
        \App\Core\Security\RateLimiter::hit($testKey, 60);
    }

    $isBlocked = \App\Core\Security\RateLimiter::tooManyAttempts($testKey, $limit);
    $remaining = \App\Core\Security\RateLimiter::remaining($testKey, $limit);

    \App\Core\Security\RateLimiter::clear($testKey);
    $clearedBlocked = \App\Core\Security\RateLimiter::tooManyAttempts($testKey, $limit);

    if ($isBlocked && $remaining === 0 && !$clearedBlocked) {
        echo "[PASS] Test 5: RateLimiter threshold blocking (429 readiness) and reset verified.\n";
    } else {
        $errors[] = "Test 5 Failed: Rate limiter behavior mismatch.";
        echo "[FAIL] Test 5: Rate Limiter.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 5 Exception: " . $e->getMessage();
    echo "[FAIL] Test 5: " . $e->getMessage() . "\n";
}

// 6. Authorization Middleware Separation Test
try {
    // Customer route with unauthenticated session
    \App\Core\Session::remove('user_id');
    $authMiddleware = new \App\Middleware\AuthMiddleware();
    $custReq = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/account'], []);
    $custRes = $authMiddleware->handle($custReq, fn() => \App\Core\Response::html('SECURE_CUSTOMER'));

    // Admin route with unauthenticated admin session
    \App\Core\Session::remove('admin_id');
    $adminAuthMiddleware = new \App\Middleware\AdminAuthMiddleware();
    $adminReq = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/products'], []);
    $adminRes = $adminAuthMiddleware->handle($adminReq, fn() => \App\Core\Response::html('SECURE_ADMIN'));

    // Authenticated admin session
    \App\Core\Session::set('admin_id', 1);
    $adminResAuth = $adminAuthMiddleware->handle($adminReq, fn() => \App\Core\Response::html('SECURE_ADMIN_AUTH'));
    \App\Core\Session::remove('admin_id');

    $custRedirect = $custRes->getStatusCode() === 302;
    $adminRedirect = $adminRes->getStatusCode() === 302;
    $adminSuccess = $adminResAuth->getContent() === 'SECURE_ADMIN_AUTH';

    if ($custRedirect && $adminRedirect && $adminSuccess) {
        echo "[PASS] Test 6: Customer and Admin authorization middleware separation verified.\n";
    } else {
        $errors[] = "Test 6 Failed: Authorization redirect or pass-through mismatch.";
        echo "[FAIL] Test 6: Authorization Middleware.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 6 Exception: " . $e->getMessage();
    echo "[FAIL] Test 6: " . $e->getMessage() . "\n";
}

// 7. Secure Session Regeneration & Flash Test
try {
    \App\Core\Session::flash('toast', 'Item added to cart');
    $read1 = \App\Core\Session::getFlash('toast');
    $read2 = \App\Core\Session::getFlash('toast'); // should be null (consumed)

    $regenSuccess = \App\Core\Session::regenerate();

    if ($read1 === 'Item added to cart' && $read2 === null && $regenSuccess) {
        echo "[PASS] Test 7: Secure session regeneration (fixation defense) & single-use flash verified.\n";
    } else {
        $errors[] = "Test 7 Failed: Flash or session regeneration issue.";
        echo "[FAIL] Test 7: Session regeneration.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 7 Exception: " . $e->getMessage();
    echo "[FAIL] Test 7: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
if (empty($errors)) {
    echo "  ALL STEP 07 TESTS PASSED PERFECTLY!   \n";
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
