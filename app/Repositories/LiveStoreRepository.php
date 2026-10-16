<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\LiveStore;
use PDO;

class LiveStoreRepository extends BaseRepository
{
    protected string $table = 'live_stores';
    protected string $primaryKey = 'id';
    protected ?string $modelClass = LiveStore::class;

    /**
     * Get all active stores ordered by sort_order and id.
     */
    public function getAllActive(): array
    {
        $stmt = $this->getConnection()->query(
            "SELECT * FROM {$this->table} WHERE `status` = 'active' ORDER BY `sort_order` ASC, `id` ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Alias for getAllActive() to ensure full interoperability.
     */
    public function getActiveStores(): array
    {
        return $this->getAllActive();
    }

    /**
     * List stores with filtering (for Admin).
     */
    public function list(array $filters = []): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $searchTerm = '%' . trim((string)$filters['search']) . '%';
            $sql .= " AND (`name` LIKE :search OR `branch_name` LIKE :search OR `address` LIKE :search OR `city` LIKE :search OR `phone` LIKE :search)";
            $params['search'] = $searchTerm;
        }

        if (!empty($filters['status'])) {
            $sql .= " AND `status` = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= " ORDER BY `sort_order` ASC, `id` DESC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a new store.
     */
    public function createStore(array $data): int
    {
        $phone = !empty($data['contact']) ? trim((string)$data['contact']) : (!empty($data['phone']) ? trim((string)$data['phone']) : null);
        $hours = !empty($data['hours']) ? trim((string)$data['hours']) : (!empty($data['operating_hours']) ? trim((string)$data['operating_hours']) : null);

        $stmt = $this->getConnection()->prepare("
            INSERT INTO {$this->table} (
                `name`, `branch_name`, `badge`, `address`, `city`, `phone`, `email`, 
                `operating_hours`, `map_link`, `sort_order`, `status`
            ) VALUES (
                :name, :branch_name, :badge, :address, :city, :phone, :email, 
                :operating_hours, :map_link, :sort_order, :status
            )
        ");

        $stmt->execute([
            'name' => trim((string)($data['name'] ?? '')),
            'branch_name' => !empty($data['branch_name']) ? trim((string)$data['branch_name']) : null,
            'badge' => !empty($data['badge']) ? trim((string)$data['badge']) : 'Live Store',
            'address' => trim((string)($data['address'] ?? '')),
            'city' => !empty($data['city']) ? trim((string)$data['city']) : 'Dhaka',
            'phone' => $phone,
            'email' => !empty($data['email']) ? trim((string)$data['email']) : null,
            'operating_hours' => $hours,
            'map_link' => !empty($data['map_link']) ? trim((string)$data['map_link']) : null,
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'status' => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
        ]);

        return (int) $this->getConnection()->lastInsertId();
    }

    /**
     * Update an existing store.
     */
    public function updateStore(int $id, array $data): bool
    {
        $phone = !empty($data['contact']) ? trim((string)$data['contact']) : (!empty($data['phone']) ? trim((string)$data['phone']) : null);
        $hours = !empty($data['hours']) ? trim((string)$data['hours']) : (!empty($data['operating_hours']) ? trim((string)$data['operating_hours']) : null);

        $stmt = $this->getConnection()->prepare("
            UPDATE {$this->table} SET
                `name` = :name,
                `branch_name` = :branch_name,
                `badge` = :badge,
                `address` = :address,
                `city` = :city,
                `phone` = :phone,
                `email` = :email,
                `operating_hours` = :operating_hours,
                `map_link` = :map_link,
                `sort_order` = :sort_order,
                `status` = :status
            WHERE `id` = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'name' => trim((string)($data['name'] ?? '')),
            'branch_name' => !empty($data['branch_name']) ? trim((string)$data['branch_name']) : null,
            'badge' => !empty($data['badge']) ? trim((string)$data['badge']) : 'Live Store',
            'address' => trim((string)($data['address'] ?? '')),
            'city' => !empty($data['city']) ? trim((string)$data['city']) : 'Dhaka',
            'phone' => $phone,
            'email' => !empty($data['email']) ? trim((string)$data['email']) : null,
            'operating_hours' => $hours,
            'map_link' => !empty($data['map_link']) ? trim((string)$data['map_link']) : null,
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'status' => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
        ]);
    }

    /**
     * Delete a store.
     */
    public function deleteStore(int $id): bool
    {
        $stmt = $this->getConnection()->prepare("DELETE FROM {$this->table} WHERE `id` = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $stmt = $this->getConnection()->prepare("
            UPDATE {$this->table}
            SET `status` = CASE WHEN `status` = 'active' THEN 'inactive' ELSE 'active' END
            WHERE `id` = :id
        ");
        return $stmt->execute(['id' => $id]);
    }
}
