<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $settings = [
            [
                'group' => 'social',
                'key' => 'whatsapp_number',
                'value' => '+880 1700-000000',
            ],
            [
                'group' => 'social',
                'key' => 'whatsapp_enabled',
                'value' => '1',
            ],
            [
                'group' => 'social',
                'key' => 'whatsapp_default_message',
                'value' => 'Hello, I have an inquiry regarding Premium Tech Store.',
            ],
            [
                'group' => 'social',
                'key' => 'whatsapp_support_name',
                'value' => 'TechStore Concierge',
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
        $db->exec("DELETE FROM `settings` WHERE `group` = 'social' AND `key` LIKE 'whatsapp_%'");
    }
};
