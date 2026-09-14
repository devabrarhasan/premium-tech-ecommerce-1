<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $settings = [
            [
                'group' => 'seo',
                'key' => 'analytics_id',
                'value' => 'G-PREMIUMTECH',
            ],
            [
                'group' => 'seo',
                'key' => 'analytics_enabled',
                'value' => '1',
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
        $db->exec("DELETE FROM `settings` WHERE `group` = 'seo' AND `key` IN ('analytics_id', 'analytics_enabled')");
    }
};
