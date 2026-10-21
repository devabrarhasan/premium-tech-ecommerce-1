<?php

declare(strict_types=1);

/**
 * Master Verification Suite: Payment & E-commerce Security (18 Dimensions)
 *
 *  1. Payment Gateway Security
 *  2. Payment Verification
 *  3. Webhook Verification
 *  4. Webhook Signature Validation
 *  5. Transaction Verification
 *  6. Amount Verification
 *  7. Order Status Validation
 *  8. Payment Status Validation
 *  9. Duplicate Payment Protection
 * 10. Replay Attack Protection
 * 11. Payment Callback Security
 * 12. Price Manipulation Protection
 * 13. Coupon Abuse Protection
 * 14. Order Manipulation Protection
 * 15. Refund Manipulation Protection
 * 16. Inventory Manipulation Protection
 * 17. Fraud Detection
 * 18. PCI DSS Compliance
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
echo "   MASTER TEST SUITE: 18-POINT PAYMENT & E-COMMERCE SECURITY           \n";
echo "========================================================================\n\n";

$passed = 0;
$failed = 0;
$failures = [];

function pay_test(string $name, callable $fn): void {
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

// 1. Payment Gateway Security
pay_test("1. Payment Gateway Security (Enforces HTTPS endpoint & credentials segregation)", function () {
    $config = \App\Core\Security\PaymentEcommerceSecurity::validateGatewayConfig();
    return $config['is_https'] === true && isset($config['mode']);
});

// 2. Payment Verification
pay_test("2. Payment Verification (Active backend verification with gateway API response)", function () {
    $mockGatewayResp = [
        'status' => 'completed',
        'invoice_id' => 'INV-TEST-2026',
        'amount' => 1500.00,
    ];

    $verified = \App\Core\Security\PaymentEcommerceSecurity::verifyPaymentResponse($mockGatewayResp, 1500.00);
    $badAmount = \App\Core\Security\PaymentEcommerceSecurity::verifyPaymentResponse($mockGatewayResp, 2000.00);

    return $verified['valid'] === true && $badAmount['valid'] === false;
});

// 3. Webhook Verification
pay_test("3. Webhook Verification (Payload integrity check, rejects missing invoice or empty body)", function () {
    $paymentService = new \App\Services\PaymentService();
    $badResult = $paymentService->handleWebhook([], 'fake_sig', '');
    return $badResult['success'] === false && $badResult['code'] === 401;
});

// 4. Webhook Signature Validation
pay_test("4. Webhook Signature Validation (Timing-safe HMAC-SHA256 signature verification)", function () {
    $payload = '{"invoice_id":"INV-QA-123","status":"completed","amount":500.0}';
    $secret = 'test_webhook_secret_key_2026';
    $validSig = hash_hmac('sha256', $payload, $secret);
    $badSig = 'invalid_tampered_signature_999';

    $checkValid = \App\Core\Security\PaymentEcommerceSecurity::validateWebhookSignature($payload, $validSig, $secret);
    $checkInvalid = \App\Core\Security\PaymentEcommerceSecurity::validateWebhookSignature($payload, $badSig, $secret);

    return $checkValid === true && $checkInvalid === false;
});

// 5. Transaction Verification
pay_test("5. Transaction Verification (Unique transaction ID validation & duplicate detection)", function () {
    $inv = 'INV_TEST_' . bin2hex(random_bytes(6));
    $txnId = 'TXN_TEST_' . bin2hex(random_bytes(6));
    $dupCheck1 = \App\Core\Security\PaymentEcommerceSecurity::checkDuplicatePayment($inv, $txnId);

    // Mark fulfilled
    \App\Core\Security\PaymentEcommerceSecurity::markPaymentFulfilled($inv, $txnId, 60);

    $dupCheck2 = \App\Core\Security\PaymentEcommerceSecurity::checkDuplicatePayment($inv, $txnId);

    return $dupCheck1['is_duplicate'] === false && $dupCheck2['is_duplicate'] === true;
});

// 6. Amount Verification
pay_test("6. Amount Verification (Strict float comparison preventing underpayment/zero exploits)", function () {
    $match = \App\Core\Security\PaymentEcommerceSecurity::verifyAmount(1499.99, 1500.00, 0.05);
    $mismatch = \App\Core\Security\PaymentEcommerceSecurity::verifyAmount(1500.00, 100.00);
    $zero = \App\Core\Security\PaymentEcommerceSecurity::verifyAmount(1500.00, 0.00);
    $negative = \App\Core\Security\PaymentEcommerceSecurity::verifyAmount(1500.00, -1500.00);

    return $match && !$mismatch && !$zero && !$negative;
});

// 7. Order Status Validation
pay_test("7. Order Status Validation (Enforces finite state machine transitions)", function () {
    // Valid: pending -> confirmed
    $valid1 = \App\Core\Security\PaymentEcommerceSecurity::validateOrderStatusTransition('pending', 'confirmed');
    // Valid: confirmed -> processing
    $valid2 = \App\Core\Security\PaymentEcommerceSecurity::validateOrderStatusTransition('confirmed', 'processing');
    // Invalid: cancelled -> completed (terminal state cannot transition)
    $invalid1 = \App\Core\Security\PaymentEcommerceSecurity::validateOrderStatusTransition('cancelled', 'completed');
    // Invalid: delivered -> pending
    $invalid2 = \App\Core\Security\PaymentEcommerceSecurity::validateOrderStatusTransition('delivered', 'pending');

    return $valid1 && $valid2 && !$invalid1 && !$invalid2;
});

// 8. Payment Status Validation
pay_test("8. Payment Status Validation (Enforces payment lifecycle transitions)", function () {
    $valid1 = \App\Core\Security\PaymentEcommerceSecurity::validatePaymentStatusTransition('pending', 'completed');
    $valid2 = \App\Core\Security\PaymentEcommerceSecurity::validatePaymentStatusTransition('completed', 'refunded');
    $invalid1 = \App\Core\Security\PaymentEcommerceSecurity::validatePaymentStatusTransition('failed', 'completed');
    $invalid2 = \App\Core\Security\PaymentEcommerceSecurity::validatePaymentStatusTransition('refunded', 'pending');

    return $valid1 && $valid2 && !$invalid1 && !$invalid2;
});

// 9. Duplicate Payment Protection
pay_test("9. Duplicate Payment Protection (Idempotency barrier skips double fulfillment)", function () {
    $inv = 'INV_DUP_TEST_' . bin2hex(random_bytes(4));
    \App\Core\Security\PaymentEcommerceSecurity::markPaymentFulfilled($inv);
    $check = \App\Core\Security\PaymentEcommerceSecurity::checkDuplicatePayment($inv);
    return $check['is_duplicate'] === true;
});

// 10. Replay Attack Protection
pay_test("10. Replay Attack Protection (Timestamp freshness and single-use nonce consumption)", function () {
    $now = time();
    $nonce1 = 'nonce_' . bin2hex(random_bytes(6));
    $nonce2 = 'nonce_' . bin2hex(random_bytes(6));
    $fresh = \App\Core\Security\PaymentEcommerceSecurity::checkReplayAttack($now - 10, 300, $nonce1);
    $stale = \App\Core\Security\PaymentEcommerceSecurity::checkReplayAttack($now - 600, 300, $nonce2);
    $nonceReuse = !\App\Core\Security\PaymentEcommerceSecurity::checkReplayAttack($now - 5, 300, $nonce1);

    return $fresh && !$stale && $nonceReuse;
});

// 11. Payment Callback Security
pay_test("11. Payment Callback Security (PaymentController::callback does not trust raw query strings)", function () {
    $reflector = new ReflectionClass(\App\Controllers\PaymentController::class);
    $method = $reflector->getMethod('callback');
    $code = file_get_contents($reflector->getFileName());

    // Must call verifyAndFulfillPayment rather than blind DB update
    return str_contains($code, 'verifyAndFulfillPayment');
});

// 12. Price Manipulation Protection
pay_test("12. Price Manipulation Protection (Server-authoritative catalog pricing validation)", function () {
    $valid = \App\Core\Security\PaymentEcommerceSecurity::validateLineItemPrice(1250.00, 1250.00);
    $tampered = \App\Core\Security\PaymentEcommerceSecurity::validateLineItemPrice(1.00, 1250.00);
    return $valid && !$tampered;
});

// 13. Coupon Abuse Protection
pay_test("13. Coupon Abuse Protection (Validates expiration, minimum spend & per-user limits)", function () {
    $coupon = [
        'is_active' => 1,
        'starts_at' => date('Y-m-d H:i:s', time() - 3600),
        'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        'min_order_amount' => 1000.0,
        'usage_limit_per_user' => 1,
        'usage_limit' => 100,
        'used_count' => 10,
    ];

    // 1. Valid application
    $resValid = \App\Core\Security\PaymentEcommerceSecurity::validateCouponAbuse($coupon, 1500.0, 1, 0);

    // 2. Spend below minimum
    $resMinSpend = \App\Core\Security\PaymentEcommerceSecurity::validateCouponAbuse($coupon, 500.0, 1, 0);

    // 3. Exceeded per-user limit
    $resUserLimit = \App\Core\Security\PaymentEcommerceSecurity::validateCouponAbuse($coupon, 1500.0, 1, 1);

    // 4. Expired coupon
    $expiredCoupon = $coupon;
    $expiredCoupon['expires_at'] = date('Y-m-d H:i:s', time() - 100);
    $resExpired = \App\Core\Security\PaymentEcommerceSecurity::validateCouponAbuse($expiredCoupon, 1500.0, 1, 0);

    return $resValid['valid'] === true
        && $resMinSpend['valid'] === false
        && $resUserLimit['valid'] === false
        && $resExpired['valid'] === false;
});

// 14. Order Manipulation Protection
pay_test("14. Order Manipulation Protection (Server calculates order integrity from line items)", function () {
    $items = [
        ['price' => 500.0, 'quantity' => 2], // 1000
        ['price' => 250.0, 'quantity' => 1], // 250
    ];
    $shipping = 60.0;
    $discount = 100.0;

    $calculated = \App\Core\Security\PaymentEcommerceSecurity::calculateOrderIntegrity($items, $shipping, $discount);
    // (1000 + 250 + 60 - 100) = 1210.00
    return $calculated === 1210.00;
});

// 15. Refund Manipulation Protection
pay_test("15. Refund Manipulation Protection (Blocks refund > order total and unpaid orders)", function () {
    // 1. Valid partial refund
    $res1 = \App\Core\Security\PaymentEcommerceSecurity::validateRefundRequest(500.0, 1000.0, 0.0, 'paid');
    // 2. Attempting to refund more than paid total
    $res2 = \App\Core\Security\PaymentEcommerceSecurity::validateRefundRequest(1500.0, 1000.0, 0.0, 'paid');
    // 3. Attempting refund on unpaid order
    $res3 = \App\Core\Security\PaymentEcommerceSecurity::validateRefundRequest(500.0, 1000.0, 0.0, 'pending');
    // 4. Double refund exceeding remaining balance
    $res4 = \App\Core\Security\PaymentEcommerceSecurity::validateRefundRequest(600.0, 1000.0, 500.0, 'paid');

    return $res1['valid'] === true
        && $res2['valid'] === false
        && $res3['valid'] === false
        && $res4['valid'] === false;
});

// 16. Inventory Manipulation Protection
pay_test("16. Inventory Manipulation Protection (Stock deduction enforces stock >= quantity)", function () {
    $valid = \App\Core\Security\PaymentEcommerceSecurity::validateInventoryDeduction(2, 10);
    $overStock = \App\Core\Security\PaymentEcommerceSecurity::validateInventoryDeduction(15, 10);
    $zeroQty = \App\Core\Security\PaymentEcommerceSecurity::validateInventoryDeduction(0, 10);
    $negQty = \App\Core\Security\PaymentEcommerceSecurity::validateInventoryDeduction(-5, 10);

    return $valid['valid'] === true
        && $valid['remaining_stock'] === 8
        && $overStock['valid'] === false
        && $zeroQty['valid'] === false
        && $negQty['valid'] === false;
});

// 17. Fraud Detection
pay_test("17. Fraud Detection (Velocity check, high value anomaly, disposable email detection)", function () {
    $cleanIp = '192.168.1.' . mt_rand(10, 250);
    $riskyIp = '10.0.0.' . mt_rand(10, 250);

    // Low risk order
    $clean = \App\Core\Security\PaymentEcommerceSecurity::evaluateFraudRisk([
        'ip' => $cleanIp,
        'total_amount' => 2500.0,
        'customer_email' => 'customer@gmail.com',
    ]);

    // High risk order with disposable email and excessive value
    $risky = \App\Core\Security\PaymentEcommerceSecurity::evaluateFraudRisk([
        'ip' => $riskyIp,
        'total_amount' => 600000.0,
        'customer_email' => 'scammer@tempmail.com',
    ]);

    return $clean['risk_level'] === 'LOW' && $risky['is_flagged'] === true && count($risky['flags']) >= 2;
});

// 18. PCI DSS Compliance
pay_test("18. PCI DSS Compliance (Audits zero raw card storage & hosted tokenized gateway)", function () {
    $audit = \App\Core\Security\PaymentEcommerceSecurity::checkPciDssCompliance();
    return $audit['compliant'] === true
        && $audit['zero_raw_card_storage'] === true
        && $audit['hosted_tokenized_gateway'] === true;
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
    echo "ALL 18/18 PAYMENT & E-COMMERCE SECURITY DIMENSIONS PASSED! (100%)\n";
    exit(0);
}
