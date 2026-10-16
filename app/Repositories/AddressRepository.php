<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\Address;
use PDO;

class AddressRepository extends BaseRepository
{
    protected string $table = 'customer_addresses';
    protected ?string $modelClass = Address::class;

    public function __construct(?PDO $db = null)
    {
        parent::__construct($db ?? Database::getConnection());
    }

    /**
     * Get all saved addresses for a specific customer.
     *
     * @param int $userId
     * @return array<array<string, mixed>>
     */
    public function getByUserId(int $userId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `{$this->table}`
            WHERE `user_id` = :uid
            ORDER BY `is_default` DESC, `id` DESC
        ");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find an address belonging to a user by ID.
     *
     * @param int $id
     * @param int $userId
     * @return array|null
     */
    public function findByIdAndUser(int $id, int $userId): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `{$this->table}`
            WHERE `id` = :id AND `user_id` = :uid
            LIMIT 1
        ");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get the default shipping address for a customer.
     *
     * @param int $userId
     * @return array|null
     */
    public function getDefaultByUserId(int $userId): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `{$this->table}`
            WHERE `user_id` = :uid AND `is_default` = 1
            LIMIT 1
        ");
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            // Fallback to first available address if no default marked
            $fallbackStmt = $db->prepare("
                SELECT * FROM `{$this->table}`
                WHERE `user_id` = :uid
                ORDER BY `id` ASC LIMIT 1
            ");
            $fallbackStmt->execute(['uid' => $userId]);
            $row = $fallbackStmt->fetch(PDO::FETCH_ASSOC);
        }

        return $row ?: null;
    }

    /**
     * Create a new address conforming to BaseRepository signature.
     *
     * @param array $data
     * @return int|string
     */
    public function create(array $data): int|string
    {
        $userId = (int) ($data['user_id'] ?? 0);
        return $this->createForUser($userId, $data);
    }

    /**
     * Create a new address for a specific customer.
     *
     * @param int $userId
     * @param array $data
     * @return int
     */
    public function createForUser(int $userId, array $data): int
    {
        $db = $this->getConnection();

        // Check if customer has any existing addresses
        $countStmt = $db->prepare("SELECT COUNT(*) FROM `{$this->table}` WHERE `user_id` = :uid");
        $countStmt->execute(['uid' => $userId]);
        $existingCount = (int) $countStmt->fetchColumn();

        $isDefault = !empty($data['is_default']) || $existingCount === 0 ? 1 : 0;

        if ($isDefault === 1) {
            $clearStmt = $db->prepare("UPDATE `{$this->table}` SET `is_default` = 0 WHERE `user_id` = :uid");
            $clearStmt->execute(['uid' => $userId]);
        }

        $stmt = $db->prepare("
            INSERT INTO `{$this->table}` (
                `user_id`, `name`, `phone`, `division`, `district`, `area`, `address`, `description`, `type`, `is_default`, `created_at`
            ) VALUES (
                :uid, :name, :phone, :division, :district, :area, :address, :description, :type, :is_default, NOW()
            )
        ");

        $stmt->execute([
            'uid' => $userId,
            'name' => trim((string) ($data['name'] ?? '')),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'division' => !empty($data['division']) ? trim((string) $data['division']) : null,
            'district' => trim((string) ($data['district'] ?? 'Dhaka')),
            'area' => !empty($data['area']) ? trim((string) $data['area']) : null,
            'address' => trim((string) ($data['address'] ?? '')),
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'type' => in_array($data['type'] ?? '', ['home', 'office', 'other']) ? $data['type'] : 'home',
            'is_default' => $isDefault,
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * Update an address conforming to BaseRepository signature.
     *
     * @param int|string $id
     * @param array $data
     * @return bool
     */
    public function update(int|string $id, array $data): bool
    {
        if (isset($data['user_id'])) {
            return $this->updateForUser((int) $id, (int) $data['user_id'], $data);
        }
        return parent::update($id, $data);
    }

    /**
     * Update an existing address for a specific customer.
     *
     * @param int $id
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateForUser(int $id, int $userId, array $data): bool
    {
        $db = $this->getConnection();

        $existing = $this->findByIdAndUser($id, $userId);
        if (!$existing) {
            return false;
        }

        $isDefault = isset($data['is_default']) ? (!empty($data['is_default']) ? 1 : 0) : (int) $existing['is_default'];

        if ($isDefault === 1) {
            $clearStmt = $db->prepare("UPDATE `{$this->table}` SET `is_default` = 0 WHERE `user_id` = :uid");
            $clearStmt->execute(['uid' => $userId]);
        }

        $stmt = $db->prepare("
            UPDATE `{$this->table}` SET
                `name` = :name,
                `phone` = :phone,
                `division` = :division,
                `district` = :district,
                `area` = :area,
                `address` = :address,
                `description` = :description,
                `type` = :type,
                `is_default` = :is_default,
                `updated_at` = NOW()
            WHERE `id` = :id AND `user_id` = :uid
        ");

        return $stmt->execute([
            'name' => trim((string) ($data['name'] ?? $existing['name'])),
            'phone' => trim((string) ($data['phone'] ?? $existing['phone'])),
            'division' => isset($data['division']) ? trim((string) $data['division']) : $existing['division'],
            'district' => trim((string) ($data['district'] ?? $existing['district'])),
            'area' => isset($data['area']) ? trim((string) $data['area']) : $existing['area'],
            'address' => trim((string) ($data['address'] ?? $existing['address'])),
            'description' => isset($data['description']) ? (!empty(trim((string) $data['description'])) ? trim((string) $data['description']) : null) : ($existing['description'] ?? null),
            'type' => in_array($data['type'] ?? '', ['home', 'office', 'other']) ? $data['type'] : ($existing['type'] ?? 'home'),
            'is_default' => $isDefault,
            'id' => $id,
            'uid' => $userId,
        ]);
    }

    /**
     * Delete an address conforming to BaseRepository signature.
     *
     * @param int|string $id
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        return parent::delete($id);
    }

    /**
     * Delete an address for a specific user with default re-assignment.
     *
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $db = $this->getConnection();

        $existing = $this->findByIdAndUser($id, $userId);
        if (!$existing) {
            return false;
        }

        $wasDefault = (int) $existing['is_default'] === 1;

        $stmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id AND `user_id` = :uid");
        $deleted = $stmt->execute(['id' => $id, 'uid' => $userId]);

        // If the deleted address was default, promote the first remaining address to default
        if ($deleted && $wasDefault) {
            $promoteStmt = $db->prepare("
                UPDATE `{$this->table}` SET `is_default` = 1
                WHERE `user_id` = :uid
                ORDER BY `id` DESC LIMIT 1
            ");
            $promoteStmt->execute(['uid' => $userId]);
        }

        return $deleted;
    }

    /**
     * Set an address as the default address.
     *
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function setDefault(int $id, int $userId): bool
    {
        $db = $this->getConnection();

        $existing = $this->findByIdAndUser($id, $userId);
        if (!$existing) {
            return false;
        }

        $clearStmt = $db->prepare("UPDATE `{$this->table}` SET `is_default` = 0 WHERE `user_id` = :uid");
        $clearStmt->execute(['uid' => $userId]);

        $setStmt = $db->prepare("UPDATE `{$this->table}` SET `is_default` = 1, `updated_at` = NOW() WHERE `id` = :id AND `user_id` = :uid");
        return $setStmt->execute(['id' => $id, 'uid' => $userId]);
    }
}
