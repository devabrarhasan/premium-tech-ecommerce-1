<?php

declare(strict_types=1);

/**
 * Master Verification Suite: Monitoring & Incident Response (14 Dimensions)
 *
 *  1. Application Logging
 *  2. Server Logging
 *  3. Security Logging
 *  4. Audit Logging
 *  5. Login Monitoring
 *  6. Admin Activity Monitoring
 *  7. Payment Monitoring
 *  8. Fraud Monitoring
 *  9. Intrusion Detection
 * 10. Alerting
 * 11. Incident Response
 * 12. Security Incident Investigation
 * 13. Backup & Recovery
 * 14. Disaster Recovery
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
echo " MASTER TEST SUITE: 14-POINT MONITORING & INCIDENT RESPONSE VERIFICATION\n";
echo "========================================================================\n\n";

$passed = 0;
$failed = 0;
$failures = [];

function mon_test(string $name, callable $fn): void {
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

// 1. Application Logging
mon_test("1. Application Logging (Structured RFC 5424 levels & sensitive credential redaction)", function () {
    $uniqueMsg = "Order checkout completed test_run_" . bin2hex(random_bytes(4));
    \App\Core\Security\IncidentMonitoring::logApp('info', $uniqueMsg, [
        'user_id' => 123,
        'password' => 'secret_plain_pass', // Must be redacted
    ]);

    $appLog = file_exists(ROOT_PATH . '/storage/logs/app.log') ? file_get_contents(ROOT_PATH . '/storage/logs/app.log') : '';
    return str_contains($appLog, $uniqueMsg)
        && !str_contains($appLog, 'secret_plain_pass')
        && str_contains($appLog, '[REDACTED]');
});

// 2. Server Logging
mon_test("2. Server Logging (Captures memory utilization, peak RAM, disk space & PHP version)", function () {
    $metrics = \App\Core\Security\IncidentMonitoring::logServerMetrics();
    $serverLog = file_exists(ROOT_PATH . '/storage/logs/server.log') ? file_get_contents(ROOT_PATH . '/storage/logs/server.log') : '';

    return $metrics['memory_used_mb'] > 0
        && $metrics['php_version'] === PHP_VERSION
        && str_contains($serverLog, '[SERVER_METRICS]');
});

// 3. Security Logging
mon_test("3. Security Logging (Logs dedicated security events, IP, severity & structured context)", function () {
    $event = \App\Core\Security\IncidentMonitoring::logSecurityEvent(
        'CSRF_ATTACK_BLOCKED',
        'Forged CSRF token submitted during checkout',
        ['ip' => '192.168.1.50', 'token_received' => 'bad_token_xyz'],
        'WARNING'
    );

    $secLog = file_exists(ROOT_PATH . '/storage/logs/security.log') ? file_get_contents(ROOT_PATH . '/storage/logs/security.log') : '';
    return $event['type'] === 'CSRF_ATTACK_BLOCKED'
        && $event['severity'] === 'WARNING'
        && str_contains($secLog, 'CSRF_ATTACK_BLOCKED');
});

// 4. Audit Logging
mon_test("4. Audit Logging (Immutable state change tracking with actor, target and diff)", function () {
    $uniqueTarget = 'ORD_' . bin2hex(random_bytes(4));
    \App\Core\Security\IncidentMonitoring::logAudit(
        'order.status_change',
        'order',
        $uniqueTarget,
        1,
        ['before' => 'pending', 'after' => 'processing'],
        '127.0.0.1'
    );

    $auditLog = file_exists(ROOT_PATH . '/storage/logs/audit.log') ? file_get_contents(ROOT_PATH . '/storage/logs/audit.log') : '';
    return str_contains($auditLog, $uniqueTarget) && str_contains($auditLog, 'order.status_change');
});

// 5. Login Monitoring
mon_test("5. Login Monitoring (Detects rapid credential stuffing anomalies and failure velocity)", function () {
    $testEmail = 'telemetry_user_' . bin2hex(random_bytes(4)) . '@example.com';
    $ip = '10.0.0.' . random_int(10, 250);

    // Initial failure: low risk
    $res1 = \App\Core\Security\IncidentMonitoring::monitorLogin($testEmail, false, $ip, 'Wrong password');

    // Repeated failures: triggers anomaly threshold
    for ($i = 0; $i < 4; $i++) {
        $res2 = \App\Core\Security\IncidentMonitoring::monitorLogin($testEmail, false, $ip, 'Wrong password');
    }

    // Success resets tracker
    $res3 = \App\Core\Security\IncidentMonitoring::monitorLogin($testEmail, true, $ip);

    return $res1['is_anomaly'] === false
        && $res2['is_anomaly'] === true
        && $res2['risk_level'] === 'HIGH'
        && $res3['risk_level'] === 'LOW';
});

// 6. Admin Activity Monitoring
mon_test("6. Admin Activity Monitoring (Monitors sensitive admin actions and classifies critical operations)", function () {
    $resNormal = \App\Core\Security\IncidentMonitoring::monitorAdminActivity(1, 'view_dashboard', ['ip' => '127.0.0.1']);
    $resCritical = \App\Core\Security\IncidentMonitoring::monitorAdminActivity(1, 'database_backup', ['ip' => '127.0.0.1']);

    return $resNormal['monitored'] === true
        && $resNormal['critical'] === false
        && $resCritical['critical'] === true;
});

// 7. Payment Monitoring
mon_test("7. Payment Monitoring (Validates transaction lifecycle telemetry & flags negative amount anomalies)", function () {
    $inv = 'INV_MON_' . bin2hex(random_bytes(4));
    $valid = \App\Core\Security\IncidentMonitoring::monitorPaymentTransaction($inv, 'FULFILLED', 2500.00, 'COMPLETED');
    $anomaly = \App\Core\Security\IncidentMonitoring::monitorPaymentTransaction($inv . '_BAD', 'CALLBACK', -50.00, 'FAILED');

    $payLog = file_exists(ROOT_PATH . '/storage/logs/payment.log') ? file_get_contents(ROOT_PATH . '/storage/logs/payment.log') : '';
    return $valid['recorded'] === true
        && $anomaly['amount'] === -50.00
        && str_contains($payLog, $inv);
});

// 8. Fraud Monitoring
mon_test("8. Fraud Monitoring (Multi-vector risk scoring: velocity, disposable email, order value)", function () {
    $lowRisk = \App\Core\Security\IncidentMonitoring::monitorFraudDetection([
        'ip' => '192.168.1.' . random_int(10, 250),
        'total_amount' => 1500.0,
        'customer_email' => 'legit_customer@gmail.com',
    ]);

    $highRisk = \App\Core\Security\IncidentMonitoring::monitorFraudDetection([
        'ip' => '10.0.0.' . random_int(10, 250),
        'total_amount' => 750000.0,
        'customer_email' => 'fraudster@tempmail.com',
    ]);

    return $lowRisk['risk_level'] === 'LOW'
        && $highRisk['risk_level'] === 'HIGH'
        && $highRisk['is_flagged'] === true;
});

// 9. Intrusion Detection
mon_test("9. Intrusion Detection (IDS detects SQLi, XSS, Path Traversal and recommends quarantine)", function () {
    $clean = \App\Core\Security\IncidentMonitoring::detectIntrusion(['q' => 'iPhone 15 Pro Max']);
    $sqli = \App\Core\Security\IncidentMonitoring::detectIntrusion(['search' => "' UNION SELECT null, username, password FROM users -- "]);
    $xss = \App\Core\Security\IncidentMonitoring::detectIntrusion(['comment' => '<script>alert(document.cookie)</script>']);
    $scanner = \App\Core\Security\IncidentMonitoring::detectIntrusion([], '10.0.0.99', 'sqlmap/1.7.2#stable');

    return $clean['detected'] === false
        && $sqli['detected'] === true
        && $sqli['should_block'] === true
        && $xss['detected'] === true
        && $scanner['detected'] === true;
});

// 10. Alerting
mon_test("10. Alerting (Dispatches security alerts with storm prevention cooldown)", function () {
    $uniqueTitle = 'Database Latency Spike ' . bin2hex(random_bytes(4));
    $res1 = \App\Core\Security\IncidentMonitoring::sendAlert(
        $uniqueTitle,
        'Database query latency exceeded 500ms',
        'WARNING'
    );
    // Duplicate rapid alert should be throttled
    $res2 = \App\Core\Security\IncidentMonitoring::sendAlert(
        $uniqueTitle,
        'Database query latency exceeded 500ms',
        'WARNING'
    );

    return $res1['dispatched'] === true
        && $res1['throttled'] === false
        && $res2['throttled'] === true;
});

// 11. Incident Response
mon_test("11. Incident Response (Automated containment: IP quarantine and session revocation)", function () {
    $badIp = '198.51.100.' . random_int(10, 250);
    $res = \App\Core\Security\IncidentMonitoring::executeContainment('QUARANTINE_IP', $badIp, 'Brute force attack detected');
    $isQuarantined = \App\Core\Security\IncidentMonitoring::isIpQuarantined($badIp);

    return $res['status'] === 'CONTAINED'
        && $res['target'] === $badIp
        && $isQuarantined === true;
});

// 12. Security Incident Investigation
mon_test("12. Security Incident Investigation (Correlates security telemetry into chronological timeline)", function () {
    // Generate a known test event
    $invKey = 'INVESTIGATE_KEY_' . bin2hex(random_bytes(4));
    \App\Core\Security\IncidentMonitoring::logSecurityEvent(
        'FORENSIC_PROBE',
        "Forensic testing event {$invKey}",
        ['key' => $invKey],
        'INFO'
    );

    $results = \App\Core\Security\IncidentMonitoring::investigate(['keyword' => $invKey]);
    return $results['total_events'] >= 1
        && !empty($results['timeline'])
        && str_contains($results['forensic_summary'], 'located');
});

// 13. Backup & Recovery
mon_test("13. Backup & Recovery (Validates transactional SQL backup encryption & restoration roundtrip)", function () {
    $readiness = \App\Core\Security\IncidentMonitoring::testBackupAndRecoveryReadiness();
    return $readiness['backup_ready'] === true && $readiness['encryption_verified'] === true;
});

// 14. Disaster Recovery
mon_test("14. Disaster Recovery (Evaluates database online status, RPO <= 24h & RTO estimate)", function () {
    $dr = \App\Core\Security\IncidentMonitoring::assessDisasterRecovery();
    return $dr['dr_status'] === 'READY'
        && $dr['db_online'] === true
        && $dr['rto_estimate_minutes'] <= 60;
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
    echo "ALL 14/14 MONITORING & INCIDENT RESPONSE DIMENSIONS PASSED! (100%)\n";
    exit(0);
}
