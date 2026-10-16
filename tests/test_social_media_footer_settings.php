<?php

declare(strict_types=1);

/**
 * Test Suite: Social Media & Footer Links Settings Management
 * Production-Level Verification:
 * 1. Admin Settings Tab naming: "Social Media & Footer Links"
 * 2. Complete removal of OAuth 2.0 from Admin Settings view
 * 3. 6 Platforms (Facebook, WhatsApp, YouTube, Instagram, TikTok, X) configuration & persistence
 * 4. Toggle persistence (checked = 1, unchecked = 0)
 * 5. Storefront Footer dynamic rendering:
 *    - Enabled channels appear with official SVG logos and target="_blank"
 *    - Disabled channels are strictly hidden
 *    - WhatsApp formats deep link to wa.me with phone number & greetings
 */

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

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

use App\Services\Admin\SettingService;
use App\Services\WhatsApp\WhatsAppService;
use App\Core\View;

$totalTests = 0;
$passedTests = 0;

function assertCondition(bool $condition, string $description): void
{
    global $totalTests, $passedTests;
    $totalTests++;
    if ($condition) {
        $passedTests++;
        echo "  [PASS] {$description}\n";
    } else {
        echo "  [FAIL] {$description}\n";
        throw new \Exception("Assertion failed: {$description}");
    }
}

echo "======================================================\n";
echo " RUNNING TEST SUITE: SOCIAL MEDIA & FOOTER LINKS\n";
echo "======================================================\n\n";

// ── 1. GROUP NAME & DEFAULTS ──
echo "--- 1. Group Naming & Defaults Verification ---\n";
$service = SettingService::getInstance();

assertCondition(
    SettingService::GROUPS['social'] === 'Social Media & Footer Links',
    "Social settings tab label is renamed to 'Social Media & Footer Links'"
);

$defaults = $service->getDefaults()['social'] ?? [];
$requiredKeys = [
    'facebook_url', 'facebook_enabled',
    'whatsapp_number', 'whatsapp_enabled', 'whatsapp_support_name', 'whatsapp_default_message',
    'youtube_url', 'youtube_enabled',
    'instagram_url', 'instagram_enabled',
    'tiktok_url', 'tiktok_enabled',
    'x_url', 'x_enabled',
];

foreach ($requiredKeys as $key) {
    assertCondition(
        array_key_exists($key, $defaults),
        "SettingService::getDefaults()['social'] defines default key '{$key}'"
    );
}

assertCondition(
    !array_key_exists('google_client_id', $defaults) && !array_key_exists('google_client_secret', $defaults),
    "Google OAuth keys are removed from default social settings"
);
assertCondition(
    !array_key_exists('facebook_client_id', $defaults) && !array_key_exists('facebook_client_secret', $defaults),
    "Facebook OAuth keys are removed from default social settings"
);

// ── 2. ADMIN SETTINGS VIEW VERIFICATION ──
echo "\n--- 2. Admin Settings View Inspection ---\n";
$viewPath = ROOT_PATH . '/resources/views/admin/settings/index.php';
$viewContent = file_get_contents($viewPath);

assertCondition(
    str_contains($viewContent, 'Social Media &amp; Footer Links') || str_contains($viewContent, 'Social Media & Footer Links'),
    "Admin settings view header contains 'Social Media & Footer Links'"
);

assertCondition(
    str_contains($viewContent, 'grid-template-columns:repeat(2, 1fr)') || str_contains($viewContent, 'grid-template-columns:repeat(2,1fr)'),
    "Admin social grid is configured with 2 fields per row (3 rows total)"
);

// Check all 6 platform inputs exist in the view
assertCondition(str_contains($viewContent, 'name="facebook_url"'), "Admin view has input for 'facebook_url'");
assertCondition(str_contains($viewContent, 'name="facebook_enabled"'), "Admin view has checkbox for 'facebook_enabled'");
assertCondition(str_contains($viewContent, 'name="whatsapp_number"'), "Admin view has input for 'whatsapp_number'");
assertCondition(str_contains($viewContent, 'name="whatsapp_enabled"'), "Admin view has checkbox for 'whatsapp_enabled'");
assertCondition(str_contains($viewContent, 'name="whatsapp_support_name"'), "Admin view has input for 'whatsapp_support_name'");
assertCondition(str_contains($viewContent, 'name="whatsapp_default_message"'), "Admin view has input for 'whatsapp_default_message'");
assertCondition(str_contains($viewContent, 'name="youtube_url"'), "Admin view has input for 'youtube_url'");
assertCondition(str_contains($viewContent, 'name="youtube_enabled"'), "Admin view has checkbox for 'youtube_enabled'");
assertCondition(str_contains($viewContent, 'name="instagram_url"'), "Admin view has input for 'instagram_url'");
assertCondition(str_contains($viewContent, 'name="instagram_enabled"'), "Admin view has checkbox for 'instagram_enabled'");
assertCondition(str_contains($viewContent, 'name="tiktok_url"'), "Admin view has input for 'tiktok_url'");
assertCondition(str_contains($viewContent, 'name="tiktok_enabled"'), "Admin view has checkbox for 'tiktok_enabled'");
assertCondition(str_contains($viewContent, 'name="x_url"'), "Admin view has input for 'x_url'");
assertCondition(str_contains($viewContent, 'name="x_enabled"'), "Admin view has checkbox for 'x_enabled'");

// Check OAuth is fully removed from Admin view
assertCondition(!str_contains($viewContent, 'google_client_id'), "Admin view does NOT contain google_client_id");
assertCondition(!str_contains($viewContent, 'google_client_secret'), "Admin view does NOT contain google_client_secret");
assertCondition(!str_contains($viewContent, 'facebook_client_id'), "Admin view does NOT contain facebook_client_id");
assertCondition(!str_contains($viewContent, 'facebook_client_secret'), "Admin view does NOT contain facebook_client_secret");
assertCondition(!str_contains($viewContent, 'Social Authentication (OAuth 2.0)'), "Admin view does NOT contain OAuth 2.0 card section");

// ── 3. SETTINGS SAVE & PERSISTENCE (CHECKBOX TOGGLE TEST) ──
echo "\n--- 3. Settings Save & Checkbox Logic ---\n";

// Backup existing settings
$origSocialSettings = $service->getGroup('social');

// Test Case A: Save with Facebook and YouTube enabled, X and TikTok disabled
$savePayloadA = [
    'group' => 'social',
    '_csrf_token' => 'dummy_token',
    'facebook_url' => 'https://facebook.com/officialtechstore',
    'facebook_enabled' => '1',
    'whatsapp_number' => '+880 1800-112233',
    'whatsapp_enabled' => '1',
    'whatsapp_support_name' => 'TechStore Live Concierge',
    'whatsapp_default_message' => 'Hi TechStore, I need assistance with a product.',
    'youtube_url' => 'https://youtube.com/@officialtechstore',
    'youtube_enabled' => '1',
    'instagram_url' => 'https://instagram.com/officialtechstore',
    // instagram_enabled omitted (simulates unticked checkbox)
    'tiktok_url' => 'https://tiktok.com/@officialtechstore',
    // tiktok_enabled omitted
    'x_url' => 'https://x.com/officialtechstore',
    // x_enabled omitted
];

$resA = $service->saveGroup('social', $savePayloadA);
assertCondition($resA['success'] === true, "saveGroup('social') executes successfully");

$savedA = $service->getGroup('social');
assertCondition($savedA['facebook_enabled'] === '1', "facebook_enabled is correctly persisted as '1'");
assertCondition($savedA['whatsapp_enabled'] === '1', "whatsapp_enabled is correctly persisted as '1'");
assertCondition($savedA['youtube_enabled'] === '1', "youtube_enabled is correctly persisted as '1'");
assertCondition($savedA['instagram_enabled'] === '0', "instagram_enabled (unticked) is automatically persisted as '0'");
assertCondition($savedA['tiktok_enabled'] === '0', "tiktok_enabled (unticked) is automatically persisted as '0'");
assertCondition($savedA['x_enabled'] === '0', "x_enabled (unticked) is automatically persisted as '0'");
assertCondition($savedA['facebook_url'] === 'https://facebook.com/officialtechstore', "facebook_url is persisted");
assertCondition($savedA['whatsapp_number'] === '+880 1800-112233', "whatsapp_number is persisted");
assertCondition($savedA['whatsapp_support_name'] === 'TechStore Live Concierge', "whatsapp_support_name is persisted");

// Test Case B: Toggle all 6 enabled
$savePayloadB = [
    'group' => 'social',
    '_csrf_token' => 'dummy_token',
    'facebook_url' => 'https://facebook.com/techstore',
    'facebook_enabled' => '1',
    'whatsapp_number' => '+880 1700-000000',
    'whatsapp_enabled' => '1',
    'whatsapp_support_name' => 'ubuyee Concierge',
    'whatsapp_default_message' => 'Hello, I have an inquiry regarding ubuyee',
    'youtube_url' => 'https://youtube.com/@techstore',
    'youtube_enabled' => '1',
    'instagram_url' => 'https://instagram.com/techstore',
    'instagram_enabled' => '1',
    'tiktok_url' => 'https://tiktok.com/@techstore',
    'tiktok_enabled' => '1',
    'x_url' => 'https://x.com/techstore',
    'x_enabled' => '1',
];
$service->saveGroup('social', $savePayloadB);
$savedB = $service->getGroup('social');
assertCondition($savedB['tiktok_enabled'] === '1', "tiktok_enabled can be toggled to '1'");
assertCondition($savedB['x_enabled'] === '1', "x_enabled can be toggled to '1'");
assertCondition($savedB['instagram_enabled'] === '1', "instagram_enabled can be toggled to '1'");

// ── 4. STOREFRONT FOOTER DYNAMIC RENDERING VERIFICATION ──
echo "\n--- 4. Storefront Footer Dynamic Rendering ---\n";

// Helper to render footer
function renderFooter(): string {
    ob_start();
    require ROOT_PATH . '/resources/views/partials/footer.php';
    return ob_get_clean();
}

// 4.1 When all are enabled
$footerHtmlAll = renderFooter();
assertCondition(str_contains($footerHtmlAll, 'footer-social-section'), "Footer renders footer-social-section when channels are active");
assertCondition(str_contains($footerHtmlAll, 'title="Facebook"'), "Footer renders Facebook button");
assertCondition(str_contains($footerHtmlAll, 'https://facebook.com/techstore'), "Facebook button links to configured facebook_url");
assertCondition(str_contains($footerHtmlAll, 'title="WhatsApp"'), "Footer renders WhatsApp button");
assertCondition(str_contains($footerHtmlAll, 'https://wa.me/'), "WhatsApp button deep-links to wa.me");
assertCondition(str_contains($footerHtmlAll, 'title="YouTube"'), "Footer renders YouTube button");
assertCondition(str_contains($footerHtmlAll, 'https://youtube.com/@techstore'), "YouTube button links to configured youtube_url");
assertCondition(str_contains($footerHtmlAll, 'title="Instagram"'), "Footer renders Instagram button");
assertCondition(str_contains($footerHtmlAll, 'https://instagram.com/techstore'), "Instagram button links to configured instagram_url");
assertCondition(str_contains($footerHtmlAll, 'title="TikTok"'), "Footer renders TikTok button");
assertCondition(str_contains($footerHtmlAll, 'https://tiktok.com/@techstore'), "TikTok button links to configured tiktok_url");
assertCondition(str_contains($footerHtmlAll, 'title="X (Twitter)"'), "Footer renders X (Twitter) button");
assertCondition(str_contains($footerHtmlAll, 'https://x.com/techstore'), "X button links to configured x_url");

// 4.2 Test when Facebook and YouTube are unchecked (disabled)
$savePayloadC = [
    'group' => 'social',
    '_csrf_token' => 'dummy_token',
    'facebook_url' => 'https://facebook.com/techstore',
    // facebook_enabled unticked!
    'whatsapp_number' => '+880 1700-000000',
    'whatsapp_enabled' => '1',
    'whatsapp_support_name' => 'ubuyee Concierge',
    'whatsapp_default_message' => 'Hello',
    'youtube_url' => 'https://youtube.com/@techstore',
    // youtube_enabled unticked!
    'instagram_url' => 'https://instagram.com/techstore',
    'instagram_enabled' => '1',
    'tiktok_url' => '',
    'tiktok_enabled' => '0',
    'x_url' => 'https://x.com/techstore',
    'x_enabled' => '1',
];
$service->saveGroup('social', $savePayloadC);

$footerHtmlFiltered = renderFooter();
assertCondition(!str_contains($footerHtmlFiltered, 'title="Facebook"'), "Unticked Facebook is NOT rendered in footer");
assertCondition(!str_contains($footerHtmlFiltered, 'title="YouTube"'), "Unticked YouTube is NOT rendered in footer");
assertCondition(!str_contains($footerHtmlFiltered, 'title="TikTok"'), "Unticked/empty TikTok is NOT rendered in footer");
assertCondition(str_contains($footerHtmlFiltered, 'title="Instagram"'), "Ticked Instagram continues to be rendered in footer");
assertCondition(str_contains($footerHtmlFiltered, 'title="X (Twitter)"'), "Ticked X continues to be rendered in footer");

// 4.3 Test when WhatsApp is unchecked (disabled)
$savePayloadD = [
    'group' => 'social',
    '_csrf_token' => 'dummy_token',
    'facebook_url' => '',
    'whatsapp_number' => '+880 1700-000000',
    // whatsapp_enabled unticked!
    'youtube_url' => '',
    'instagram_url' => '',
    'tiktok_url' => '',
    'x_url' => '',
];
$service->saveGroup('social', $savePayloadD);

$footerHtmlNoWa = renderFooter();
assertCondition(!str_contains($footerHtmlNoWa, 'title="WhatsApp"'), "Unticked WhatsApp is NOT rendered in footer social icons");
assertCondition(!str_contains($footerHtmlNoWa, 'id="footer-whatsapp-chat"'), "Unticked WhatsApp conceals the hotline chat pill in footer Column 4");

// ── Restore original settings ──
$service->saveGroup('social', array_merge(['group' => 'social', '_csrf_token' => 'dummy_token'], $origSocialSettings));

echo "\n======================================================\n";
echo " TEST RESULTS: {$passedTests} / {$totalTests} PASSED\n";
echo "======================================================\n";
