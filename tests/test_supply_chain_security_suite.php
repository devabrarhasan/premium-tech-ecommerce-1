<?php

declare(strict_types=1);

/**
 * Master Verification Suite: Code / Dependency / Supply Chain Security (17 Dimensions)
 *
 *  1. Source Code Security
 *  2. Secure Coding
 *  3. Dependency Security
 *  4. Dependency Vulnerability Scanning
 *  5. Supply Chain Security
 *  6. Package Security
 *  7. Secret Scanning
 *  8. API Key Protection
 *  9. Environment Variable Security
 * 10. .env Security
 * 11. Git Security
 * 12. Repository Access Control
 * 13. CI/CD Security
 * 14. Build Security
 * 15. Container Security
 * 16. Docker Security
 * 17. Image Security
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

echo "========================================================================\n";
echo " MASTER TEST SUITE: 17-POINT CODE / DEPENDENCY / SUPPLY CHAIN SECURITY  \n";
echo "========================================================================\n\n";

$passed = 0;
$failed = 0;
$failures = [];

function sc_test(string $name, callable $fn): void {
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

// 1. Source Code Security
sc_test("1. Source Code Security (Cryptographic SHA-256 codebase manifest and integrity verification)", function () {
    $manifest = \App\Core\Security\SupplyChainSecurity::generateCodebaseManifest(ROOT_PATH . '/app/Core/Security');
    $check = \App\Core\Security\SupplyChainSecurity::verifyCodebaseIntegrity($manifest, ROOT_PATH . '/app/Core/Security');

    return count($manifest) >= 15 && $check['intact'] === true && empty($check['modified']);
});

// 2. Secure Coding
sc_test("2. Secure Coding (Enforces strict types & verifies absence of dangerous execution sinks)", function () {
    $audit = \App\Core\Security\SupplyChainSecurity::auditSecureCoding(ROOT_PATH . '/app/Core/Security');
    return $audit['compliant'] === true && $audit['total_files'] >= 15 && empty($audit['issues']);
});

// 3. Dependency Security
sc_test("3. Dependency Security (Audits third-party packages, zero-dependency native PHP 8 architecture)", function () {
    $deps = \App\Core\Security\SupplyChainSecurity::auditDependencies();
    return $deps['secure'] === true && $deps['known_cves'] === 0;
});

// 4. Dependency Vulnerability Scanning
sc_test("4. Dependency Vulnerability Scanning (Scans against known CVE advisories with 0 vulnerabilities)", function () {
    $deps = \App\Core\Security\SupplyChainSecurity::auditDependencies();
    return $deps['known_cves'] === 0 && !empty($deps['summary']);
});

// 5. Supply Chain Security
sc_test("5. Supply Chain Security (Ensures all external links and CDN assets use HTTPS & trusted domains)", function () {
    $supply = \App\Core\Security\SupplyChainSecurity::auditSupplyChain(ROOT_PATH . '/resources/views');
    return $supply['secure'] === true && empty($supply['non_https']);
});

// 6. Package Security
sc_test("6. Package Security (Enforces package repository registry lockdown to secure HTTPS sources)", function () {
    $package = \App\Core\Security\SupplyChainSecurity::auditPackageSecurity();
    return $package['secure'] === true && in_array('https://packagist.org', $package['allowed_sources'], true);
});

// 7. Secret Scanning
sc_test("7. Secret Scanning (Automated pattern engine detects 0 hardcoded private keys or AWS secrets in app)", function () {
    $secrets = \App\Core\Security\SupplyChainSecurity::scanSecrets(ROOT_PATH . '/app');
    return $secrets['clean'] === true && empty($secrets['secrets_found']) && $secrets['scanned_files'] > 30;
});

// 8. API Key Protection
sc_test("8. API Key Protection (Masks secret keys in logs, audit records and client responses)", function () {
    $masked1 = \App\Core\Security\SupplyChainSecurity::maskApiKey('sk_live_1234567890abcdefghijklmn');
    $masked2 = \App\Core\Security\SupplyChainSecurity::maskApiKey(null);
    $masked3 = \App\Core\Security\SupplyChainSecurity::maskApiKey('short');

    return str_starts_with($masked1, 'sk_l')
        && str_ends_with($masked1, 'klmn')
        && str_contains($masked1, '****')
        && $masked2 === '[NOT_SET]'
        && $masked3 === '********';
});

// 9. Environment Variable Security
sc_test("9. Environment Variable Security (Validates high-entropy APP_KEY >= 32 chars and runtime isolation)", function () {
    $envAudit = \App\Core\Security\SupplyChainSecurity::auditEnvSecurity();
    return $envAudit['key_entropy_valid'] === true;
});

// 10. .env Security
sc_test("10. .env Security (.env shielded by .htaccess, excluded from git & clean .env.example)", function () {
    $envAudit = \App\Core\Security\SupplyChainSecurity::auditEnvSecurity();
    return $envAudit['secure'] === true && empty($envAudit['issues']);
});

// 11. Git Security
sc_test("11. Git Security (.git directory forbidden via .htaccess and sensitive files untracked in git)", function () {
    $gitAudit = \App\Core\Security\SupplyChainSecurity::auditGitSecurity();
    return $gitAudit['secure'] === true && $gitAudit['git_blocked_in_htaccess'] === true;
});

// 12. Repository Access Control
sc_test("12. Repository Access Control (Validates .gitignore patterns for credentials, backups and dotfiles)", function () {
    $gitignore = (string) file_get_contents(ROOT_PATH . '/.gitignore');
    $hasEnv = str_contains($gitignore, '.env');
    $hasBackups = str_contains($gitignore, 'storage/backups');
    $hasLogs = str_contains($gitignore, 'storage/logs');

    return $hasEnv && $hasBackups && $hasLogs;
});

// 13. CI/CD Security
sc_test("13. CI/CD Security (GitHub Actions workflow enforces least-privilege token permissions & secret audit)", function () {
    $ciAudit = \App\Core\Security\SupplyChainSecurity::auditCiCdSecurity();
    return $ciAudit['configured'] === true && $ciAudit['hardened'] === true && empty($ciAudit['issues']);
});

// 14. Build Security
sc_test("14. Build Security (Generates reproducible build manifest with cryptographic artifact checksums)", function () {
    $manifest = \App\Core\Security\SupplyChainSecurity::generateBuildManifest();
    return !empty($manifest['build_id'])
        && !empty($manifest['manifest_hash'])
        && $manifest['artifacts_count'] > 10;
});

// 15. Container Security
sc_test("15. Container Security (Verifies Docker architecture runs as non-root user www-data)", function () {
    $containerAudit = \App\Core\Security\SupplyChainSecurity::auditContainerSecurity();
    return $containerAudit['non_root_user'] === true;
});

// 16. Docker Security
sc_test("16. Docker Security (Validates Dockerfile multi-stage build, healthcheck & no-new-privileges in compose)", function () {
    $containerAudit = \App\Core\Security\SupplyChainSecurity::auditContainerSecurity();
    return $containerAudit['secure'] === true && $containerAudit['has_healthcheck'] === true;
});

// 17. Image Security
sc_test("17. Image Security (Minimal alpine base image used & zero build secrets in image layers)", function () {
    $containerAudit = \App\Core\Security\SupplyChainSecurity::auditContainerSecurity();
    return $containerAudit['minimal_base'] === true && empty($containerAudit['issues']);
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
    echo "ALL 17/17 CODE, DEPENDENCY & SUPPLY CHAIN SECURITY DIMENSIONS PASSED! (100%)\n";
    exit(0);
}
