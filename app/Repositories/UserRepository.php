<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\User;
use PDO;

class UserRepository extends BaseRepository
{
    protected string $table = 'users';
    protected ?string $modelClass = User::class;

    public function __construct(?PDO $db = null)
    {
        parent::__construct($db ?? Database::getConnection());
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM `{$this->table}` WHERE `email` = :email LIMIT 1");
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new User($row) : null;
    }

    public function findByResetToken(string $token): ?User
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT * FROM `{$this->table}` WHERE `reset_token` = :token LIMIT 1"
        );
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        // Check expiration in PHP to avoid server timezone discrepancies
        if (!empty($row['reset_token_expires_at'])) {
            if (strtotime($row['reset_token_expires_at']) < time()) {
                return null;
            }
        }

        return new User($row);
    }

    public function updatePassword(int $userId, string $hashedPassword): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `password` = :pw, `reset_token` = NULL, `reset_token_expires_at` = NULL WHERE `id` = :id"
        );
        return $stmt->execute([
            'pw' => $hashedPassword,
            'id' => $userId,
        ]);
    }

    public function setResetToken(int $userId, string $token, string $expiresAt): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `reset_token` = :token, `reset_token_expires_at` = :exp WHERE `id` = :id"
        );
        return $stmt->execute([
            'token' => $token,
            'exp' => $expiresAt,
            'id' => $userId,
        ]);
    }

    public function clearResetToken(int $userId): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `reset_token` = NULL, `reset_token_expires_at` = NULL WHERE `id` = :id"
        );
        return $stmt->execute(['id' => $userId]);
    }

    public function markEmailVerified(int $userId): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `email_verified_at` = CURRENT_TIMESTAMP WHERE `id` = :id"
        );
        return $stmt->execute(['id' => $userId]);
    }

    /**
     * Update customer profile details (PRD Section 70: Name, Email, Phone, Avatar).
     *
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateProfile(int $userId, array $data): bool
    {
        $fields = [];
        $params = ['id' => $userId];

        if (isset($data['name'])) {
            $fields[] = "`name` = :name";
            $params['name'] = trim((string) $data['name']);
        }

        if (isset($data['phone'])) {
            $fields[] = "`phone` = :phone";
            $params['phone'] = trim((string) $data['phone']);
        }

        if (isset($data['avatar'])) {
            $fields[] = "`avatar` = :avatar";
            $params['avatar'] = trim((string) $data['avatar']);
        }

        if (isset($data['email'])) {
            $fields[] = "`email` = :email";
            $params['email'] = strtolower(trim((string) $data['email']));
        }

        if (empty($fields)) {
            return true;
        }

        $fields[] = "`updated_at` = NOW()";
        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $fields) . " WHERE `id` = :id";
        $stmt = $this->getConnection()->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Verify customer plain password against database password hash.
     *
     * @param int $userId
     * @param string $plainPassword
     * @return bool
     */
    public function verifyPassword(int $userId, string $plainPassword): bool
    {
        $user = $this->find($userId);
        if (!$user || empty($user->password)) {
            return false;
        }

        return \App\Core\Security\Hash::check($plainPassword, (string) $user->password);
    }

    /**
     * Find a user by ID.
     *
     * @param int $id
     * @return User|null
     */
    public function findById(int $id): ?User
    {
        $user = $this->find($id);
        return $user instanceof User ? $user : null;
    }

    /**
     * Retrieve paginated customers for admin panel with search, filters, KPIs, and aggregates.
     * Conforms to PRD Section 92 (Customer Admin) & Worklog Step 33.
     *
     * @param array $filters
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getCustomersForAdmin(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $db = $this->getConnection();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        // 1. KPI Aggregates
        $kpiStmt = $db->query("
            SELECT 
                COUNT(*) AS total_customers,
                COALESCE(SUM(CASE WHEN `status` = 'active' THEN 1 ELSE 0 END), 0) AS active_customers,
                COALESCE(SUM(CASE WHEN `status` = 'inactive' THEN 1 ELSE 0 END), 0) AS inactive_customers,
                COALESCE(SUM(CASE WHEN `status` = 'banned' THEN 1 ELSE 0 END), 0) AS banned_customers
            FROM `{$this->table}`
        ");
        $kpi = $kpiStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $revStmt = $db->query("
            SELECT COALESCE(SUM(total_amount), 0)
            FROM `orders`
            WHERE `user_id` IS NOT NULL AND `order_status` != 'cancelled'
        ");
        $totalRevenue = (float) $revStmt->fetchColumn();

        $kpis = [
            'total_customers' => (int) ($kpi['total_customers'] ?? 0),
            'active_customers' => (int) ($kpi['active_customers'] ?? 0),
            'inactive_customers' => (int) ($kpi['inactive_customers'] ?? 0),
            'banned_customers' => (int) ($kpi['banned_customers'] ?? 0),
            'total_revenue' => $totalRevenue,
        ];

        // 2. Build Filtered Query
        $whereClauses = ["1=1"];
        $params = [];

        // Search: Name, Email, Phone
        if (!empty($filters['search'])) {
            $searchTerm = trim((string) $filters['search']);
            $whereClauses[] = "(u.name LIKE :q_name OR u.email LIKE :q_email OR u.phone LIKE :q_phone)";
            $params['q_name'] = '%' . $searchTerm . '%';
            $params['q_email'] = '%' . $searchTerm . '%';
            $params['q_phone'] = '%' . $searchTerm . '%';
        }

        // Status filter: active, inactive, banned
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $st = strtolower(trim((string) $filters['status']));
            if (in_array($st, ['active', 'inactive', 'banned'], true)) {
                $whereClauses[] = "u.status = :filter_status";
                $params['filter_status'] = $st;
            }
        }

        $whereSql = implode(' AND ', $whereClauses);

        // 3. Sorting
        $sort = strtolower(trim((string) ($filters['sort'] ?? 'joined_desc')));
        $orderBy = match ($sort) {
            'joined_asc' => "u.created_at ASC, u.id ASC",
            'orders_desc' => "total_orders DESC, u.id DESC",
            'spent_desc' => "total_spent DESC, u.id DESC",
            'name_asc' => "u.name ASC, u.id ASC",
            default => "u.created_at DESC, u.id DESC",
        };

        // 4. Total Count
        $countSql = "SELECT COUNT(*) FROM `{$this->table}` u WHERE {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // 5. Paginated Customer Data
        $dataSql = "
            SELECT u.id, u.name, u.email, u.phone, u.avatar, u.status, u.email_verified_at, u.created_at, u.updated_at,
                   (SELECT COUNT(*) FROM `orders` o WHERE o.user_id = u.id) AS total_orders,
                   (SELECT COALESCE(SUM(o.total_amount), 0) FROM `orders` o WHERE o.user_id = u.id AND o.order_status != 'cancelled') AS total_spent,
                   (SELECT MAX(o.placed_at) FROM `orders` o WHERE o.user_id = u.id) AS last_order_at
            FROM `{$this->table}` u
            WHERE {$whereSql}
            ORDER BY {$orderBy}
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $dataStmt = $db->prepare($dataSql);
        $dataStmt->execute($params);
        $customers = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        $lastPage = max(1, (int) ceil($total / $perPage));

        return [
            'customers' => $customers,
            'kpis' => $kpis,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
            'filters' => [
                'search' => $filters['search'] ?? '',
                'status' => $filters['status'] ?? 'all',
                'sort' => $sort,
            ],
        ];
    }

    /**
     * Find single customer for admin with comprehensive lifetime metrics.
     * Conforms to PRD Section 92 (Customer profile).
     *
     * @param int $id
     * @return array|null
     */
    public function findCustomerForAdmin(int $id): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `{$this->table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$customer) {
            return null;
        }

        // Lifetime order statistics
        $statsStmt = $db->prepare("
            SELECT 
                COUNT(*) AS total_orders,
                COALESCE(SUM(CASE WHEN `order_status` != 'cancelled' THEN `total_amount` ELSE 0 END), 0) AS total_spent,
                COALESCE(SUM(CASE WHEN `order_status` IN ('pending', 'confirmed') THEN 1 ELSE 0 END), 0) AS pending_orders,
                COALESCE(SUM(CASE WHEN `order_status` IN ('processing', 'packed') THEN 1 ELSE 0 END), 0) AS processing_orders,
                COALESCE(SUM(CASE WHEN `order_status` = 'shipped' THEN 1 ELSE 0 END), 0) AS shipped_orders,
                COALESCE(SUM(CASE WHEN `order_status` = 'delivered' THEN 1 ELSE 0 END), 0) AS delivered_orders,
                COALESCE(SUM(CASE WHEN `order_status` IN ('cancelled', 'failed') THEN 1 ELSE 0 END), 0) AS cancelled_orders,
                MAX(`placed_at`) AS last_order_at
            FROM `orders`
            WHERE `user_id` = :uid
        ");
        $statsStmt->execute(['uid' => $id]);
        $stats = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        // Reviews count
        $revCountStmt = $db->prepare("SELECT COUNT(*) FROM `reviews` WHERE `user_id` = :uid");
        $revCountStmt->execute(['uid' => $id]);
        $reviewsCount = (int) $revCountStmt->fetchColumn();

        // Wishlist items count
        $wishCountStmt = $db->prepare("
            SELECT COUNT(*) 
            FROM `wishlist_items` wi
            JOIN `wishlists` w ON wi.wishlist_id = w.id
            WHERE w.user_id = :uid
        ");
        $wishCountStmt->execute(['uid' => $id]);
        $wishlistCount = (int) $wishCountStmt->fetchColumn();

        // Saved addresses count
        $addrCountStmt = $db->prepare("SELECT COUNT(*) FROM `customer_addresses` WHERE `user_id` = :uid");
        $addrCountStmt->execute(['uid' => $id]);
        $addressCount = (int) $addrCountStmt->fetchColumn();

        $customer['stats'] = [
            'total_orders' => (int) ($stats['total_orders'] ?? 0),
            'total_spent' => (float) ($stats['total_spent'] ?? 0.00),
            'pending_orders' => (int) ($stats['pending_orders'] ?? 0),
            'processing_orders' => (int) ($stats['processing_orders'] ?? 0),
            'shipped_orders' => (int) ($stats['shipped_orders'] ?? 0),
            'delivered_orders' => (int) ($stats['delivered_orders'] ?? 0),
            'cancelled_orders' => (int) ($stats['cancelled_orders'] ?? 0),
            'last_order_at' => $stats['last_order_at'] ?? null,
            'reviews_count' => $reviewsCount,
            'wishlist_count' => $wishlistCount,
            'address_count' => $addressCount,
        ];

        return $customer;
    }

    /**
     * Update customer account status (active, inactive, banned).
     *
     * @param int $userId
     * @param string $status
     * @return bool
     */
    public function updateCustomerStatus(int $userId, string $status): bool
    {
        $status = strtolower(trim($status));
        if (!in_array($status, ['active', 'inactive', 'banned'], true)) {
            return false;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `{$this->table}` 
            SET `status` = :st, `updated_at` = NOW() 
            WHERE `id` = :uid
        ");
        return $stmt->execute(['st' => $status, 'uid' => $userId]);
    }

    /**
     * Get order history for a specific customer in admin panel.
     *
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public function getCustomerOrdersForAdmin(int $userId, int $limit = 50): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT o.id, o.order_number, o.total_amount, o.subtotal, o.discount_amount,
                   o.shipping_cost, o.payment_method, o.payment_status, o.order_status,
                   o.placed_at, o.created_at,
                   (SELECT COUNT(*) FROM `order_items` oi WHERE oi.order_id = o.id) AS item_count
            FROM `orders` o
            WHERE o.user_id = :uid
            ORDER BY o.placed_at DESC, o.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get submitted reviews for a specific customer in admin panel.
     *
     * @param int $userId
     * @return array
     */
    public function getCustomerReviewsForAdmin(int $userId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT r.*, p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail
            FROM `reviews` r
            JOIN `products` p ON r.product_id = p.id
            WHERE r.user_id = :uid
            ORDER BY r.id DESC
        ");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get active wishlist products for a customer in admin panel.
     *
     * @param int $userId
     * @return array
     */
    public function getCustomerWishlistForAdmin(int $userId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT wi.id AS item_id, wi.created_at AS added_at,
                   p.id AS product_id, p.name AS product_name, p.slug AS product_slug,
                   p.sku AS product_sku, p.price AS product_price, p.sale_price AS product_sale_price,
                   p.stock AS product_stock, p.status AS product_status, p.thumbnail AS product_thumbnail,
                   c.name AS category_name
            FROM `wishlist_items` wi
            JOIN `wishlists` w ON wi.wishlist_id = w.id
            JOIN `products` p ON wi.product_id = p.id
            LEFT JOIN `categories` c ON p.category_id = c.id
            WHERE w.user_id = :uid
            ORDER BY wi.id DESC
        ");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get saved addresses for a customer in admin panel.
     *
     * @param int $userId
     * @return array
     */
    public function getCustomerAddressesForAdmin(int $userId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `customer_addresses`
            WHERE `user_id` = :uid
            ORDER BY `is_default` DESC, `id` DESC
        ");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Permanently delete user account and clean up session association.
     */
    public function deleteAccount(int $userId): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `users` WHERE `id` = :id");
        return $stmt->execute(['id' => $userId]);
    }
}


