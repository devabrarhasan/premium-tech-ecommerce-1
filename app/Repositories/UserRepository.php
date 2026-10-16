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

    public function findByGoogleId(string $googleId): ?User
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM `{$this->table}` WHERE `google_id` = :id LIMIT 1");
        $stmt->execute(['id' => trim($googleId)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new User($row) : null;
    }

    public function findByFacebookId(string $facebookId): ?User
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM `{$this->table}` WHERE `facebook_id` = :id LIMIT 1");
        $stmt->execute(['id' => trim($facebookId)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new User($row) : null;
    }

    public function findByProvider(string $provider, string $providerId): ?User
    {
        $provider = strtolower(trim($provider));
        if ($provider === 'google') {
            return $this->findByGoogleId($providerId);
        }
        if ($provider === 'facebook') {
            return $this->findByFacebookId($providerId);
        }

        return null;
    }

    public function linkSocialAccount(int $userId, string $provider, string $providerId, ?string $avatar = null): bool
    {
        $provider = strtolower(trim($provider));
        $fields = [];
        $params = ['id' => $userId];

        if ($provider === 'google') {
            $fields[] = "`google_id` = :google_id";
            $params['google_id'] = trim($providerId);
        } elseif ($provider === 'facebook') {
            $fields[] = "`facebook_id` = :facebook_id";
            $params['facebook_id'] = trim($providerId);
        }

        $fields[] = "`auth_provider` = :auth_provider";
        $params['auth_provider'] = $provider;

        // Auto verify email for social logins
        $fields[] = "`email_verified_at` = COALESCE(`email_verified_at`, CURRENT_TIMESTAMP)";

        if (!empty($avatar)) {
            $fields[] = "`avatar` = COALESCE(NULLIF(`avatar`, ''), :avatar)";
            $params['avatar'] = trim($avatar);
        }

        $fieldsSql = implode(', ', $fields);
        $stmt = $this->getConnection()->prepare("UPDATE `{$this->table}` SET {$fieldsSql} WHERE `id` = :id");

        return $stmt->execute($params);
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
                   (SELECT MAX(o.placed_at) FROM `orders` o WHERE o.user_id = u.id) AS last_order_at,
                   (SELECT COUNT(*) FROM `newsletter_subscribers` ns WHERE ns.email = u.email AND ns.status = 'subscribed') AS is_vip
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

        // VIP Subscriber Status
        $vipStmt = $db->prepare("SELECT COUNT(*) FROM `newsletter_subscribers` WHERE `email` = :email AND `status` = 'subscribed'");
        $vipStmt->execute(['email' => $customer['email']]);
        $customer['is_vip'] = ((int) $vipStmt->fetchColumn()) > 0;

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
     * Soft-delete user account: retains customer order/address data for admin inspection,
     * sets status to inactive, scrambles password hash, frees original email for re-registration,
     * and dispatches an admin activity notification.
     */
    public function deleteAccount(int $userId): bool
    {
        $db = $this->getConnection();

        // 1. Fetch user data before archiving
        $stmt = $db->prepare("SELECT id, name, email, phone FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        $originalEmail = (string) $user['email'];
        $archivedEmail = 'deleted_' . $userId . '_' . time() . '_' . $originalEmail;
        $randomHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);

        // 2. Archive email, randomize password, mark status as inactive
        $upStmt = $db->prepare("
            UPDATE `users`
            SET `status` = 'inactive',
                `original_email` = :orig_email,
                `email` = :archived_email,
                `password` = :hash,
                `updated_at` = NOW()
            WHERE `id` = :id
        ");
        $executed = $upStmt->execute([
            'orig_email' => $originalEmail,
            'archived_email' => $archivedEmail,
            'hash' => $randomHash,
            'id' => $userId,
        ]);

        if ($executed) {
            // 3. Dispatch activity notification to Admin Notifications Center
            try {
                $notifRepo = new NotificationRepository($db);
                $userName = (string) ($user['name'] ?? 'Customer');
                $userPhone = !empty($user['phone']) ? $user['phone'] : $originalEmail;

                $notifRepo->createNotification(
                    null,
                    'account',
                    'Customer Account Deleted',
                    "Account voluntarily deleted by user: {$userName} ({$originalEmail}). Status set to inactive.",
                    "/admin/customers/{$userId}"
                );
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        return $executed;
    }

    /**
     * Store 6-digit verification code with TTL and reset attempt counter.
     */
    public function setVerificationCode(int $userId, string $code, int $ttlMinutes = 15): bool
    {
        $db = $this->getConnection();
        $expiresAt = date('Y-m-d H:i:s', time() + ($ttlMinutes * 60));

        $stmt = $db->prepare("
            UPDATE `{$this->table}`
            SET `verification_code` = :code,
                `verification_code_expires_at` = :expires_at,
                `verification_attempts` = 0,
                `updated_at` = NOW()
            WHERE `id` = :id
        ");

        return $stmt->execute([
            'code' => $code,
            'expires_at' => $expiresAt,
            'id' => $userId,
        ]);
    }

    /**
     * Verify 6-digit verification code submitted by customer.
     * Returns array with 'success' => bool, 'message' => string.
     */
    public function verifyCode(int $userId, string $code): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT id, email_verified_at, verification_code, verification_code_expires_at, verification_attempts
            FROM `{$this->table}`
            WHERE `id` = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return ['success' => false, 'message' => 'User profile not found.'];
        }

        if (!empty($user['email_verified_at'])) {
            return ['success' => true, 'already_verified' => true, 'message' => 'Your account is already verified.'];
        }

        $attempts = (int) ($user['verification_attempts'] ?? 0);
        if ($attempts >= 5) {
            return [
                'success' => false,
                'message' => 'Too many failed verification attempts. Please request a new 6-digit code.',
            ];
        }

        $storedCode = (string) ($user['verification_code'] ?? '');
        $expiresAt = $user['verification_code_expires_at'] ? strtotime($user['verification_code_expires_at']) : 0;

        if (empty($storedCode) || $expiresAt < time()) {
            return [
                'success' => false,
                'message' => 'Verification code has expired or is invalid. Please request a new code.',
            ];
        }

        if (trim($code) !== trim($storedCode)) {
            // Increment failed attempts
            $db->prepare("UPDATE `{$this->table}` SET `verification_attempts` = `verification_attempts` + 1 WHERE `id` = :id")
               ->execute(['id' => $userId]);

            $remaining = max(0, 5 - ($attempts + 1));
            return [
                'success' => false,
                'message' => "Incorrect verification code. {$remaining} attempts remaining.",
            ];
        }

        // Successfully verified: clear code and stamp email_verified_at
        $up = $db->prepare("
            UPDATE `{$this->table}`
            SET `email_verified_at` = NOW(),
                `verification_code` = NULL,
                `verification_code_expires_at` = NULL,
                `verification_attempts` = 0,
                `updated_at` = NOW()
            WHERE `id` = :id
        ");
        $up->execute(['id' => $userId]);

        return [
            'success' => true,
            'message' => 'Account successfully verified! Full VIP member privileges unlocked.',
        ];
    }

    /**
     * Mark customer account as verified directly.
     */
    public function markAccountVerified(int $userId): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `{$this->table}`
            SET `email_verified_at` = NOW(),
                `verification_code` = NULL,
                `verification_code_expires_at` = NULL,
                `updated_at` = NOW()
            WHERE `id` = :id
        ");
        return $stmt->execute(['id' => $userId]);
    }

    /**
     * Get unverified accounts eligible for inactivity warning or purge.
     */
    public function getUnverifiedUsersForInactivity(int $daysThreshold, string $warningColumn, int $limit = 50): array
    {
        $db = $this->getConnection();
        $allowedCols = ['inactivity_warning_3d_at', 'inactivity_warning_7d_at'];
        if (!in_array($warningColumn, $allowedCols, true)) {
            return [];
        }

        $stmt = $db->prepare("
            SELECT id, name, email, created_at
            FROM `{$this->table}`
            WHERE `email_verified_at` IS NULL
              AND `status` = 'active'
              AND `{$warningColumn}` IS NULL
              AND `created_at` <= DATE_SUB(NOW(), INTERVAL :days DAY)
            ORDER BY `created_at` ASC
            LIMIT :limit
        ");
        $stmt->bindValue(':days', $daysThreshold, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Record timestamp when an inactivity warning email was sent.
     */
    public function recordInactivityWarningSent(int $userId, string $warningColumn): bool
    {
        $db = $this->getConnection();
        $allowedCols = ['inactivity_warning_3d_at', 'inactivity_warning_7d_at'];
        if (!in_array($warningColumn, $allowedCols, true)) {
            return false;
        }

        $stmt = $db->prepare("UPDATE `{$this->table}` SET `{$warningColumn}` = NOW() WHERE `id` = :id");
        return $stmt->execute(['id' => $userId]);
    }

    /**
     * Get 14-day unverified accounts ready for automatic suspension / ban / purge.
     */
    public function getUnverifiedUsersForPurge(int $daysThreshold = 14, int $limit = 50): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT id, name, email, created_at
            FROM `{$this->table}`
            WHERE `email_verified_at` IS NULL
              AND `status` != 'banned'
              AND `created_at` <= DATE_SUB(NOW(), INTERVAL :days DAY)
            ORDER BY `created_at` ASC
            LIMIT :limit
        ");
        $stmt->bindValue(':days', $daysThreshold, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Suspend/Ban unverified customer account on Day 14.
     */
    public function banUnverifiedAccount(int $userId): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `{$this->table}`
            SET `status` = 'banned',
                `updated_at` = NOW()
            WHERE `id` = :id
        ");
        return $stmt->execute(['id' => $userId]);
    }
}


