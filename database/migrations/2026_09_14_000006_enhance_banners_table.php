<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // Check if position column already exists
        $columns = $db->query("DESCRIBE `banners`")->fetchAll(PDO::FETCH_COLUMN);

        if (!in_array('position', $columns, true)) {
            $db->exec("ALTER TABLE `banners` ADD COLUMN `position` VARCHAR(50) NOT NULL DEFAULT 'homepage' AFTER `status`;");
            $db->exec("ALTER TABLE `banners` ADD INDEX `idx_banners_position` (`position`);");
        }
    }

    public function down(PDO $db): void
    {
        $columns = $db->query("DESCRIBE `banners`")->fetchAll(PDO::FETCH_COLUMN);

        if (in_array('position', $columns, true)) {
            $db->exec("ALTER TABLE `banners` DROP COLUMN `position`;");
        }
    }
};
