<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $cols = $db->query("SHOW COLUMNS FROM `products`")->fetchAll(PDO::FETCH_COLUMN);

        if (!in_array('colors', $cols, true)) {
            $db->exec("ALTER TABLE `products` ADD COLUMN `colors` LONGTEXT NULL AFTER `description`");
        }

        if (!in_array('video', $cols, true)) {
            $db->exec("ALTER TABLE `products` ADD COLUMN `video` VARCHAR(255) NULL AFTER `thumbnail`");
        }

        $uploadDirProducts = ROOT_PATH . '/public/uploads/products';
        $uploadDirVideos = ROOT_PATH . '/public/uploads/products/videos';

        if (!is_dir($uploadDirProducts)) {
            mkdir($uploadDirProducts, 0755, true);
        }
        if (!is_dir($uploadDirVideos)) {
            mkdir($uploadDirVideos, 0755, true);
        }
    }

    public function down(PDO $db): void
    {
        $cols = $db->query("SHOW COLUMNS FROM `products`")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('video', $cols, true)) {
            $db->exec("ALTER TABLE `products` DROP COLUMN `video`");
        }
        if (in_array('colors', $cols, true)) {
            $db->exec("ALTER TABLE `products` DROP COLUMN `colors`");
        }
    }
};
