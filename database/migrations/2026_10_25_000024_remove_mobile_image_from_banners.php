<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $columns = $db->query("DESCRIBE `banners`")->fetchAll(PDO::FETCH_COLUMN);

        if (in_array('mobile_image', $columns, true)) {
            $db->exec("ALTER TABLE `banners` DROP COLUMN `mobile_image`;");
        }
    }

    public function down(PDO $db): void
    {
        $columns = $db->query("DESCRIBE `banners`")->fetchAll(PDO::FETCH_COLUMN);

        if (!in_array('mobile_image', $columns, true)) {
            $db->exec("ALTER TABLE `banners` ADD COLUMN `mobile_image` VARCHAR(255) NULL AFTER `desktop_image`;");
        }
    }
};
