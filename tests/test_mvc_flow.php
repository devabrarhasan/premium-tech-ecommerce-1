<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Step 02: Core MVC Architecture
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

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

$errors = [];

echo "========================================\n";
echo "  STEP 02: MVC ARCHITECTURE FLOW TEST   \n";
echo "========================================\n\n";

// TEST 1: Request -> Router -> Controller -> View (Home)
try {
    $reqHome = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/'], []);
    $resHome = $router->dispatch($reqHome);
    
    if ($resHome->getStatusCode() === 200 && str_contains($resHome->getContent(), 'Next-Gen Tech Commerce')) {
        echo "[PASS] Test 1: Home Page Route (GET /) resolved successfully.\n";
    } else {
        $errors[] = "Test 1 Failed: Status " . $resHome->getStatusCode();
        echo "[FAIL] Test 1: Home Page Route.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 1 Exception: " . $e->getMessage();
    echo "[FAIL] Test 1 Exception: " . $e->getMessage() . "\n";
}

// TEST 2: Request -> Router -> Middleware -> Controller -> Service -> Repository (HTML)
try {
    $reqMvc = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/test-mvc'], []);
    $resMvc = $router->dispatch($reqMvc);
    
    $content = $resMvc->getContent();
    $hasHeader = false;
    // Check if middleware executed
    $ref = new \ReflectionClass($resMvc);
    $prop = $ref->getProperty('headers');
    $prop->setAccessible(true);
    $headers = $prop->getValue($resMvc);
    $middlewareExecuted = isset($headers['X-MVC-Middleware-Executed']);

    $hasProducts = str_contains($content, 'ASUS ROG Zephyrus') && str_contains($content, 'MacBook Pro');

    if ($resMvc->getStatusCode() === 200 && $middlewareExecuted && $hasProducts) {
        echo "[PASS] Test 2: Target Flow (Request -> Router -> Middleware -> Controller -> Service -> Repository) verified.\n";
    } else {
        $errors[] = "Test 2 Failed: Status=" . $resMvc->getStatusCode() . ", Middleware=" . ($middlewareExecuted ? 'yes' : 'no') . ", Products=" . ($hasProducts ? 'yes' : 'no');
        echo "[FAIL] Test 2: Target Flow.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 2 Exception: " . $e->getMessage();
    echo "[FAIL] Test 2 Exception: " . $e->getMessage() . "\n";
}

// TEST 3: JSON response mode
try {
    $reqJson = new \App\Core\Request(['format' => 'json'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/test-mvc'], []);
    $resJson = $router->dispatch($reqJson);
    
    $jsonData = json_decode($resJson->getContent(), true);
    if ($resJson->getStatusCode() === 200 && isset($jsonData['flow']) && count($jsonData['result']['data']) === 2) {
        echo "[PASS] Test 3: JSON Response Mode verified.\n";
    } else {
        $errors[] = "Test 3 Failed.";
        echo "[FAIL] Test 3: JSON Response Mode.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 3 Exception: " . $e->getMessage();
    echo "[FAIL] Test 3 Exception: " . $e->getMessage() . "\n";
}

// TEST 4: 404 Route Not Found
try {
    $req404 = new \App\Core\Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/non-existent-page'], []);
    $res404 = $router->dispatch($req404);
    
    if ($res404->getStatusCode() === 404 && str_contains($res404->getContent(), '404')) {
        echo "[PASS] Test 4: 404 Not Found Handler verified.\n";
    } else {
        $errors[] = "Test 4 Failed: Expected 404, got " . $res404->getStatusCode();
        echo "[FAIL] Test 4: 404 Handler.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 4 Exception: " . $e->getMessage();
    echo "[FAIL] Test 4 Exception: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
if (empty($errors)) {
    echo "  ALL STEP 02 TESTS PASSED PERFECTLY!   \n";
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
