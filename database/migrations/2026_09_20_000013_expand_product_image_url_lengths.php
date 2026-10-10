<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $db->exec("ALTER TABLE `product_images` MODIFY `image_path` VARCHAR(1000) NOT NULL");
        $db->exec("ALTER TABLE `products` MODIFY `thumbnail` VARCHAR(1000) NULL");
    }

    public function down(PDO $db): void
    {
        $db->exec("ALTER TABLE `product_images` MODIFY `image_path` VARCHAR(255) NOT NULL");
        $db->exec("ALTER TABLE `products` MODIFY `thumbnail` VARCHAR(255) NULL");
    }
};
