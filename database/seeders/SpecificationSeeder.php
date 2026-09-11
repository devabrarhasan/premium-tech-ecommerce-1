<?php

declare(strict_types=1);

use App\Core\Seeder;

class SpecificationSeeder extends Seeder
{
    public function run(PDO $db): void
    {
        // 1. Seed Global Warranty Group & Fields
        $stmt = $db->prepare("SELECT id FROM `specification_groups` WHERE `name` = 'Warranty & General' AND `category_id` IS NULL LIMIT 1");
        $stmt->execute();
        $globalGroupId = $stmt->fetchColumn();

        if (!$globalGroupId) {
            $stmt = $db->prepare("INSERT INTO `specification_groups` (`category_id`, `name`, `sort_order`) VALUES (NULL, 'Warranty & General', 99)");
            $stmt->execute();
            $globalGroupId = $db->lastInsertId();

            $fieldStmt = $db->prepare("INSERT INTO `specification_fields` (`group_id`, `name`, `field_type`, `options`, `unit`, `is_filterable`, `sort_order`) VALUES (:gid, :name, :ft, :opt, :unit, :filt, :sort)");
            $fieldStmt->execute([
                'gid' => $globalGroupId,
                'name' => 'Warranty Period',
                'ft' => 'select',
                'opt' => '1 Year Official, 2 Years Official, 3 Years Official, No Warranty',
                'unit' => null,
                'filt' => 1,
                'sort' => 1,
            ]);
            $fieldStmt->execute([
                'gid' => $globalGroupId,
                'name' => 'Country of Origin',
                'ft' => 'text',
                'opt' => null,
                'unit' => null,
                'filt' => 0,
                'sort' => 2,
            ]);
        }
    }
}
