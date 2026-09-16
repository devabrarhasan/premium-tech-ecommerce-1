<?php

declare(strict_types=1);

$tests = [
    'test_database.php',
    'test_core_schema.php',
    'test_commerce_schema.php',
    'test_marketing_management_schema.php',
    'test_security_foundation.php',
    'test_customer_auth.php',
    'test_admin_auth.php',
    'test_category_brand_management.php',
    'test_specification_management.php',
    'test_product_management.php',
    'test_inventory_management.php',
    'test_mvc_flow.php',
    'test_frontend_system.php',
    'test_homepage.php',
    'test_shop_category.php',
    'test_search_system.php',
    'test_product_details.php',
    'test_wishlist_system.php',
    'test_recently_viewed.php',
    'test_product_comparison.php',
    'test_cart_system.php',
    'test_coupon_system.php',
    'test_checkout_flow.php',
    'test_zinipay_integration.php',
    'test_zinipay_verification_webhook.php',
    'test_payment_result_pages.php',
    'test_customer_dashboard.php',
    'test_customer_orders_tracking.php',
    'test_customer_profile_address_security.php',
    'test_reviews_notifications.php',
    'test_admin_order_management.php',
    'test_admin_customer_management.php',
    'test_admin_review_moderation.php',
    'test_admin_promotions_management.php',
    'test_homepage_cms.php',
    'test_banner_management.php',
    'test_email_notifications.php',
    'test_whatsapp_integration.php',
    'test_google_analytics.php',
    'test_seo_system.php',
    'test_admin_dashboard.php',
    'test_admin_reports.php',
    'test_admin_settings.php',
    'test_customer_journey_flow.php',
    'test_admin_flow.php',
    'test_responsive_system.php',
    'test_edge_cases_system.php',
    'test_production_config.php',
    'test_backup_recovery.php',
    'test_code_cleanup.php',
    'test_final_production_qa.php',
];

echo "======================================================\n";
echo " RUNNING COMPREHENSIVE REGRESSION SUITE (52 SUITES)   \n";
echo "======================================================\n\n";

$allPassed = true;
$results = [];

foreach ($tests as $test) {
    $cmd = 'php ' . escapeshellarg(__DIR__ . '/' . $test);
    $output = [];
    $exitCode = 0;
    exec($cmd, $output, $exitCode);

    if ($exitCode === 0) {
        echo "  [PASS] {$test}\n";
        $results[$test] = true;
    } else {
        echo "  [FAIL] {$test} (Exit Code: {$exitCode})\n";
        echo "         " . implode("\n         ", array_slice($output, -6)) . "\n";
        $results[$test] = false;
        $allPassed = false;
    }
}

echo "\n======================================================\n";
if ($allPassed) {
    echo " >>> 100% GREEN! ALL " . count($tests) . " TEST SUITES PASSED! <<<\n";
    echo "======================================================\n\n";
    exit(0);
} else {
    echo " >>> FAILURES ENCOUNTERED IN TEST RUNNER <<<\n";
    echo "======================================================\n\n";
    exit(1);
}
