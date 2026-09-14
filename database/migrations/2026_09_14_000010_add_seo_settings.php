<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $settings = [
            [
                'group' => 'seo',
                'key' => 'site_title',
                'value' => 'TechStore — Flagship Audio & Premium Tech',
            ],
            [
                'group' => 'seo',
                'key' => 'meta_description',
                'value' => 'Premium high-performance technology store. Shop flagship laptops, smartphones, acoustics, and accessories with official warranty and rapid delivery.',
            ],
            [
                'group' => 'seo',
                'key' => 'google_verification_code',
                'value' => 'google-site-verification-premium-tech-token',
            ],
            [
                'group' => 'seo',
                'key' => 'canonical_base_url',
                'value' => 'http://localhost/premium-tech-ecommerce-1',
            ],
            [
                'group' => 'seo',
                'key' => 'og_default_image',
                'value' => '/assets/images/og-default.jpg',
            ],
            [
                'group' => 'seo',
                'key' => 'robots_indexing',
                'value' => 'index, follow',
            ],
        ];

        $stmt = $db->prepare("INSERT IGNORE INTO `settings` (`group`, `key`, `value`) VALUES (:group, :key, :value)");

        foreach ($settings as $setting) {
            $stmt->execute([
                'group' => $setting['group'],
                'key' => $setting['key'],
                'value' => $setting['value'],
            ]);
        }
    }

    public function down(PDO $db): void
    {
        $db->exec("DELETE FROM `settings` WHERE `group` = 'seo' AND `key` IN (
            'site_title', 'meta_description', 'google_verification_code', 'canonical_base_url', 'og_default_image', 'robots_indexing'
        )");
    }
};
