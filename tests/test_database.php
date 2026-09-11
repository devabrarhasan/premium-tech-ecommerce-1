<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Step 03: Database Infrastructure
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

echo "========================================\n";
echo " STEP 03: DATABASE INFRASTRUCTURE TEST  \n";
echo "========================================\n\n";

$errors = [];

// 1. Connection Test
try {
    $db = \App\Core\Database::getConnection();
    $version = $db->getAttribute(PDO::ATTR_SERVER_VERSION);
    echo "[PASS] Test 1: Connected to database server (Version: {$version}).\n";
} catch (\Throwable $e) {
    $errors[] = "Test 1 Failed: " . $e->getMessage();
    echo "[FAIL] Test 1: Connection failed.\n";
}

// 2. Migration Execution & Table Verification
try {
    $tables = \App\Core\Database::fetchAll("SHOW TABLES LIKE 'settings'");
    if (!empty($tables)) {
        echo "[PASS] Test 2: Table 'settings' created by migration exists.\n";
    } else {
        $errors[] = "Test 2 Failed: 'settings' table not found.";
        echo "[FAIL] Test 2: 'settings' table missing.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 2 Exception: " . $e->getMessage();
    echo "[FAIL] Test 2: " . $e->getMessage() . "\n";
}

// 3. Seeder Verification
try {
    $count = (int) \App\Core\Database::fetchColumn("SELECT COUNT(*) FROM `settings`");
    $storeName = \App\Core\Database::fetchColumn("SELECT `value` FROM `settings` WHERE `key` = 'store_name'");
    if ($count >= 5 && $storeName === 'TechStore') {
        echo "[PASS] Test 3: Seeder verified ({$count} settings rows seeded, store_name='{$storeName}').\n";
    } else {
        $errors[] = "Test 3 Failed: Unexpected seeder count ({$count}) or store name ({$storeName}).";
        echo "[FAIL] Test 3: Seeder data verification failed.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 3 Exception: " . $e->getMessage();
    echo "[FAIL] Test 3: " . $e->getMessage() . "\n";
}

// 4. Rollback & Re-migration Test (Idempotency)
try {
    $migrator = new \App\Core\Migrator();
    $rolledBack = $migrator->rollback();
    $tablesAfterRollback = \App\Core\Database::fetchAll("SHOW TABLES LIKE 'settings'");
    
    if (!empty($rolledBack) && empty($tablesAfterRollback)) {
        echo "[PASS] Test 4a: Rollback verified (table 'settings' dropped clean).\n";
    } else {
        $errors[] = "Test 4a Failed: Rollback did not clean up table.";
        echo "[FAIL] Test 4a: Rollback failed.\n";
    }

    // Re-migrate and re-seed to leave DB in ready state
    $migrated = $migrator->migrate();
    $runner = new \App\Core\SeedRunner();
    $runner->run();
    $tablesAfterRemigrate = \App\Core\Database::fetchAll("SHOW TABLES LIKE 'settings'");

    if (!empty($migrated) && !empty($tablesAfterRemigrate)) {
        echo "[PASS] Test 4b: Re-migration & Re-seed verified successfully.\n";
    } else {
        $errors[] = "Test 4b Failed: Re-migration failed.";
        echo "[FAIL] Test 4b: Re-migration failed.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Test 4 Exception: " . $e->getMessage();
    echo "[FAIL] Test 4: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
if (empty($errors)) {
    echo "  ALL STEP 03 TESTS PASSED PERFECTLY!   \n";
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
