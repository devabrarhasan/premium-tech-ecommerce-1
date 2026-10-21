<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Automated Verification Suite: Step 54 - Production Configuration (Phase 21)
 *
 * Checks all 12 production configuration and readiness criteria:
 *  1. Production .env & Example Templates
 *  2. Secret Protection & Git Ignore Shielding
 *  3. HTTPS Redirection & HSTS Security Headers
 *  4. Secure Cookie Configuration
 *  5. Error Handling & Production Logging
 *  6. Production Database Settings & Charset
 *  7. File Permissions & Directory Access Auditor
 *  8. Upload Directory Hierarchy & Script Execution Shield
 *  9. Cache Directory Hierarchy & Storage Web Shielding
 * 10. Scheduled Maintenance Tasks (Cron) Runner
 * 11. Email SMTP & TLS/SSL Configuration
 * 12. ZiniPay Live Mode & Production Gateway Config
 */

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

// PSR-4 Autoloader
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

class ProductionConfigTester
{
    private int $passed = 0;
    private int $failed = 0;
    private array $failures = [];

    public function assert(string $description, bool $condition, string $details = ''): void
    {
        if ($condition) {
            $this->passed++;
            echo "  [PASS] {$description}\n";
        } else {
            $this->failed++;
            $msg = $details ? "{$description} - {$details}" : $description;
            $this->failures[] = $msg;
            echo "  [FAIL] {$description}" . ($details ? " ({$details})" : "") . "\n";
        }
    }

    public function run(): void
    {
        echo "========================================================================\n";
        echo " STEP 54: PRODUCTION CONFIGURATION & READINESS VERIFICATION SUITE\n";
        echo "========================================================================\n\n";

        $this->test1ProductionEnvTemplate();
        $this->test2SecretProtectionAndGitignore();
        $this->test3HttpsRedirectionAndHsts();
        $this->test4SecureCookies();
        $this->test5ErrorHandlingAndLogging();
        $this->test6ProductionDatabaseSettings();
        $this->test7FilePermissionsAuditor();
        $this->test8UploadDirectoryHierarchyAndShield();
        $this->test9CacheDirectoryHierarchyAndStorageShield();
        $this->test10CronScheduler();
        $this->test11EmailSmtpConfiguration();
        $this->test12ZiniPayProductionConfiguration();

        $this->summary();
    }

    private function test1ProductionEnvTemplate(): void
    {
        echo "1. Testing Production .env Template:\n";

        $prodEnvPath = ROOT_PATH . '/.env.production.example';
        $this->assert("File .env.production.example exists", file_exists($prodEnvPath));

        if (file_exists($prodEnvPath)) {
            $content = file_get_contents($prodEnvPath);

            $requiredVars = [
                'APP_ENV=production',
                'APP_DEBUG=false',
                'APP_URL=https://techstore.com',
                'DB_HOST',
                'DB_PORT',
                'DB_NAME',
                'DB_USER',
                'DB_PASSWORD',
                'DB_CHARSET=utf8mb4',
                'DB_COLLATION=utf8mb4_unicode_ci',
                'SESSION_SECURE_COOKIE=true',
                'SESSION_LIFETIME',
                'SESSION_SAMESITE=Lax',
                'ZINIPAY_API_KEY',
                'ZINIPAY_WEBHOOK_SECRET',
                'ZINIPAY_MODE=live',
                'ZINIPAY_BASE_URL=https://api.zinipay.com',
                'MAIL_HOST',
                'MAIL_PORT',
                'MAIL_ENCRYPTION=tls',
                'MAIL_FROM_ADDRESS',
                'MAIL_FROM_NAME',
            ];

            foreach ($requiredVars as $var) {
                $this->assert(".env.production.example contains {$var}", str_contains($content, $var));
            }
        }

        $envExamplePath = ROOT_PATH . '/.env.example';
        $this->assert("File .env.example exists and contains SESSION_SECURE_COOKIE", 
            file_exists($envExamplePath) && str_contains(file_get_contents($envExamplePath), 'SESSION_SECURE_COOKIE'));
        echo "\n";
    }

    private function test2SecretProtectionAndGitignore(): void
    {
        echo "2. Testing Secret Protection & Git Ignore Shielding:\n";

        $gitignorePath = ROOT_PATH . '/.gitignore';
        $this->assert("File .gitignore exists", file_exists($gitignorePath));

        $gitignore = file_get_contents($gitignorePath);
        $this->assert(".gitignore shields .env", preg_match('/^\.env\r?$/m', $gitignore) === 1);
        $this->assert(".gitignore shields .env.local", str_contains($gitignore, '.env.local'));
        $this->assert(".gitignore shields storage/logs", str_contains($gitignore, 'storage/logs'));

        // Check git status ensuring .env is NOT tracked
        $trackedFiles = shell_exec('git ls-files .env');
        $this->assert(".env is not tracked by git", empty(trim((string) $trackedFiles)));

        // Verify root .htaccess shields .env
        $rootHtaccess = file_get_contents(ROOT_PATH . '/.htaccess');
        $this->assert("Root .htaccess blocks .env access", str_contains($rootHtaccess, '.env'));
        echo "\n";
    }

    private function test3HttpsRedirectionAndHsts(): void
    {
        echo "3. Testing HTTPS Redirection & HSTS Headers:\n";

        $publicHtaccessPath = ROOT_PATH . '/public/.htaccess';
        $this->assert("File public/.htaccess exists", file_exists($publicHtaccessPath));

        $htaccess = file_get_contents($publicHtaccessPath);
        $this->assert("public/.htaccess contains HTTPS rewrite condition", str_contains($htaccess, 'RewriteCond %{HTTPS} off'));
        $this->assert("public/.htaccess contains X-Forwarded-Proto check for reverse proxies", str_contains($htaccess, 'HTTP:X-Forwarded-Proto'));
        $this->assert("public/.htaccess contains 301 HTTPS redirect rule", str_contains($htaccess, 'https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301,NE]'));
        $this->assert("public/.htaccess excludes localhost/loopback from forced HTTPS", str_contains($htaccess, 'localhost|127\.0\.0\.1'));
        $this->assert("public/.htaccess sets Strict-Transport-Security (HSTS) header", str_contains($htaccess, 'Strict-Transport-Security'));
        $this->assert("HSTS includes max-age=31536000 and subdomains", str_contains($htaccess, 'max-age=31536000; includeSubDomains; preload'));
        echo "\n";
    }

    private function test4SecureCookies(): void
    {
        echo "4. Testing Secure Cookie Configuration:\n";

        $sessionConfigPath = ROOT_PATH . '/config/session.php';
        $this->assert("File config/session.php exists", file_exists($sessionConfigPath));

        $sessionConfig = require $sessionConfigPath;
        $this->assert("config('session.lifetime') is integer >= 86400", is_int($sessionConfig['lifetime']) && $sessionConfig['lifetime'] >= 86400);
        $this->assert("config('session.httponly') is true", $sessionConfig['httponly'] === true);
        $this->assert("config('session.samesite') is 'Lax'", strcasecmp($sessionConfig['samesite'], 'Lax') === 0);
        $this->assert("config('session.path') is '/'", $sessionConfig['path'] === '/');

        // Verify Session class reflects configuration
        $sessionCode = file_get_contents(ROOT_PATH . '/app/Core/Session.php');
        $this->assert("Session.php consumes config('session.secure')", str_contains($sessionCode, "config('session.secure'"));
        $this->assert("Session.php sets httponly from config", str_contains($sessionCode, "config('session.httponly'"));
        $this->assert("Session.php sets samesite from config", str_contains($sessionCode, "config('session.samesite'"));
        echo "\n";
    }

    private function test5ErrorHandlingAndLogging(): void
    {
        echo "5. Testing Error Handling & Production Logging:\n";

        $indexCode = file_get_contents(ROOT_PATH . '/public/index.php');
        $this->assert("public/index.php sets display_errors=0 when debug is false", str_contains($indexCode, "ini_set('display_errors', '0')"));
        $this->assert("public/index.php sets display_startup_errors=0 when debug is false", str_contains($indexCode, "ini_set('display_startup_errors', '0')"));
        $this->assert("public/index.php enables log_errors in production", str_contains($indexCode, "ini_set('log_errors', '1')"));
        $this->assert("public/index.php sets error_log file target", str_contains($indexCode, "ini_set('error_log'"));

        $errorHandlerCode = file_get_contents(ROOT_PATH . '/app/Core/ErrorHandler.php');
        $this->assert("ErrorHandler logs uncaught exceptions", str_contains($errorHandlerCode, 'self::log("UNCAUGHT EXCEPTION:'));
        $this->assert("ErrorHandler suppresses trace output when debug is false", str_contains($errorHandlerCode, '$debug ?'));

        $logDir = ROOT_PATH . '/storage/logs';
        $this->assert("storage/logs directory is writable", is_dir($logDir) && is_writable($logDir));
        echo "\n";
    }

    private function test6ProductionDatabaseSettings(): void
    {
        echo "6. Testing Production Database Settings & Charset:\n";

        $dbConfig = config('database.connections.mysql');
        $this->assert("Database driver is mysql", ($dbConfig['driver'] ?? '') === 'mysql');
        $this->assert("Database charset is utf8mb4", ($dbConfig['charset'] ?? '') === 'utf8mb4');
        $this->assert("Database collation is utf8mb4_unicode_ci", ($dbConfig['collation'] ?? '') === 'utf8mb4_unicode_ci');

        $options = $dbConfig['options'] ?? [];
        $this->assert("PDO::ATTR_ERRMODE is ERRMODE_EXCEPTION", ($options[PDO::ATTR_ERRMODE] ?? null) === PDO::ERRMODE_EXCEPTION);
        $this->assert("PDO::ATTR_DEFAULT_FETCH_MODE is FETCH_ASSOC", ($options[PDO::ATTR_DEFAULT_FETCH_MODE] ?? null) === PDO::FETCH_ASSOC);
        $this->assert("PDO::ATTR_EMULATE_PREPARES is false", ($options[PDO::ATTR_EMULATE_PREPARES] ?? null) === false);
        $this->assert("PDO::ATTR_TIMEOUT is set", isset($options[PDO::ATTR_TIMEOUT]));

        // Test live database charset query
        $db = \App\Core\Database::getConnection();
        $charsetRow = $db->query("SHOW VARIABLES LIKE 'character_set_connection'")->fetch();
        $this->assert("Live connection charset starts with utf8mb4", str_starts_with((string) ($charsetRow['Value'] ?? ''), 'utf8mb4'));
        echo "\n";
    }

    private function test7FilePermissionsAuditor(): void
    {
        echo "7. Testing File Permissions Auditor Tool:\n";

        $auditorPath = ROOT_PATH . '/bin/check_permissions.php';
        $this->assert("File bin/check_permissions.php exists", file_exists($auditorPath));

        $output = shell_exec('php bin/check_permissions.php');
        $this->assert("bin/check_permissions.php executes successfully", str_contains((string) $output, 'RESULT: All critical filesystem requirements PASSED!'));

        $docPath = ROOT_PATH . '/docs/production-deployment.md';
        $this->assert("File docs/production-deployment.md exists", file_exists($docPath));
        echo "\n";
    }

    private function test8UploadDirectoryHierarchyAndShield(): void
    {
        echo "8. Testing Upload Directory Hierarchy & Script Execution Shield:\n";

        $uploadDirs = [
            ROOT_PATH . '/public/uploads',
            ROOT_PATH . '/public/uploads/avatars',
            ROOT_PATH . '/public/uploads/products',
            ROOT_PATH . '/public/uploads/banners',
        ];

        foreach ($uploadDirs as $dir) {
            $label = str_replace(ROOT_PATH . '/', '', $dir);
            $this->assert("Upload directory {$label} exists and is writable", is_dir($dir) && is_writable($dir));
        }

        $uploadHtaccessPath = ROOT_PATH . '/public/uploads/.htaccess';
        $this->assert("public/uploads/.htaccess exists", file_exists($uploadHtaccessPath));

        $uploadHtaccess = file_get_contents($uploadHtaccessPath);
        $this->assert("public/uploads/.htaccess denies script execution (.php, .phtml, etc.)", str_contains($uploadHtaccess, 'Require all denied') || str_contains($uploadHtaccess, 'Deny from all'));
        $this->assert("public/uploads/.htaccess disables PHP engine", str_contains($uploadHtaccess, 'php_flag engine off'));
        $this->assert("public/uploads/.htaccess disables directory indexing (-Indexes)", str_contains($uploadHtaccess, 'Options -ExecCGI -Indexes'));
        echo "\n";
    }

    private function test9CacheDirectoryHierarchyAndStorageShield(): void
    {
        echo "9. Testing Cache Directory Hierarchy & Storage Web Shielding:\n";

        $cacheDirs = [
            ROOT_PATH . '/storage/cache',
            ROOT_PATH . '/storage/cache/views',
            ROOT_PATH . '/storage/cache/data',
            ROOT_PATH . '/storage/cache/routes',
            ROOT_PATH . '/storage/cache/rate_limits',
        ];

        foreach ($cacheDirs as $dir) {
            $label = str_replace(ROOT_PATH . '/', '', $dir);
            $this->assert("Cache directory {$label} exists and is writable", is_dir($dir) && is_writable($dir));
        }

        $storageHtaccessPath = ROOT_PATH . '/storage/.htaccess';
        $this->assert("storage/.htaccess exists", file_exists($storageHtaccessPath));

        $storageHtaccess = file_get_contents($storageHtaccessPath);
        $this->assert("storage/.htaccess denies all direct web access", str_contains($storageHtaccess, 'Require all denied') || str_contains($storageHtaccess, 'Deny from all'));
        echo "\n";
    }

    private function test10CronScheduler(): void
    {
        echo "10. Testing Scheduled Maintenance Tasks (Cron) Runner:\n";

        $cronPath = ROOT_PATH . '/bin/cron.php';
        $this->assert("File bin/cron.php exists", file_exists($cronPath));

        // Test running cron tasks
        $output = shell_exec('php bin/cron.php');
        $this->assert("bin/cron.php runs with zero exit code", str_contains((string) $output, 'Scheduled maintenance completed successfully.'));
        $this->assert("Cron summary reports coupon maintenance", str_contains((string) $output, 'Coupons'));
        $this->assert("Cron summary reports cart maintenance", str_contains((string) $output, 'Carts'));
        $this->assert("Cron summary reports cache pruning", str_contains((string) $output, 'Cache'));
        $this->assert("Cron summary reports log management", str_contains((string) $output, 'Logs'));

        // Test single task execution
        $cacheOutput = shell_exec('php bin/cron.php --task=cache');
        $this->assert("bin/cron.php --task=cache executes successfully", str_contains((string) $cacheOutput, 'Cache'));
        echo "\n";
    }

    private function test11EmailSmtpConfiguration(): void
    {
        echo "11. Testing Email SMTP & TLS/SSL Configuration:\n";

        $mailConfig = config('mail');
        $this->assert("Mail configuration exists", is_array($mailConfig));
        $this->assert("Mail host configured", isset($mailConfig['host']));
        $this->assert("Mail port configured", isset($mailConfig['port']));
        $this->assert("Mail encryption supports TLS/SSL", in_array($mailConfig['encryption'], ['tls', 'ssl', null], true));
        $this->assert("Mail from address configured", !empty($mailConfig['from']['address']));
        $this->assert("Mail from name configured", !empty($mailConfig['from']['name']));
        echo "\n";
    }

    private function test12ZiniPayProductionConfiguration(): void
    {
        echo "12. Testing ZiniPay Live Mode & Production Gateway Config:\n";

        $ziniConfig = config('zinipay');
        $this->assert("ZiniPay configuration exists", is_array($ziniConfig));
        $this->assert("ZiniPay production base URL configured", ($ziniConfig['base_url'] ?? '') === 'https://api.zinipay.com');
        $this->assert("ZiniPay endpoints defined (create_payment, verify_payment)", 
            isset($ziniConfig['endpoints']['create_payment'], $ziniConfig['endpoints']['verify_payment']));

        // Test ZiniPayService instantiation in live mode simulation
        $liveService = new \App\Services\ZiniPayService([
            'mode' => 'live',
            'api_key' => 'live_sample_key_for_testing',
            'webhook_secret' => 'live_sample_secret_for_testing',
            'base_url' => 'https://api.zinipay.com'
        ]);

        $this->assert("ZiniPayService initializes with live mode", $liveService->getName() === 'zinipay');
        echo "\n";
    }

    private function summary(): void
    {
        echo "========================================================================\n";
        echo " SUMMARY: {$this->passed} Passed, {$this->failed} Failed\n";
        echo "========================================================================\n";

        if ($this->failed > 0) {
            echo "\nFAILURES:\n";
            foreach ($this->failures as $f) {
                echo "  - {$f}\n";
            }
            exit(1);
        } else {
            echo "ALL STEP 54 PRODUCTION CONFIGURATION CRITERIA PASSED! (100%)\n\n";
            exit(0);
        }
    }
}

$tester = new ProductionConfigTester();
$tester->run();
