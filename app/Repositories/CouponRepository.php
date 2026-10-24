<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Coupon;
use App\Models\CouponUsage;
use PDO;

class CouponRepository extends BaseRepository
{
    protected string $table = 'coupons';
    protected ?string $modelClass = Coupon::class;

    /**
     * Find coupon by unique coupon code (case-insensitive, trimmed).
     */
    public function findByCode(string $code): ?Coupon
    {
        $code = trim($code);
        if ($code === '') {
            return null;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `coupons` WHERE UPPER(`code`) = UPPER(?) LIMIT 1");
        $stmt->execute([$code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Coupon($row);
    }

    /**
     * Validate a coupon against order subtotal and user context, and compute exact discount.
     *
     * @return array{valid: bool, coupon: ?Coupon, discount: float, error: ?string, message: ?string}
     */
    public function validateAndCalculate(string $code, float $subtotal, ?int $userId = null): array
    {
        $code = trim($code);
        if ($code === '') {
            return [
                'valid' => false,
                'coupon' => null,
                'discount' => 0.00,
                'error' => 'Please enter a coupon code.',
                'message' => null,
            ];
        }

        if ($subtotal <= 0.00) {
            return [
                'valid' => false,
                'coupon' => null,
                'discount' => 0.00,
                'error' => 'Your cart is empty.',
                'message' => null,
            ];
        }

        $coupon = $this->findByCode($code);

        if (!$coupon) {
            return [
                'valid' => false,
                'coupon' => null,
                'discount' => 0.00,
                'error' => 'This coupon is invalid or expired.',
                'message' => null,
            ];
        }

        // 1. Status Check
        if (!$coupon->isActive()) {
            return [
                'valid' => false,
                'coupon' => $coupon,
                'discount' => 0.00,
                'error' => 'This coupon is currently inactive.',
                'message' => null,
            ];
        }

        // 2. Start Date Check
        if ($coupon->hasNotStarted()) {
            return [
                'valid' => false,
                'coupon' => $coupon,
                'discount' => 0.00,
                'error' => 'This coupon campaign has not started yet.',
                'message' => null,
            ];
        }

        // 3. Expiration Check
        if ($coupon->hasExpired()) {
            return [
                'valid' => false,
                'coupon' => $coupon,
                'discount' => 0.00,
                'error' => 'This coupon is invalid or expired.',
                'message' => null,
            ];
        }

        // 4. Overall Usage Limit
        if ($coupon->isExhausted()) {
            return [
                'valid' => false,
                'coupon' => $coupon,
                'discount' => 0.00,
                'error' => 'This coupon has reached its maximum usage limit.',
                'message' => null,
            ];
        }

        // 5. Per-Customer Usage Limit (Each customer can use a coupon only once)
        if ($userId !== null && $userId > 0) {
            $userLimit = max(1, (int) ($coupon->per_customer_limit ?? 1));
            $userUsage = $this->getUserUsageCount((int) $coupon->id, $userId);
            if ($userUsage >= $userLimit) {
                return [
                    'valid' => false,
                    'coupon' => $coupon,
                    'discount' => 0.00,
                    'error' => 'You have already used this coupon the maximum allowed number of times (1 time per customer).',
                    'message' => null,
                ];
            }
        }

        // 6. Minimum Order Amount Check
        $minOrder = (float) ($coupon->min_order_amount ?? 0.00);
        if ($minOrder > 0.00 && $subtotal < $minOrder) {
            return [
                'valid' => false,
                'coupon' => $coupon,
                'discount' => 0.00,
                'error' => 'Minimum order amount of ৳' . number_format($minOrder, 0) . ' required to use this coupon.',
                'message' => null,
            ];
        }

        // 7. Calculate Discount
        $discount = $coupon->calculateDiscount($subtotal);
        if ($discount <= 0.00) {
            return [
                'valid' => false,
                'coupon' => $coupon,
                'discount' => 0.00,
                'error' => 'This coupon does not provide a discount for your current order.',
                'message' => null,
            ];
        }

        return [
            'valid' => true,
            'coupon' => $coupon,
            'discount' => $discount,
            'error' => null,
            'message' => 'Coupon applied — You saved ৳' . number_format($discount, 0) . '.',
        ];
    }

    /**
     * Retrieve coupons with statistics for admin console.
     */
    public function getAllWithStats(array $filters = []): array
    {
        $db = $this->getConnection();
        $conditions = [];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = "(`code` LIKE ?)";
            $params[] = '%' . trim((string) $filters['search']) . '%';
        }

        if (!empty($filters['status'])) {
            $statusFilter = strtolower(trim((string) $filters['status']));
            if ($statusFilter === 'active') {
                $conditions[] = "`status` = 'active' AND (`end_date` IS NULL OR `end_date` >= NOW())";
            } elseif ($statusFilter === 'inactive') {
                $conditions[] = "`status` = 'inactive' AND (`end_date` IS NULL OR `end_date` >= NOW())";
            } elseif ($statusFilter === 'expired') {
                $conditions[] = "`end_date` IS NOT NULL AND `end_date` < NOW()";
            }
        }

        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $sql = "SELECT * FROM `coupons` {$whereClause} ORDER BY `id` DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = [];
        $now = time();

        foreach ($rows as $row) {
            $coupon = new Coupon($row);
            $isExpired = !empty($row['end_date']) && strtotime((string) $row['end_date']) < $now;
            $notStarted = !empty($row['start_date']) && strtotime((string) $row['start_date']) > $now;
            $isExhausted = $row['usage_limit'] !== null && (int) $row['used_count'] >= (int) $row['usage_limit'];

            $results[] = [
                'id' => (int) $row['id'],
                'code' => (string) $row['code'],
                'discount_type' => (string) $row['discount_type'],
                'discount_amount' => (float) $row['discount_amount'],
                'display_discount' => $coupon->formatDiscount(),
                'min_order_amount' => (float) $row['min_order_amount'],
                'max_discount_amount' => !empty($row['max_discount_amount']) ? (float) $row['max_discount_amount'] : null,
                'usage_limit' => $row['usage_limit'] !== null ? (int) $row['usage_limit'] : null,
                'per_customer_limit' => (int) $row['per_customer_limit'],
                'used_count' => (int) $row['used_count'],
                'start_date' => $row['start_date'],
                'end_date' => $row['end_date'],
                'status' => (string) $row['status'],
                'is_expired' => $isExpired,
                'not_started' => $notStarted,
                'is_exhausted' => $isExhausted,
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
            ];
        }

        return $results;
    }

    /**
     * Create a new coupon.
     */
    public function createCoupon(array $data): int
    {
        $db = $this->getConnection();

        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountAmount = max(0.01, (float) ($data['discount_amount'] ?? 0.00));
        $minOrder = max(0.00, (float) ($data['min_order_amount'] ?? 0.00));
        $maxDiscount = !empty($data['max_discount_amount']) && (float) $data['max_discount_amount'] > 0
            ? (float) $data['max_discount_amount']
            : null;
        $usageLimit = isset($data['usage_limit']) && $data['usage_limit'] !== '' && (int) $data['usage_limit'] > 0
            ? (int) $data['usage_limit']
            : null;
        $perCustomerLimit = isset($data['per_customer_limit']) && is_numeric($data['per_customer_limit']) && (int) $data['per_customer_limit'] > 0
            ? (int) $data['per_customer_limit']
            : 1;

        $startDate = !empty($data['start_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['start_date'])) : null;
        $endDate = !empty($data['end_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['end_date'])) : null;
        $status = ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        $sql = "
            INSERT INTO `coupons` (
                `code`, `discount_type`, `discount_amount`, `min_order_amount`,
                `max_discount_amount`, `usage_limit`, `per_customer_limit`,
                `used_count`, `start_date`, `end_date`, `status`,
                `created_at`, `updated_at`
            ) VALUES (
                ?, ?, ?, ?,
                ?, ?, ?,
                0, ?, ?, ?,
                NOW(), NOW()
            )
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $code,
            $discountType,
            $discountAmount,
            $minOrder,
            $maxDiscount,
            $usageLimit,
            $perCustomerLimit,
            $startDate,
            $endDate,
            $status,
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * Update an existing coupon.
     */
    public function updateCoupon(int $id, array $data): bool
    {
        $db = $this->getConnection();

        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountAmount = max(0.01, (float) ($data['discount_amount'] ?? 0.00));
        $minOrder = max(0.00, (float) ($data['min_order_amount'] ?? 0.00));
        $maxDiscount = !empty($data['max_discount_amount']) && (float) $data['max_discount_amount'] > 0
            ? (float) $data['max_discount_amount']
            : null;
        $usageLimit = isset($data['usage_limit']) && $data['usage_limit'] !== '' && (int) $data['usage_limit'] > 0
            ? (int) $data['usage_limit']
            : null;
        $perCustomerLimit = isset($data['per_customer_limit']) && is_numeric($data['per_customer_limit']) && (int) $data['per_customer_limit'] > 0
            ? (int) $data['per_customer_limit']
            : 1;

        $startDate = !empty($data['start_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['start_date'])) : null;
        $endDate = !empty($data['end_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['end_date'])) : null;
        $status = ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        $sql = "
            UPDATE `coupons` SET
                `code` = ?,
                `discount_type` = ?,
                `discount_amount` = ?,
                `min_order_amount` = ?,
                `max_discount_amount` = ?,
                `usage_limit` = ?,
                `per_customer_limit` = ?,
                `start_date` = ?,
                `end_date` = ?,
                `status` = ?,
                `updated_at` = NOW()
            WHERE `id` = ?
        ";

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            $code,
            $discountType,
            $discountAmount,
            $minOrder,
            $maxDiscount,
            $usageLimit,
            $perCustomerLimit,
            $startDate,
            $endDate,
            $status,
            $id,
        ]);
    }

    /**
     * Delete coupon by ID and clean up usages.
     */
    public function deleteCoupon(int $id): bool
    {
        $db = $this->getConnection();
        try {
            $db->prepare("DELETE FROM `coupon_usages` WHERE `coupon_id` = ?")->execute([$id]);
        } catch (\Throwable $e) {}

        $stmt = $db->prepare("DELETE FROM `coupons` WHERE `id` = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Toggle status between active and inactive.
     */
    public function toggleStatus(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `coupons` 
            SET `status` = CASE WHEN `status` = 'active' THEN 'inactive' ELSE 'active' END,
                `updated_at` = NOW()
            WHERE `id` = ?
        ");
        return $stmt->execute([$id]);
    }

    /**
     * Record coupon usage for a customer and order, and increment coupon used_count.
     */
    public function recordUsage(int $couponId, ?int $userId, int $orderId, float $discountAmount): int
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("
            INSERT INTO `coupon_usages` (`coupon_id`, `user_id`, `order_id`, `discount_amount`, `used_at`)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$couponId, $userId, $orderId, $discountAmount]);
        $usageId = (int) $db->lastInsertId();

        $updateStmt = $db->prepare("UPDATE `coupons` SET `used_count` = `used_count` + 1 WHERE `id` = ?");
        $updateStmt->execute([$couponId]);

        return $usageId;
    }

    /**
     * Count how many times a given user has used this coupon.
     */
    public function getUserUsageCount(int $couponId, int $userId): int
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM `coupon_usages` WHERE `coupon_id` = ? AND `user_id` = ?");
        $stmt->execute([$couponId, $userId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get categorized coupons for customer dashboard (Available, Used).
     * Only offers that are currently active and valid (not expired) are shown in the customer panel.
     * Expired coupons remain in the DB and Admin Panel, but never appear in the Customer Panel.
     * Used coupons remain in the 'Used' tab strictly until the coupon itself expires.
     */
    public function getCustomerCoupons(int $userId): array
    {
        $db = $this->getConnection();
        $now = date('Y-m-d H:i:s');

        // 1. Used coupons by this user where the coupon is STILL ACTIVE and NOT EXPIRED
        // Once the coupon itself expires, it automatically leaves the customer panel
        // while remaining safely preserved in DB and Admin Panel.
        $usedSql = "SELECT c.*, cu.used_at, cu.discount_amount AS saved_amount, o.order_number, o.id AS order_id
                    FROM `coupon_usages` cu
                    JOIN `coupons` c ON cu.coupon_id = c.id
                    LEFT JOIN `orders` o ON cu.order_id = o.id
                    WHERE cu.user_id = :user_id
                      AND c.status = 'active'
                      AND (c.end_date IS NULL OR c.end_date >= :now)
                    ORDER BY cu.used_at DESC";
        $stmt = $db->prepare($usedSql);
        $stmt->execute(['user_id' => $userId, 'now' => $now]);
        $usedCoupons = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch ALL coupon IDs ever redeemed by this user (both active and past)
        // so that any used coupon can never appear in 'available'
        $allUsedStmt = $db->prepare("SELECT DISTINCT coupon_id FROM `coupon_usages` WHERE `user_id` = ?");
        $allUsedStmt->execute([$userId]);
        $allUsedCouponIds = array_map('intval', $allUsedStmt->fetchAll(PDO::FETCH_COLUMN));

        // 2. Active, ongoing promotional vouchers (Not expired, within start/end dates, limit not reached)
        $availSql = "SELECT * FROM `coupons`
                     WHERE `status` = 'active'
                       AND (`start_date` IS NULL OR `start_date` <= :now1)
                       AND (`end_date` IS NULL OR `end_date` >= :now2)
                       AND (`usage_limit` IS NULL OR `used_count` < `usage_limit`)
                     ORDER BY `id` DESC";
        $availStmt = $db->prepare($availSql);
        $availStmt->execute(['now1' => $now, 'now2' => $now]);
        $candidateCoupons = $availStmt->fetchAll(PDO::FETCH_ASSOC);

        $available = [];
        foreach ($candidateCoupons as $coupon) {
            $couponId = (int) $coupon['id'];
            if (in_array($couponId, $allUsedCouponIds, true)) {
                continue;
            }
            if ($userId > 0) {
                $userUsage = $this->getUserUsageCount($couponId, $userId);
                $limit = max(1, (int) ($coupon['per_customer_limit'] ?? 1));
                if ($userUsage >= $limit) {
                    continue;
                }
            }
            $available[] = $coupon;
        }

        return [
            'available' => $available,
            'used' => $usedCoupons,
            'expired' => [],
        ];
    }
}
