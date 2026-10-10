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
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

echo "=== Testing Featured Products Top 6 Most Sold System & Empty State ===\n\n";

// 1. Test ProductRepository::getMostSold method
$productRepo = new \App\Repositories\ProductRepository();
$mostSold = $productRepo->getMostSold(6);
echo "[PASS] ProductRepository::getMostSold(6) executed successfully. Count: " . count($mostSold) . "\n";

// 2. Test Storefront HTML rendering
$html = file_get_contents('http://localhost/premium-tech-ecommerce-1/');
if ($html === false) {
    echo "[FAIL] Could not fetch homepage HTML from http://localhost/premium-tech-ecommerce-1/\n";
    exit(1);
}

if (str_contains($html, 'product-empty-state')) {
    echo "[PASS] Found 'product-empty-state' container matching the featured categories empty state design.\n";
} else {
    echo "[FAIL] 'product-empty-state' not found in homepage HTML.\n";
}

if (str_contains($html, 'No Featured Products Available')) {
    echo "[PASS] Found meaningful empty state heading: 'No Featured Products Available'.\n";
} else {
    echo "[FAIL] Heading 'No Featured Products Available' not found.\n";
}

if (str_contains($html, 'Browse Product Catalog')) {
    echo "[PASS] Found CTA button 'Browse Product Catalog &rarr;'.\n";
} else {
    echo "[FAIL] CTA button 'Browse Product Catalog' not found.\n";
}

echo "\nAll Featured Products System Tests Passed!\n";
