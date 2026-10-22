<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\TopCategory;
use PDO;

class TopCategoryRepository extends BaseRepository
{
    protected string $table = 'top_categories';
    protected ?string $modelClass = TopCategory::class;

    /**
     * Retrieve all top category cards (up to 4) with their associated category metadata.
     *
     * @return TopCategory[]
     */
    public function getAll(): array
    {
        $db = $this->getConnection();
        $sql = "SELECT tc.*, c.name AS category_name, c.slug AS category_slug, c.status AS category_status
                FROM `{$this->table}` tc
                LEFT JOIN `categories` c ON tc.category_id = c.id
                ORDER BY tc.sort_order ASC, tc.id ASC";

        $stmt = $db->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return array_map(fn($row) => new TopCategory($row), $rows);
    }

    /**
     * Retrieve active top categories for the storefront homepage (maximum 4 cards).
     *
     * @param int $limit
     * @return TopCategory[]
     */
    public function getActive(int $limit = 4): array
    {
        $db = $this->getConnection();
        $sql = "SELECT tc.*, c.name AS category_name, c.slug AS category_slug, c.status AS category_status
                FROM `{$this->table}` tc
                INNER JOIN `categories` c ON tc.category_id = c.id
                WHERE tc.is_active = 1 AND c.status = 'active'
                ORDER BY tc.sort_order ASC, tc.id ASC
                LIMIT :limit";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return array_map(fn($row) => new TopCategory($row), $rows);
    }

    /**
     * Find a single top category card by its ID.
     */
    public function findById(int $id): ?TopCategory
    {
        $db = $this->getConnection();
        $sql = "SELECT tc.*, c.name AS category_name, c.slug AS category_slug, c.status AS category_status
                FROM `{$this->table}` tc
                LEFT JOIN `categories` c ON tc.category_id = c.id
                WHERE tc.id = :id
                LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new TopCategory($row) : null;
    }

    /**
     * Find a single top category card by its slot / sort_order.
     */
    public function findBySlot(int $slot): ?TopCategory
    {
        $db = $this->getConnection();
        $sql = "SELECT tc.*, c.name AS category_name, c.slug AS category_slug, c.status AS category_status
                FROM `{$this->table}` tc
                LEFT JOIN `categories` c ON tc.category_id = c.id
                WHERE tc.sort_order = :slot
                ORDER BY tc.id ASC
                LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute([':slot' => $slot]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new TopCategory($row) : null;
    }

    /**
     * Create a new top category card.
     */
    public function createCard(array $data): int
    {
        $db = $this->getConnection();
        $sql = "INSERT INTO `{$this->table}` 
                (`category_id`, `title`, `subtitle`, `image`, `custom_url`, `sort_order`, `is_active`)
                VALUES (:category_id, :title, :subtitle, :image, :custom_url, :sort_order, :is_active)";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':category_id' => (int) $data['category_id'],
            ':title' => !empty($data['title']) ? trim((string) $data['title']) : null,
            ':subtitle' => !empty($data['subtitle']) ? trim((string) $data['subtitle']) : null,
            ':image' => trim((string) ($data['image'] ?? '')),
            ':custom_url' => !empty($data['custom_url']) ? trim((string) $data['custom_url']) : null,
            ':sort_order' => isset($data['sort_order']) ? (int) $data['sort_order'] : 1,
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * Update an existing top category card.
     */
    public function updateCard(int $id, array $data): bool
    {
        $db = $this->getConnection();
        $sql = "UPDATE `{$this->table}` SET 
                `category_id` = :category_id,
                `title` = :title,
                `subtitle` = :subtitle,
                `image` = :image,
                `custom_url` = :custom_url,
                `sort_order` = :sort_order,
                `is_active` = :is_active
                WHERE `id` = :id";

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':category_id' => (int) $data['category_id'],
            ':title' => !empty($data['title']) ? trim((string) $data['title']) : null,
            ':subtitle' => !empty($data['subtitle']) ? trim((string) $data['subtitle']) : null,
            ':image' => trim((string) ($data['image'] ?? '')),
            ':custom_url' => !empty($data['custom_url']) ? trim((string) $data['custom_url']) : null,
            ':sort_order' => isset($data['sort_order']) ? (int) $data['sort_order'] : 1,
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
    }

    /**
     * Toggle the active status of a top category card.
     */
    public function toggleActive(int $id): bool
    {
        $db = $this->getConnection();
        $sql = "UPDATE `{$this->table}` SET `is_active` = IF(`is_active` = 1, 0, 1) WHERE `id` = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Delete a top category card.
     */
    public function deleteCard(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Count total cards.
     */
    public function countTotal(): int
    {
        $db = $this->getConnection();
        return (int) $db->query("SELECT COUNT(*) FROM `{$this->table}`")->fetchColumn();
    }

    /**
     * Count active cards.
     */
    public function countActive(): int
    {
        $db = $this->getConnection();
        return (int) $db->query("SELECT COUNT(*) FROM `{$this->table}` WHERE `is_active` = 1")->fetchColumn();
    }
}
