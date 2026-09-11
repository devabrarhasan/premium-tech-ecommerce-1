<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ProductSpecification;
use App\Models\SpecificationField;
use App\Models\SpecificationGroup;
use PDO;

class SpecificationRepository extends BaseRepository
{
    protected string $table = 'specification_groups';
    protected ?string $modelClass = SpecificationGroup::class;

    /**
     * Get all specification groups with optional category filtering and field counts.
     */
    public function getAllGroups(?int $categoryId = null, bool $includeGlobal = true): array
    {
        $sql = "SELECT g.*, c.name AS category_name,
                (SELECT COUNT(*) FROM `specification_fields` f WHERE f.group_id = g.id) AS fields_count
                FROM `specification_groups` g
                LEFT JOIN `categories` c ON g.category_id = c.id
                WHERE 1=1";
        $params = [];

        if ($categoryId !== null) {
            if ($includeGlobal) {
                $sql .= " AND (g.category_id = :cat_id OR g.category_id IS NULL)";
            } else {
                $sql .= " AND g.category_id = :cat_id";
            }
            $params['cat_id'] = $categoryId;
        }

        $sql .= " ORDER BY g.category_id IS NULL DESC, c.name ASC, g.sort_order ASC, g.name ASC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new SpecificationGroup($row), $rows);
    }

    /**
     * Find specification group by ID.
     */
    public function findGroup(int $id): ?SpecificationGroup
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT g.*, c.name AS category_name,
             (SELECT COUNT(*) FROM `specification_fields` f WHERE f.group_id = g.id) AS fields_count
             FROM `specification_groups` g
             LEFT JOIN `categories` c ON g.category_id = c.id
             WHERE g.id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new SpecificationGroup($row) : null;
    }

    /**
     * Create a specification group.
     */
    public function createGroup(array $data): int|string
    {
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO `specification_groups` (`category_id`, `name`, `sort_order`) 
             VALUES (:cat_id, :name, :sort)"
        );
        $stmt->execute([
            'cat_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'sort' => $data['sort_order'] ?? 0,
        ]);

        return $this->getConnection()->lastInsertId();
    }

    /**
     * Update a specification group.
     */
    public function updateGroup(int $id, array $data): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `specification_groups` SET `category_id` = :cat_id, `name` = :name, `sort_order` = :sort 
             WHERE `id` = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'cat_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'sort' => $data['sort_order'] ?? 0,
        ]);
    }

    /**
     * Delete specification group (cascade will delete its fields).
     */
    public function deleteGroup(int $id): bool
    {
        $stmt = $this->getConnection()->prepare("DELETE FROM `specification_groups` WHERE `id` = :id");
        return $stmt->execute(['id' => $id]);
    }

    // ----------------------------------------------------
    // Specification Fields
    // ----------------------------------------------------

    /**
     * Get all fields belonging to a specific group.
     */
    public function getFieldsByGroup(int $groupId): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT f.*, g.name AS group_name, g.category_id, c.name AS category_name
             FROM `specification_fields` f
             JOIN `specification_groups` g ON f.group_id = g.id
             LEFT JOIN `categories` c ON g.category_id = c.id
             WHERE f.group_id = :group_id
             ORDER BY f.sort_order ASC, f.name ASC"
        );
        $stmt->execute(['group_id' => $groupId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new SpecificationField($row), $rows);
    }

    /**
     * Find a specification field by ID.
     */
    public function findField(int $id): ?SpecificationField
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT f.*, g.name AS group_name, g.category_id, c.name AS category_name
             FROM `specification_fields` f
             JOIN `specification_groups` g ON f.group_id = g.id
             LEFT JOIN `categories` c ON g.category_id = c.id
             WHERE f.id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new SpecificationField($row) : null;
    }

    /**
     * Create a specification field.
     */
    public function createField(array $data): int|string
    {
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO `specification_fields` (`group_id`, `name`, `field_type`, `options`, `unit`, `is_filterable`, `sort_order`)
             VALUES (:group_id, :name, :field_type, :options, :unit, :is_filterable, :sort_order)"
        );
        $stmt->execute([
            'group_id' => (int) $data['group_id'],
            'name' => trim((string) $data['name']),
            'field_type' => $data['field_type'] ?? 'text',
            'options' => !empty($data['options']) ? trim((string) $data['options']) : null,
            'unit' => !empty($data['unit']) ? trim((string) $data['unit']) : null,
            'is_filterable' => !empty($data['is_filterable']) ? 1 : 0,
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ]);

        return $this->getConnection()->lastInsertId();
    }

    /**
     * Update a specification field.
     */
    public function updateField(int $id, array $data): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `specification_fields` 
             SET `group_id` = :group_id, `name` = :name, `field_type` = :field_type, 
                 `options` = :options, `unit` = :unit, `is_filterable` = :is_filterable, `sort_order` = :sort_order
             WHERE `id` = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'group_id' => (int) $data['group_id'],
            'name' => trim((string) $data['name']),
            'field_type' => $data['field_type'] ?? 'text',
            'options' => !empty($data['options']) ? trim((string) $data['options']) : null,
            'unit' => !empty($data['unit']) ? trim((string) $data['unit']) : null,
            'is_filterable' => !empty($data['is_filterable']) ? 1 : 0,
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ]);
    }

    /**
     * Delete a specification field.
     */
    public function deleteField(int $id): bool
    {
        $stmt = $this->getConnection()->prepare("DELETE FROM `specification_fields` WHERE `id` = :id");
        return $stmt->execute(['id' => $id]);
    }

    // ----------------------------------------------------
    // Dynamic Category Template Mapping
    // ----------------------------------------------------

    /**
     * Get complete specification template (groups and nested fields) for a category.
     */
    public function getTemplateForCategory(?int $categoryId): array
    {
        $groups = $this->getAllGroups($categoryId, true);

        $template = [];
        foreach ($groups as $group) {
            $fields = $this->getFieldsByGroup((int) $group->id);
            $groupData = $group->toArray();
            $groupData['fields'] = array_map(fn(SpecificationField $f) => $f->toArray(), $fields);
            $template[] = $groupData;
        }

        return $template;
    }

    // ----------------------------------------------------
    // Product Specifications Management
    // ----------------------------------------------------

    /**
     * Get all assigned specifications for a product.
     */
    public function getProductSpecifications(int $productId): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT ps.*, f.name AS field_name, f.field_type, f.unit, g.name AS group_name, g.id AS group_id, g.sort_order AS group_sort
             FROM `product_specifications` ps
             JOIN `specification_fields` f ON ps.field_id = f.id
             JOIN `specification_groups` g ON f.group_id = g.id
             WHERE ps.product_id = :pid
             ORDER BY g.sort_order ASC, f.sort_order ASC"
        );
        $stmt->execute(['pid' => $productId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new ProductSpecification($row), $rows);
    }

    /**
     * Upsert a specification value for a product.
     */
    public function saveProductSpecification(int $productId, int $fieldId, string $value): bool
    {
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO `product_specifications` (`product_id`, `field_id`, `value`)
             VALUES (:pid, :fid, :val)
             ON DUPLICATE KEY UPDATE `value` = :val2"
        );
        return $stmt->execute([
            'pid' => $productId,
            'fid' => $fieldId,
            'val' => $value,
            'val2' => $value,
        ]);
    }

    /**
     * Delete all specifications assigned to a product.
     */
    public function deleteProductSpecifications(int $productId): bool
    {
        $stmt = $this->getConnection()->prepare("DELETE FROM `product_specifications` WHERE `product_id` = :pid");
        return $stmt->execute(['pid' => $productId]);
    }
}
