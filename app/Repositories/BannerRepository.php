<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Banner;
use PDO;

class BannerRepository extends BaseRepository
{
    protected string $table = 'banners';
    protected ?string $modelClass = Banner::class;

    /**
     * Retrieve all banners matching optional search and lifecycle status filters.
     *
     * @return array<int, array>
     */
    public function getAllWithFilters(array $filters = []): array
    {
        $this->seedDefaultBannersIfEmpty();

        $db = $this->getConnection();
        $status = strtolower((string) ($filters['status'] ?? 'all'));
        $search = trim((string) ($filters['search'] ?? ''));
        $position = trim((string) ($filters['position'] ?? ''));

        $sql = "SELECT * FROM `banners` WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (`title` LIKE :search_title OR `subtitle` LIKE :search_sub OR `cta_text` LIKE :search_cta OR `cta_link` LIKE :search_link)";
            $term = '%' . $search . '%';
            $params['search_title'] = $term;
            $params['search_sub'] = $term;
            $params['search_cta'] = $term;
            $params['search_link'] = $term;
        }

        if (!empty($position)) {
            $sql .= " AND `position` = :position";
            $params['position'] = $position;
        }

        if ($status === 'active') {
            $sql .= " AND `status` = 'active' 
                      AND (`start_date` IS NULL OR `start_date` <= NOW()) 
                      AND (`end_date` IS NULL OR `end_date` >= NOW())";
        } elseif ($status === 'scheduled') {
            $sql .= " AND `status` = 'active' AND `start_date` IS NOT NULL AND `start_date` > NOW()";
        } elseif ($status === 'expired') {
            $sql .= " AND `status` = 'active' AND `end_date` IS NOT NULL AND `end_date` < NOW()";
        } elseif ($status === 'inactive') {
            $sql .= " AND `status` = 'inactive'";
        }

        $sql .= " ORDER BY `sort_order` ASC, `id` DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $results = [];
        foreach ($rows as $row) {
            $model = new Banner($row);
            $results[] = array_merge($row, [
                'id' => (int) $row['id'],
                'sort_order' => (int) $row['sort_order'],
                'lifecycle_status' => $model->getLifecycleStatus(),
                'is_currently_active' => $model->isCurrentlyActive(),
            ]);
        }

        return $results;
    }

    /**
     * Compute real-time KPI counts across banner lifecycle states.
     */
    public function getStats(): array
    {
        $this->seedDefaultBannersIfEmpty();

        $db = $this->getConnection();

        $sql = "SELECT 
            COUNT(*) as total_banners,
            SUM(CASE WHEN `status` = 'active' AND (`start_date` IS NULL OR `start_date` <= NOW()) AND (`end_date` IS NULL OR `end_date` >= NOW()) THEN 1 ELSE 0 END) as active_banners,
            SUM(CASE WHEN `status` = 'active' AND `start_date` IS NOT NULL AND `start_date` > NOW() THEN 1 ELSE 0 END) as scheduled_banners,
            SUM(CASE WHEN `status` = 'active' AND `end_date` IS NOT NULL AND `end_date` < NOW() THEN 1 ELSE 0 END) as expired_banners,
            SUM(CASE WHEN `status` = 'inactive' THEN 1 ELSE 0 END) as inactive_banners
        FROM `banners`";

        $stmt = $db->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total' => (int) ($row['total_banners'] ?? 0),
            'active' => (int) ($row['active_banners'] ?? 0),
            'scheduled' => (int) ($row['scheduled_banners'] ?? 0),
            'expired' => (int) ($row['expired_banners'] ?? 0),
            'inactive' => (int) ($row['inactive_banners'] ?? 0),
            'total_banners' => (int) ($row['total_banners'] ?? 0),
            'active_banners' => (int) ($row['active_banners'] ?? 0),
            'scheduled_banners' => (int) ($row['scheduled_banners'] ?? 0),
            'expired_banners' => (int) ($row['expired_banners'] ?? 0),
            'inactive_banners' => (int) ($row['inactive_banners'] ?? 0),
        ];
    }

    /**
     * Retrieve active, live banners for storefront rendering within scheduled dates.
     *
     * @return array<int, array>
     */
    public function getActiveBanners(?string $position = null, int $limit = 10): array
    {
        $this->seedDefaultBannersIfEmpty();

        $db = $this->getConnection();
        $sql = "SELECT * FROM `banners` 
                WHERE `status` = 'active' 
                  AND (`start_date` IS NULL OR `start_date` <= NOW()) 
                  AND (`end_date` IS NULL OR `end_date` >= NOW())";
        $params = [];

        if (!empty($position)) {
            if ($position === 'homepage') {
                $sql .= " AND (`position` = 'homepage' OR `position` LIKE 'homepage_%')";
            } else {
                $sql .= " AND `position` = :pos";
                $params['pos'] = $position;
            }
        }

        $sql .= " ORDER BY `sort_order` ASC, `id` DESC LIMIT " . (int) $limit;

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $results = [];
        foreach ($rows as $row) {
            $results[] = array_merge($row, [
                'id' => (int) $row['id'],
                'sort_order' => (int) $row['sort_order'],
            ]);
        }

        return $results;
    }

    /**
     * Retrieve all banners for a specific position, ordered by sort_order.
     *
     * @return array<int, array>
     */
    public function getBannersByPosition(string $position, int $limit = 10): array
    {
        $this->seedDefaultBannersIfEmpty();

        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `banners` 
            WHERE `position` = ? 
            ORDER BY `sort_order` ASC, `id` ASC 
            LIMIT " . (int) $limit
        );
        $stmt->execute([$position]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $results = [];
        foreach ($rows as $row) {
            $model = new Banner($row);
            $results[] = array_merge($row, [
                'id' => (int) $row['id'],
                'sort_order' => (int) $row['sort_order'],
                'lifecycle_status' => $model->getLifecycleStatus(),
                'is_currently_active' => $model->isCurrentlyActive(),
            ]);
        }

        return $results;
    }

    /**
     * Count total banners configured for a specific position.
     */
    public function countByPosition(string $position): int
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM `banners` WHERE `position` = ?");
        $stmt->execute([$position]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Find banner by primary key.
     */
    public function findById(int $id): ?array
    {
        $this->seedDefaultBannersIfEmpty();

        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `banners` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $model = new Banner($row);
        return array_merge($row, [
            'id' => (int) $row['id'],
            'sort_order' => (int) $row['sort_order'],
            'lifecycle_status' => $model->getLifecycleStatus(),
            'is_currently_active' => $model->isCurrentlyActive(),
        ]);
    }

    /**
     * Create a new banner record.
     */
    public function createBanner(array $data): int
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("
            INSERT INTO `banners` (
                `title`, `subtitle`, `desktop_image`, `mobile_image`, 
                `cta_text`, `cta_link`, `start_date`, `end_date`, 
                `status`, `sort_order`, `position`, `created_at`, `updated_at`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");

        $stmt->execute([
            !empty($data['title']) ? trim((string) $data['title']) : null,
            !empty($data['subtitle']) ? trim((string) $data['subtitle']) : null,
            trim((string) ($data['desktop_image'] ?? '')),
            !empty($data['mobile_image']) ? trim((string) $data['mobile_image']) : null,
            !empty($data['cta_text']) ? trim((string) $data['cta_text']) : null,
            !empty($data['cta_link']) ? trim((string) $data['cta_link']) : null,
            !empty($data['start_date']) ? (string) $data['start_date'] : null,
            !empty($data['end_date']) ? (string) $data['end_date'] : null,
            in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
            isset($data['sort_order']) ? (int) $data['sort_order'] : 0,
            !empty($data['position']) ? trim((string) $data['position']) : 'homepage',
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * Update an existing banner record.
     */
    public function updateBanner(int $id, array $data): bool
    {
        $db = $this->getConnection();
        $banner = $this->findById($id);

        if (!$banner) {
            return false;
        }

        $stmt = $db->prepare("
            UPDATE `banners`
            SET `title` = ?,
                `subtitle` = ?,
                `desktop_image` = ?,
                `mobile_image` = ?,
                `cta_text` = ?,
                `cta_link` = ?,
                `start_date` = ?,
                `end_date` = ?,
                `status` = ?,
                `sort_order` = ?,
                `position` = ?,
                `updated_at` = NOW()
            WHERE `id` = ?
        ");

        return $stmt->execute([
            isset($data['title']) ? trim((string) $data['title']) : $banner['title'],
            isset($data['subtitle']) ? trim((string) $data['subtitle']) : $banner['subtitle'],
            isset($data['desktop_image']) ? trim((string) $data['desktop_image']) : $banner['desktop_image'],
            isset($data['mobile_image']) ? (!empty($data['mobile_image']) ? trim((string) $data['mobile_image']) : null) : $banner['mobile_image'],
            isset($data['cta_text']) ? trim((string) $data['cta_text']) : $banner['cta_text'],
            isset($data['cta_link']) ? trim((string) $data['cta_link']) : $banner['cta_link'],
            isset($data['start_date']) ? (!empty($data['start_date']) ? (string) $data['start_date'] : null) : $banner['start_date'],
            isset($data['end_date']) ? (!empty($data['end_date']) ? (string) $data['end_date'] : null) : $banner['end_date'],
            isset($data['status']) && in_array($data['status'], ['active', 'inactive'], true) ? $data['status'] : $banner['status'],
            isset($data['sort_order']) ? (int) $data['sort_order'] : (int) $banner['sort_order'],
            isset($data['position']) && !empty($data['position']) ? trim((string) $data['position']) : ($banner['position'] ?? 'homepage'),
            $id,
        ]);
    }

    /**
     * Delete a banner record.
     */
    public function deleteBanner(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `banners` WHERE `id` = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Toggle banner active / inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `banners`
            SET `status` = CASE WHEN `status` = 'active' THEN 'inactive' ELSE 'active' END,
                `updated_at` = NOW()
            WHERE `id` = ?
        ");
        return $stmt->execute([$id]);
    }

    /**
     * Resequence sort orders for a list of banner IDs.
     *
     * @param int[] $orderedIds
     */
    public function updateOrder(array $orderedIds): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("UPDATE `banners` SET `sort_order` = ?, `updated_at` = NOW() WHERE `id` = ?");

        $db->beginTransaction();
        try {
            foreach ($orderedIds as $idx => $id) {
                $stmt->execute([$idx + 1, (int) $id]);
            }
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Seed initial responsive flagship tech banners if table is empty.
     */
    public function seedDefaultBannersIfEmpty(): void
    {
        $db = $this->getConnection();
        $count = (int) $db->query("SELECT COUNT(*) FROM `banners`")->fetchColumn();
        if ($count > 0) {
            return;
        }

        $defaults = [
            [
                'title' => '2026 Flagship Silicon Workstations',
                'subtitle' => 'Apple MacBook Pro M3 Max & ASUS ROG Zephyrus G16 with zero-throttling architecture.',
                'desktop_image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1600&q=80',
                'mobile_image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
                'cta_text' => 'Explore Workstations',
                'cta_link' => '/products/macbook-pro-16-m3-max',
                'start_date' => null,
                'end_date' => null,
                'status' => 'active',
                'sort_order' => 1,
                'position' => 'homepage',
            ],
            [
                'title' => 'Audiophile Fidelity & Active Noise Cancellation',
                'subtitle' => 'Genuine distributor sealed Sony WH-1000XM5 and studio-grade reference acoustic monitors.',
                'desktop_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1600&q=80',
                'mobile_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                'cta_text' => 'Shop Acoustics',
                'cta_link' => '/products?category=studio-acoustics',
                'start_date' => null,
                'end_date' => null,
                'status' => 'active',
                'sort_order' => 2,
                'position' => 'homepage',
            ],
            [
                'title' => 'ZiniPay Escrow 24-Hour Flash Allocation',
                'subtitle' => 'Up to ৳5,000 instant discount on checkout with official distributor warranty.',
                'desktop_image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80',
                'mobile_image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=800&q=80',
                'cta_text' => 'Claim Escrow Deal',
                'cta_link' => '/products',
                'start_date' => null,
                'end_date' => null,
                'status' => 'active',
                'sort_order' => 3,
                'position' => 'homepage',
            ],
        ];

        $stmt = $db->prepare("
            INSERT INTO `banners` (
                `title`, `subtitle`, `desktop_image`, `mobile_image`,
                `cta_text`, `cta_link`, `start_date`, `end_date`,
                `status`, `sort_order`, `position`, `created_at`, `updated_at`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");

        foreach ($defaults as $d) {
            $stmt->execute([
                $d['title'],
                $d['subtitle'],
                $d['desktop_image'],
                $d['mobile_image'],
                $d['cta_text'],
                $d['cta_link'],
                $d['start_date'],
                $d['end_date'],
                $d['status'],
                $d['sort_order'],
                $d['position'],
            ]);
        }
    }
}
