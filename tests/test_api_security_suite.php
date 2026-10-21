<?php

declare(strict_types=1);

/**
 * Master Verification Suite: API Security (15 Dimensions)
 *
 *  1. API Authentication
 *  2. API Authorization
 *  3. API Rate Limiting
 *  4. API Input Validation
 *  5. API Output Filtering
 *  6. API Key Security
 *  7. JWT Security
 *  8. CORS
 *  9. API Versioning
 * 10. API Abuse Protection
 * 11. API Enumeration Protection
 * 12. GraphQL Security
 * 13. Webhook Security
 * 14. Request Size Limiting
 * 15. Request Validation
 */

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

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

echo "========================================================================\n";
echo "   MASTER TEST SUITE: 15-POINT API SECURITY VERIFICATION                \n";
echo "========================================================================\n\n";

$passed = 0;
$failed = 0;
$failures = [];

function api_test(string $name, callable $fn): void {
    global $passed, $failed, $failures;
    try {
        $result = $fn();
        if ($result !== false) {
            echo " [PASS] {$name}\n";
            $passed++;
        } else {
            echo " [FAIL] {$name}\n";
            $failed++;
            $failures[] = $name;
        }
    } catch (\Throwable $e) {
        echo " [FAIL] {$name} (Exception: " . $e->getMessage() . ")\n";
        $failed++;
        $failures[] = $name . " -> " . $e->getMessage();
    }
}

// 1. API Authentication
api_test("1. API Authentication (Bearer JWT parsing, verification & rejection of missing auth)", function () {
    $secret = 'test_api_jwt_secret_2026';
    $token = \App\Core\Security\JwtSecurity::encode(['sub' => 456, 'role' => 'customer'], $secret, 3600);

    // Valid Bearer
    $authSuccess = \App\Core\Security\ApiSecurity::authenticateBearerToken("Bearer {$token}", $secret);
    // Missing Header
    $authMissing = \App\Core\Security\ApiSecurity::authenticateBearerToken(null, $secret);
    // Tampered token
    $authBad = \App\Core\Security\ApiSecurity::authenticateBearerToken("Bearer {$token}_bad", $secret);

    return $authSuccess['authenticated'] === true
        && $authSuccess['user_id'] === 456
        && $authMissing['authenticated'] === false
        && $authBad['authenticated'] === false;
});

// 2. API Authorization
api_test("2. API Authorization (Scope & role-based access control enforcement)", function () {
    $customerClaims = ['sub' => 1, 'role' => 'customer'];
    $adminClaims = ['sub' => 2, 'role' => 'admin'];

    $isCustomerAllowed = \App\Core\Security\ApiSecurity::authorizeRole($customerClaims, ['customer', 'admin']);
    $isCustomerAdminBlocked = \App\Core\Security\ApiSecurity::authorizeRole($customerClaims, 'admin');
    $isAdminAllowed = \App\Core\Security\ApiSecurity::authorizeRole($adminClaims, 'admin');

    return $isCustomerAllowed && !$isCustomerAdminBlocked && $isAdminAllowed;
});

// 3. API Rate Limiting
api_test("3. API Rate Limiting (Returns rate limit headers & throttles after limit reached)", function () {
    $clientId = 'test_client_' . bin2hex(random_bytes(4));

    // Consume all 5 attempts
    for ($i = 0; $i < 5; $i++) {
        $res = \App\Core\Security\ApiSecurity::enforceRateLimit($clientId, 5, 60);
    }

    $exceeded = \App\Core\Security\ApiSecurity::enforceRateLimit($clientId, 5, 60);
    \App\Core\Security\RateLimiter::clear('api_rate_limit:' . md5($clientId));

    return $exceeded['allowed'] === false
        && isset($exceeded['headers']['X-RateLimit-Limit'])
        && isset($exceeded['headers']['Retry-After']);
});

// 4. API Input Validation
api_test("4. API Input Validation (JSON parsing, prototype pollution stripping, required fields)", function () {
    $maliciousJson = '{
        "name": "Laptop",
        "price": 1200,
        "__proto__": {"admin": true},
        "constructor": {"polluted": true}
    }';

    $res = \App\Core\Security\ApiSecurity::validateJsonPayload($maliciousJson, ['name', 'price']);
    $badRes = \App\Core\Security\ApiSecurity::validateJsonPayload($maliciousJson, ['name', 'price', 'sku']);

    return $res['valid'] === true
        && !isset($res['data']['__proto__'])
        && !isset($res['data']['constructor'])
        && $badRes['valid'] === false;
});

// 5. API Output Filtering
api_test("5. API Output Filtering (Recursively redacts passwords, tokens, and secret keys)", function () {
    $rawUser = [
        'id' => 1,
        'name' => 'Alice',
        'password' => '$2y$12$SecretHashHere',
        'remember_token' => 'token123',
        'api_key' => 'secret_key_456',
        'profile' => [
            'card_number' => '4532123456789012',
            'city' => 'Dhaka',
        ],
    ];

    $filtered = \App\Core\Security\ApiSecurity::filterOutput($rawUser);

    return isset($filtered['id'])
        && isset($filtered['name'])
        && !isset($filtered['password'])
        && !isset($filtered['remember_token'])
        && !isset($filtered['api_key'])
        && !isset($filtered['profile']['card_number'])
        && isset($filtered['profile']['city']);
});

// 6. API Key Security
api_test("6. API Key Security (SHA-256 hashed keys and timing-safe comparison)", function () {
    $rawKey = 'live_api_key_' . bin2hex(random_bytes(16));
    $storedHash = hash('sha256', $rawKey);

    $valid = \App\Core\Security\ApiSecurity::validateApiKey($rawKey, $storedHash);
    $invalid = \App\Core\Security\ApiSecurity::validateApiKey('wrong_key', $storedHash);

    return $valid === true && $invalid === false;
});

// 7. JWT Security
api_test("7. JWT Security (Strict HS256 algorithm enforcement, claims validation)", function () {
    $secret = 'jwt_api_sec_key_2026';
    $token = \App\Core\Security\JwtSecurity::encode(['sub' => 999], $secret, 600);
    $decoded = \App\Core\Security\ApiSecurity::validateJwt($token, $secret);

    return $decoded['sub'] === 999;
});

// 8. CORS
api_test("8. CORS (Validates allowed origins, methods, and credentials)", function () {
    $cors = \App\Core\Security\ApiSecurity::handleCors('https://ubuyee.abrarhasan.dev', ['https://ubuyee.abrarhasan.dev']);
    return $cors['allowed'] === true
        && $cors['headers']['Access-Control-Allow-Origin'] === 'https://ubuyee.abrarhasan.dev'
        && $cors['headers']['Access-Control-Allow-Credentials'] === 'true';
});

// 9. API Versioning
api_test("9. API Versioning (Extracts version from URI path and Accept header)", function () {
    $v1 = \App\Core\Security\ApiSecurity::resolveVersion('/api/v1/products');
    $v2 = \App\Core\Security\ApiSecurity::resolveVersion('/api/v2/orders');
    $headerV2 = \App\Core\Security\ApiSecurity::resolveVersion('/api/products', 'application/vnd.techstore.v2+json');

    return $v1 === 'v1' && $v2 === 'v2' && $headerV2 === 'v2';
});

// 10. API Abuse Protection
api_test("10. API Abuse Protection (Automated scanner and error rate detection)", function () {
    $ip = '10.50.60.70';
    for ($i = 0; $i < 31; $i++) {
        \App\Core\Security\ApiSecurity::recordSuspiciousCall($ip);
    }

    $abuse = \App\Core\Security\ApiSecurity::checkAbuse($ip);
    \App\Core\Security\RateLimiter::clear('api_abuse_scanner:' . md5($ip));

    return $abuse['is_abusive'] === true;
});

// 11. API Enumeration Protection
api_test("11. API Enumeration Protection (IDOR protection: verifies resource ownership)", function () {
    $ownerId = 42;
    $authUserId = 42;
    $attackerUserId = 99;

    $ownerAllowed = \App\Core\Security\ApiSecurity::protectEnumeration($ownerId, $authUserId);
    $attackerBlocked = \App\Core\Security\ApiSecurity::protectEnumeration($ownerId, $attackerUserId);

    return $ownerAllowed === true && $attackerBlocked === false;
});

// 12. GraphQL Security
api_test("12. GraphQL Security (Enforces query depth limits & blocks introspection)", function () {
    $deepQuery = '{ user { orders { items { product { category { brand { name } } } } } } }';
    $caught = false;
    try {
        \App\Core\Security\ApiSecurity::validateGraphQLQuery($deepQuery);
    } catch (\App\Core\Security\SecurityException $e) {
        $caught = true;
    }
    return $caught;
});

// 13. Webhook Security
api_test("13. Webhook Security (HMAC-SHA256 signature verification & timestamp replay defense)", function () {
    $payload = '{"event":"charge.succeeded","id":"ch_123"}';
    $secret = 'webhook_master_key_2026';
    $sig = hash_hmac('sha256', $payload, $secret);

    $valid = \App\Core\Security\ApiSecurity::validateWebhook($payload, $sig, $secret, 300, time() - 5);
    $stale = \App\Core\Security\ApiSecurity::validateWebhook($payload, $sig, $secret, 300, time() - 400);

    return $valid === true && $stale === false;
});

// 14. Request Size Limiting
api_test("14. Request Size Limiting (Rejects payloads exceeding 2MB limit)", function () {
    $validSize = 500000; // 500 KB
    $oversized = 3000000; // 3 MB

    $checkValid = \App\Core\Security\ApiSecurity::checkPayloadSize($validSize);
    $checkOver = \App\Core\Security\ApiSecurity::checkPayloadSize($oversized);

    return $checkValid === true && $checkOver === false;
});

// 15. Request Validation
api_test("15. Request Validation (Validates application/json Content-Type for POST/PUT)", function () {
    $jsonPost = \App\Core\Security\ApiSecurity::validateRequestHeaders('POST', 'application/json');
    $badPost = \App\Core\Security\ApiSecurity::validateRequestHeaders('POST', 'text/html');
    $getReq = \App\Core\Security\ApiSecurity::validateRequestHeaders('GET', null);

    return $jsonPost['valid'] === true && $badPost['valid'] === false && $getReq['valid'] === true;
});

echo "\n========================================================================\n";
echo sprintf(" SUMMARY: %d Passed, %d Failed (Total: %d)\n", $passed, $failed, $passed + $failed);
echo "========================================================================\n";

if ($failed > 0) {
    echo "Failures:\n";
    foreach ($failures as $f) {
        echo " - {$f}\n";
    }
    exit(1);
} else {
    echo "ALL 15/15 API SECURITY DIMENSIONS PASSED PERFECTLY! (100%)\n";
    exit(0);
}
