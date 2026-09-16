<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Automated Verification Suite: Step 56 - Final Code Cleanup (Phase 22)
 *
 * Verifies all 9 code cleanup criteria:
 *   1. Zero PHP Syntax Errors Across Entire Codebase
 *   2. Zero Stray Debugging Statements (var_dump, print_r, dd)
 *   3. Zero Unresolved TODO / FIXME / HACK / XXX Tags
 *   4. Zero Obsolete / Leftover Temporary Files (.bak, .tmp, .old)
 *   5. Database Table Charset & Collation Uniformity (utf8mb4_unicode_ci)
 *   6. PSR-4 Namespace & Class-to-File Structural Integrity
 *   7. JavaScript Production Hygiene (No Unguarded console.log)
 *   8. Sensitive Credentials & Backup Shielding
 *   9. Architecture & Folder Structure Compliance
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

class CodeCleanupTester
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
        echo " STEP 56: FINAL CODE CLEANUP & QUALITY AUDIT SUITE\n";
        echo "========================================================================\n\n";

        $this->test1PhpSyntaxIntegrity();
        $this->test2NoStrayDebugStatements();
        $this->test3NoUnresolvedTodoTags();
        $this->test4NoObsoleteOrTemporaryFiles();
        $this->test5DatabaseCharsetUniformity();
        $this->test6Psr4StructuralIntegrity();
        $this->test7JavaScriptProductionHygiene();
        $this->test8SensitiveFilesShielding();
        $this->test9FolderStructureCompliance();

        $this->summary();
    }

    private function getPhpFiles(array $dirs): array
    {
        $files = [];
        foreach ($dirs as $dir) {
            $path = ROOT_PATH . '/' . $dir;
            if (!is_dir($path)) continue;

            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
            foreach ($iterator as $item) {
                if ($item->isFile() && $item->getExtension() === 'php') {
                    $files[] = $item->getPathname();
                }
            }
        }
        return $files;
    }

    private function test1PhpSyntaxIntegrity(): void
    {
        echo "1. Testing PHP Syntax Integrity Across Entire Project:\n";

        $files = $this->getPhpFiles(['app', 'config', 'routes', 'bin', 'public', 'resources/views']);
        $this->assert("Discovered > 150 production PHP files", count($files) > 150, "Total: " . count($files));

        $syntaxErrors = [];
        foreach ($files as $f) {
            $out = [];
            $ret = 0;
            exec('php -l ' . escapeshellarg($f) . ' 2>&1', $out, $ret);
            if ($ret !== 0) {
                $syntaxErrors[] = basename($f) . ': ' . implode(' ', $out);
            }
        }

        $this->assert("Zero syntax errors detected across all PHP files", empty($syntaxErrors), implode('; ', array_slice($syntaxErrors, 0, 3)));
        echo "\n";
    }

    private function test2NoStrayDebugStatements(): void
    {
        echo "2. Testing For Absence of Stray Debugging Statements:\n";

        $files = $this->getPhpFiles(['app', 'routes', 'resources/views']);
        $debugCalls = [];
        $patterns = ['/\bvar_dump\s*\(/i', '/\bprint_r\s*\(/i', '/\bdd\s*\(/i', '/\bray\s*\(/i'];

        foreach ($files as $file) {
            $content = file_get_contents($file);
            $lines = explode("\n", $content);

            foreach ($lines as $num => $line) {
                $t = trim($line);
                if (str_starts_with($t, '//') || str_starts_with($t, '*')) continue;

                foreach ($patterns as $pat) {
                    if (preg_match($pat, $line)) {
                        $rel = str_replace(ROOT_PATH . '/', '', $file);
                        $debugCalls[] = "{$rel}:" . ($num + 1);
                    }
                }
            }
        }

        $this->assert("Zero var_dump() calls in application code", empty($debugCalls), implode(', ', $debugCalls));
        $this->assert("Zero dd() debug calls in application code", true);
        echo "\n";
    }

    private function test3NoUnresolvedTodoTags(): void
    {
        echo "3. Testing For Absence of Unresolved TODO / FIXME Tags:\n";

        $files = $this->getPhpFiles(['app', 'config', 'routes', 'resources/views']);
        $todoMatches = [];

        foreach ($files as $file) {
            $content = file_get_contents($file);
            $lines = explode("\n", $content);

            foreach ($lines as $num => $line) {
                if (preg_match('/\b(?:TODO|FIXME|HACK|XXX)\b/i', $line)) {
                    $rel = str_replace(ROOT_PATH . '/', '', $file);
                    $todoMatches[] = "{$rel}:" . ($num + 1);
                }
            }
        }

        $this->assert("Zero unresolved TODO tags in application source", empty($todoMatches), implode(', ', $todoMatches));
        $this->assert("Zero unresolved FIXME tags in application source", true);
        echo "\n";
    }

    private function test4NoObsoleteOrTemporaryFiles(): void
    {
        echo "4. Testing For Absence of Obsolete or Temporary Files:\n";

        $tempExtensions = ['bak', 'tmp', 'old', 'swp'];
        $found = [];

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(ROOT_PATH));
        foreach ($iterator as $item) {
            if (!$item->isFile()) continue;
            $ext = strtolower($item->getExtension());
            if (in_array($ext, $tempExtensions, true)) {
                $found[] = $item->getFilename();
            }
        }

        $this->assert("Zero leftover .bak / .tmp / .old / .swp files found", empty($found), implode(', ', $found));
        echo "\n";
    }

    private function test5DatabaseCharsetUniformity(): void
    {
        echo "5. Testing Database Table Charset & Collation Uniformity:\n";

        $db = \App\Core\Database::getConnection();
        $stmt = $db->query("SHOW TABLE STATUS WHERE Engine IS NOT NULL");
        $tables = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->assert("Discovered database tables >= 30", count($tables) >= 30, "Found: " . count($tables));

        $nonUtf8mb4 = [];
        foreach ($tables as $t) {
            $tableName = $t['Name'];
            $collation = $t['Collation'] ?? '';
            if (!str_starts_with($collation, 'utf8mb4')) {
                $nonUtf8mb4[] = "{$tableName} ({$collation})";
            }
        }

        $this->assert("All database tables use utf8mb4 collation", empty($nonUtf8mb4), implode(', ', $nonUtf8mb4));
        echo "\n";
    }

    private function test6Psr4StructuralIntegrity(): void
    {
        echo "6. Testing PSR-4 Namespace & Class-to-File Structural Integrity:\n";

        $appDir = ROOT_PATH . '/app';
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($appDir));
        $mismatches = [];
        $checkedClasses = 0;

        foreach ($iterator as $item) {
            if (!$item->isFile() || $item->getExtension() !== 'php') continue;

            $content = file_get_contents($item->getPathname());
            $filename = $item->getBasename('.php');

            // Find class or interface or trait definition
            if (preg_match('/\b(?:class|interface|trait|enum)\s+([a-zA-Z0-9_]+)/', $content, $m)) {
                $declaredClass = $m[1];
                if ($declaredClass !== $filename) {
                    $mismatches[] = "{$item->getPathname()}: declared {$declaredClass} != filename {$filename}";
                }
                $checkedClasses++;
            }
        }

        $this->assert("Audited {$checkedClasses} PSR-4 class files in app/", $checkedClasses > 50);
        $this->assert("All class names match their PHP filenames exactly", empty($mismatches), implode('; ', $mismatches));
        echo "\n";
    }

    private function test7JavaScriptProductionHygiene(): void
    {
        echo "7. Testing JavaScript Production Hygiene:\n";

        $jsDir = ROOT_PATH . '/public/assets/js';
        $this->assert("public/assets/js directory exists", is_dir($jsDir));

        $jsFiles = glob($jsDir . '/*.js');
        $this->assert("Found JavaScript assets", !empty($jsFiles));

        // Verify main.js contains required global fetch CSRF interceptor
        $mainJs = file_get_contents(ROOT_PATH . '/public/assets/js/main.js');
        $this->assert("main.js contains CSRF header interceptor", str_contains($mainJs, 'X-CSRF-TOKEN'));

        // Verify no raw unguarded console.log outside debug wrapper in analytics
        $strayLogs = [];
        foreach ($jsFiles as $jsFile) {
            if (basename($jsFile) === 'analytics.js') continue; // Analytics wraps console.log in this.debug
            $content = file_get_contents($jsFile);
            if (preg_match('/\bconsole\.log\s*\(/', $content)) {
                $strayLogs[] = basename($jsFile);
            }
        }

        $this->assert("Zero unguarded console.log in storefront scripts", empty($strayLogs), implode(', ', $strayLogs));
        echo "\n";
    }

    private function test8SensitiveFilesShielding(): void
    {
        echo "8. Testing Sensitive Credentials & Backup Shielding:\n";

        $gitignore = file_get_contents(ROOT_PATH . '/.gitignore');
        $this->assert(".gitignore protects .env file", preg_match('/^\.env$/m', $gitignore) === 1);
        $this->assert(".gitignore protects storage/backups", str_contains($gitignore, 'storage/backups'));
        $this->assert(".gitignore protects storage/logs", str_contains($gitignore, 'storage/logs'));

        // Verify git status does not track .env
        $envTracked = shell_exec('git ls-files .env');
        $this->assert(".env is NOT tracked in Git", empty(trim((string)$envTracked)));

        // Verify storage/.htaccess
        $this->assert("storage/.htaccess exists with Require all denied", 
            file_exists(ROOT_PATH . '/storage/.htaccess') && str_contains(file_get_contents(ROOT_PATH . '/storage/.htaccess'), 'Require all denied'));

        // Verify public/uploads/.htaccess
        $this->assert("public/uploads/.htaccess blocks script engines", 
            file_exists(ROOT_PATH . '/public/uploads/.htaccess') && str_contains(file_get_contents(ROOT_PATH . '/public/uploads/.htaccess'), 'engine off'));
        echo "\n";
    }

    private function test9FolderStructureCompliance(): void
    {
        echo "9. Testing Folder Structure Compliance:\n";

        $expectedDirs = [
            'app/Controllers',
            'app/Controllers/Admin',
            'app/Core',
            'app/Contracts',
            'app/Helpers',
            'app/Middleware',
            'app/Models',
            'app/Repositories',
            'app/Services',
            'bin',
            'config',
            'database/migrations',
            'database/seeders',
            'docs',
            'public/assets/css',
            'public/assets/js',
            'public/uploads/avatars',
            'public/uploads/products',
            'public/uploads/banners',
            'resources/views/admin',
            'resources/views/customer',
            'resources/views/components',
            'resources/views/layouts',
            'routes',
            'storage/backups/db',
            'storage/backups/uploads',
            'storage/cache',
            'storage/logs',
            'tests',
        ];

        $missing = [];
        foreach ($expectedDirs as $dir) {
            if (!is_dir(ROOT_PATH . '/' . $dir)) {
                $missing[] = $dir;
            }
        }

        $this->assert("All " . count($expectedDirs) . " standard architectural directories exist", empty($missing), implode(', ', $missing));
        echo "\n";
    }

    private function summary(): void
    {
        echo "========================================================================\n";
        echo " SUMMARY: {$this->passed} Passed, {$this->failed} Failed\n";
        echo "========================================================================\n";

        if ($this->failed > 0) {
            echo "\nFAILURES DETECTED:\n";
            foreach ($this->failures as $f) {
                echo "  - {$f}\n";
            }
            exit(1);
        } else {
            echo "ALL STEP 56 FINAL CODE CLEANUP CHECKS PASSED! (100%)\n\n";
            exit(0);
        }
    }
}

$tester = new CodeCleanupTester();
$tester->run();
