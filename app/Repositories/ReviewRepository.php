<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Review;
use PDO;

class ReviewRepository extends BaseRepository
{
    protected string $table = 'reviews';
    protected ?string $modelClass = Review::class;

    /**
     * Get approved reviews for homepage social proof.
     */
    public function getApprovedReviews(int $limit = 6): array
    {
        $sql = "SELECT r.*, p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail
                FROM `{$this->table}` r
                JOIN `products` p ON r.product_id = p.id
                WHERE r.status = 'approved'
                ORDER BY r.rating DESC, r.id DESC
                LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Review($row), $rows);
    }
    /**
     * Get approved reviews for a specific product.
     */
    public function getReviewsForProduct(int $productId, int $limit = 50, int $offset = 0): array
    {
        $sql = "SELECT r.*
                FROM `{$this->table}` r
                WHERE r.product_id = :pid AND r.status = 'approved'
                ORDER BY r.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':pid', $productId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Review($row), $rows);
    }

    /**
     * Calculate comprehensive rating breakdown (5-star down to 1-star, average, total, recommendation %).
     */
    public function getRatingBreakdown(int $productId): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_reviews,
                    COALESCE(AVG(rating), 0) AS average_rating,
                    SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) AS star_5,
                    SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) AS star_4,
                    SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) AS star_3,
                    SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) AS star_2,
                    SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) AS star_1
                FROM `{$this->table}`
                WHERE product_id = :pid AND status = 'approved'";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['pid' => $productId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $total = (int) ($row['total_reviews'] ?? 0);
        $avg = round((float) ($row['average_rating'] ?? 0), 1);

        $stars = [
            5 => (int) ($row['star_5'] ?? 0),
            4 => (int) ($row['star_4'] ?? 0),
            3 => (int) ($row['star_3'] ?? 0),
            2 => (int) ($row['star_2'] ?? 0),
            1 => (int) ($row['star_1'] ?? 0),
        ];

        $breakdown = [];
        $recommendCount = $stars[5] + $stars[4];
        $recommendPct = $total > 0 ? (int) round(($recommendCount / $total) * 100) : 100;

        foreach ($stars as $star => $count) {
            $pct = $total > 0 ? (int) round(($count / $total) * 100) : 0;
            $breakdown[$star] = [
                'count' => $count,
                'percentage' => $pct,
            ];
        }

        return [
            'total_reviews' => $total,
            'average_rating' => $avg,
            'recommend_percent' => $recommendPct,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Submit a customer review and update product aggregated metrics.
     */
    public function submitReview(array $data): int
    {
        $sql = "INSERT INTO `{$this->table}` 
                (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`)
                VALUES (:pid, :uid, :name, :rating, :title, :comment, :verified, :status)";

        $status = $data['status'] ?? 'approved'; // Auto-approve for demo / verified workflows

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'pid' => (int) $data['product_id'],
            'uid' => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'name' => trim((string) $data['customer_name']),
            'rating' => max(1, min(5, (int) $data['rating'])),
            'title' => !empty($data['title']) ? trim((string) $data['title']) : null,
            'comment' => trim((string) $data['comment']),
            'verified' => !empty($data['is_verified_purchase']) ? 1 : 0,
            'status' => $status,
        ]);

        $reviewId = (int) $this->getConnection()->lastInsertId();

        if ($status === 'approved') {
            $this->recalculateProductRating((int) $data['product_id']);
        }

        return $reviewId;
    }

    /**
     * Recalculate average rating and reviews_count on the products table.
     */
    public function recalculateProductRating(int $productId): void
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as cnt, COALESCE(ROUND(AVG(rating), 2), 0.00) as avg_rating
            FROM `{$this->table}`
            WHERE product_id = :pid AND status = 'approved'
        ");
        $stmt->execute(['pid' => $productId]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);

        $cnt = (int) ($res['cnt'] ?? 0);
        $avg = (float) ($res['avg_rating'] ?? 0);

        $upStmt = $db->prepare("
            UPDATE `products`
            SET rating = :avg, reviews_count = :cnt
            WHERE id = :pid
        ");
        $upStmt->execute(['avg' => $avg, 'cnt' => $cnt, 'pid' => $productId]);
    }

    /**
     * Check if a customer is eligible to review a product.
     * PRD Section 72 & Worklog Page 19: Only customers who have purchased
     * the delivered product can submit a review.
     *
     * @param int $userId
     * @param int $productId
     * @return bool
     */
    public function isCustomerEligible(int $userId, int $productId): bool
    {
        $eligibility = $this->getReviewEligibility($userId, $productId);
        return $eligibility['can_review'] === true;
    }

    /**
     * Comprehensive Review Eligibility Assessment.
     * Evaluates whether a customer can review a product based on strict business rules:
     * 1. Must be authenticated.
     * 2. Must not have already reviewed the product.
     * 3. Must have ordered the product.
     * 4. The order must be delivered.
     * 5. The product/order must NOT have been returned or refunded.
     *
     * @param int $userId
     * @param int $productId
     * @return array{can_review: bool, status: string, message: string, order_number: ?string, review?: ?array}
     */
    public function getReviewEligibility(int $userId, int $productId): array
    {
        // 1. Authentication check
        if ($userId <= 0) {
            return [
                'can_review' => false,
                'status' => 'not_logged_in',
                'message' => 'Please log in to your account to review this product. Only verified buyers can submit reviews.',
                'order_number' => null,
            ];
        }

        if ($productId <= 0) {
            return [
                'can_review' => false,
                'status' => 'invalid_product',
                'message' => 'Invalid product specified.',
                'order_number' => null,
            ];
        }

        $db = $this->getConnection();

        // 2. Check if user has already submitted a review for this product
        $revStmt = $db->prepare("SELECT id, rating, title, comment, status, created_at FROM `{$this->table}` WHERE `user_id` = :uid AND `product_id` = :pid LIMIT 1");
        $revStmt->execute(['uid' => $userId, 'pid' => $productId]);
        $existingReview = $revStmt->fetch(PDO::FETCH_ASSOC);

        if ($existingReview) {
            return [
                'can_review' => false,
                'status' => 'already_reviewed',
                'message' => 'You have already submitted a review for this product.',
                'order_number' => null,
                'review' => $existingReview,
            ];
        }

        // 3. Find all orders by this user containing this product
        $orderSql = "
            SELECT o.id, o.order_number, o.order_status, o.created_at, oi.id AS order_item_id
            FROM `orders` o
            JOIN `order_items` oi ON o.id = oi.order_id
            WHERE o.user_id = :uid AND oi.product_id = :pid
            ORDER BY o.id DESC
        ";
        $stmt = $db->prepare($orderSql);
        $stmt->execute(['uid' => $userId, 'pid' => $productId]);
        $userProductOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Case A: User has never ordered this product
        if (empty($userProductOrders)) {
            return [
                'can_review' => false,
                'status' => 'not_purchased',
                'message' => 'You have not purchased this product yet. Only customers who have ordered and received this item can write a review.',
                'order_number' => null,
            ];
        }

        // Filter out cancelled or failed orders for active check
        $activeOrders = array_values(array_filter($userProductOrders, function ($o) {
            return !in_array($o['order_status'], ['cancelled', 'failed'], true);
        }));

        if (empty($activeOrders)) {
            return [
                'can_review' => false,
                'status' => 'not_purchased',
                'message' => 'You have not purchased this product yet. Please place an order to review this product.',
                'order_number' => null,
            ];
        }

        // Check for delivered orders
        $deliveredOrders = array_values(array_filter($activeOrders, function ($o) {
            return $o['order_status'] === 'delivered';
        }));

        // Case B: User ordered, but no order has been delivered yet
        if (empty($deliveredOrders)) {
            $latestOrder = reset($activeOrders);
            return [
                'can_review' => false,
                'status' => 'order_not_delivered',
                'message' => 'Your order for this product is currently being processed or shipped. Please wait until your order is delivered to submit a review.',
                'order_number' => $latestOrder['order_number'] ?? null,
                'order_status' => $latestOrder['order_status'] ?? 'pending',
            ];
        }

        // Case C: Check if ANY delivered order was kept (NOT returned)
        $eligibleOrder = null;
        $hasReturned = false;

        foreach ($deliveredOrders as $delOrder) {
            $orderId = (int) $delOrder['id'];
            $orderItemId = (int) ($delOrder['order_item_id'] ?? 0);

            // Check if order status is returned or refunded
            if (in_array($delOrder['order_status'], ['returned', 'refunded'], true)) {
                $hasReturned = true;
                continue;
            }

            // Check return_requests table (if return was initiated/approved/refunded)
            $retStmt = $db->prepare("
                SELECT COUNT(*) FROM `return_requests` 
                WHERE `user_id` = :uid 
                  AND `order_id` = :oid 
                  AND (`order_item_id` = :oiid OR `product_id` = :pid)
                  AND `status` NOT IN ('rejected')
            ");
            $retStmt->execute([
                'uid' => $userId,
                'oid' => $orderId,
                'oiid' => $orderItemId,
                'pid' => $productId,
            ]);
            $returnCount = (int) $retStmt->fetchColumn();

            if ($returnCount > 0) {
                $hasReturned = true;
                continue;
            }

            // Delivered and not returned!
            $eligibleOrder = $delOrder;
            break;
        }

        // Case D: All delivered orders for this product were returned
        if (!$eligibleOrder && $hasReturned) {
            return [
                'can_review' => false,
                'status' => 'returned',
                'message' => 'This product was returned. In accordance with store policy, reviews cannot be submitted for returned items.',
                'order_number' => $deliveredOrders[0]['order_number'] ?? null,
            ];
        }

        // Case E: Eligible! Delivered and kept
        if ($eligibleOrder) {
            return [
                'can_review' => true,
                'status' => 'eligible',
                'message' => 'You are verified to review this product.',
                'order_number' => $eligibleOrder['order_number'] ?? null,
            ];
        }

        return [
            'can_review' => false,
            'status' => 'order_not_delivered',
            'message' => 'Please wait until your order is delivered to submit a review.',
            'order_number' => $deliveredOrders[0]['order_number'] ?? null,
        ];
    }

    /**
     * Check if a user has already reviewed a product.
     *
     * @param int $userId
     * @param int $productId
     * @return bool
     */
    public function hasUserReviewed(int $userId, int $productId): bool
    {
        if ($userId <= 0 || $productId <= 0) {
            return false;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM `{$this->table}`
            WHERE `user_id` = :uid AND `product_id` = :pid
        ");
        $stmt->execute(['uid' => $userId, 'pid' => $productId]);
        return ((int) $stmt->fetchColumn()) > 0;
    }

    /**
     * Get the existing review of a specific customer for a product.
     *
     * @param int $userId
     * @param int $productId
     * @return array|null
     */
    public function getUserReviewForProduct(int $userId, int $productId): ?array
    {
        if ($userId <= 0 || $productId <= 0) {
            return null;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `{$this->table}`
            WHERE `user_id` = :uid AND `product_id` = :pid
            LIMIT 1
        ");
        $stmt->execute(['uid' => $userId, 'pid' => $productId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get all reviews submitted by a specific customer.
     *
     * @param int $userId
     * @return array<Review>
     */
    public function getByUserId(int $userId): array
    {
        $sql = "SELECT r.*, p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail
                FROM `{$this->table}` r
                JOIN `products` p ON r.product_id = p.id
                WHERE r.user_id = :uid
                ORDER BY r.id DESC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Review($row), $rows);
    }

    /**
     * Get products from delivered orders that the customer has not yet reviewed,
     * excluding any returned products or refunded orders.
     *
     * @param int $userId
     * @return array<array<string, mixed>>
     */
    public function getEligiblePendingProducts(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $sql = "SELECT DISTINCT p.id, p.name, p.slug, p.thumbnail, p.price, o.order_number, o.created_at as ordered_at
                FROM `orders` o
                JOIN `order_items` oi ON o.id = oi.order_id
                JOIN `products` p ON oi.product_id = p.id
                WHERE o.user_id = :uid
                  AND o.order_status = 'delivered'
                  AND o.order_status NOT IN ('returned', 'refunded')
                  AND NOT EXISTS (
                      SELECT 1 FROM `return_requests` rr 
                      WHERE rr.user_id = :uid2 
                        AND rr.order_id = o.id 
                        AND (rr.product_id = p.id OR rr.order_item_id = oi.id)
                        AND rr.status NOT IN ('rejected')
                  )
                  AND p.id NOT IN (
                      SELECT product_id FROM `{$this->table}` WHERE user_id = :uid3
                  )
                ORDER BY o.id DESC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['uid' => $userId, 'uid2' => $userId, 'uid3' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Delete a review for a user and recalculate rating.
     *
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("SELECT product_id, status FROM `{$this->table}` WHERE `id` = :id AND `user_id` = :uid LIMIT 1");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $review = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$review) {
            return false;
        }

        $delStmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id AND `user_id` = :uid");
        $deleted = $delStmt->execute(['id' => $id, 'uid' => $userId]);

        if ($deleted && $review['status'] === 'approved') {
            $this->recalculateProductRating((int) $review['product_id']);
        }

        return $deleted;
    }

    /**
     * Update review moderation status.
     *
     * @param int $id
     * @param string $status ('approved', 'pending', 'rejected')
     * @return bool
     */
    public function updateStatus(int $id, string $status): bool
    {
        $db = $this->getConnection();
        $allowed = ['pending', 'approved', 'rejected'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $db->prepare("SELECT product_id FROM `{$this->table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $productId = $stmt->fetchColumn();

        if ($productId === false) {
            return false;
        }

        $upStmt = $db->prepare("UPDATE `{$this->table}` SET `status` = :status, `updated_at` = NOW() WHERE `id` = :id");
        $success = $upStmt->execute(['status' => $status, 'id' => $id]);

        if ($success) {
            $this->recalculateProductRating((int) $productId);
        }

        return $success;
    }

    /**
     * Retrieve paginated reviews for admin panel with search, filters, and tab counts.
     * Conforms to PRD Section 93 (Review Admin) & Worklog Step 34.
     *
     * @param array $filters
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getReviewsForAdmin(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $db = $this->getConnection();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        // 1. Tab Counts and KPI Metrics
        $countsStmt = $db->query("
            SELECT 
                COUNT(*) AS count_all,
                COALESCE(SUM(CASE WHEN `status` = 'pending' THEN 1 ELSE 0 END), 0) AS count_pending,
                COALESCE(SUM(CASE WHEN `status` = 'approved' THEN 1 ELSE 0 END), 0) AS count_approved,
                COALESCE(SUM(CASE WHEN `status` = 'rejected' THEN 1 ELSE 0 END), 0) AS count_rejected,
                COALESCE(ROUND(AVG(CASE WHEN `status` = 'approved' THEN `rating` ELSE NULL END), 1), 0.0) AS avg_rating
            FROM `{$this->table}`
        ");
        $countsRow = $countsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $tabCounts = [
            'all' => (int) ($countsRow['count_all'] ?? 0),
            'pending' => (int) ($countsRow['count_pending'] ?? 0),
            'approved' => (int) ($countsRow['count_approved'] ?? 0),
            'rejected' => (int) ($countsRow['count_rejected'] ?? 0),
        ];

        $kpis = [
            'total_reviews' => (int) ($countsRow['count_all'] ?? 0),
            'pending_reviews' => (int) ($countsRow['count_pending'] ?? 0),
            'approved_reviews' => (int) ($countsRow['count_approved'] ?? 0),
            'rejected_reviews' => (int) ($countsRow['count_rejected'] ?? 0),
            'average_rating' => (float) ($countsRow['avg_rating'] ?? 0.0),
        ];

        // 2. Build Filtered Query
        $whereClauses = ["1=1"];
        $params = [];

        // Status tab / filter: pending, approved, rejected
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $st = strtolower(trim((string) $filters['status']));
            if (in_array($st, ['pending', 'approved', 'rejected'], true)) {
                $whereClauses[] = "r.status = :filter_status";
                $params['filter_status'] = $st;
            }
        }

        // Rating filter: 1 to 5
        if (!empty($filters['rating']) && $filters['rating'] !== 'all') {
            $ratingVal = (int) $filters['rating'];
            if ($ratingVal >= 1 && $ratingVal <= 5) {
                $whereClauses[] = "r.rating = :filter_rating";
                $params['filter_rating'] = $ratingVal;
            }
        }

        // Search: product name, reviewer name, title, comment
        if (!empty($filters['search'])) {
            $searchTerm = trim((string) $filters['search']);
            $whereClauses[] = "(p.name LIKE :q_pname OR r.customer_name LIKE :q_cname OR r.title LIKE :q_title OR r.comment LIKE :q_comment)";
            $params['q_pname'] = '%' . $searchTerm . '%';
            $params['q_cname'] = '%' . $searchTerm . '%';
            $params['q_title'] = '%' . $searchTerm . '%';
            $params['q_comment'] = '%' . $searchTerm . '%';
        }

        $whereSql = implode(' AND ', $whereClauses);

        // 3. Sorting
        $sort = strtolower(trim((string) ($filters['sort'] ?? 'newest')));
        $orderBy = match ($sort) {
            'oldest' => "r.created_at ASC, r.id ASC",
            'rating_desc' => "r.rating DESC, r.created_at DESC",
            'rating_asc' => "r.rating ASC, r.created_at DESC",
            default => "r.created_at DESC, r.id DESC",
        };

        // 4. Total Count
        $countSql = "SELECT COUNT(*) FROM `{$this->table}` r LEFT JOIN `products` p ON r.product_id = p.id WHERE {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // 5. Paginated Review Data
        $dataSql = "
            SELECT r.*,
                   COALESCE(p.name, 'Unknown / Deleted Product') AS product_name,
                   COALESCE(p.slug, '') AS product_slug,
                   p.thumbnail AS product_thumbnail,
                   u.email AS customer_email
            FROM `{$this->table}` r
            LEFT JOIN `products` p ON r.product_id = p.id
            LEFT JOIN `users` u ON r.user_id = u.id
            WHERE {$whereSql}
            ORDER BY {$orderBy}
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $dataStmt = $db->prepare($dataSql);
        $dataStmt->execute($params);
        $reviews = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        $lastPage = max(1, (int) ceil($total / $perPage));

        return [
            'reviews' => $reviews,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
            'tab_counts' => $tabCounts,
            'kpis' => $kpis,
            'filters' => [
                'status' => $filters['status'] ?? 'all',
                'rating' => $filters['rating'] ?? 'all',
                'search' => $filters['search'] ?? '',
                'sort' => $sort,
            ],
        ];
    }

    /**
     * Find a single review with product and user details for admin.
     *
     * @param int $id
     * @return array|null
     */
    public function findReviewForAdmin(int $id): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT r.*,
                   p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail,
                   u.email AS customer_email, u.phone AS customer_phone
            FROM `{$this->table}` r
            JOIN `products` p ON r.product_id = p.id
            LEFT JOIN `users` u ON r.user_id = u.id
            WHERE r.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Approve a review for admin and recalculate product rating.
     *
     * @param int $id
     * @return bool
     */
    public function approveReviewAdmin(int $id): bool
    {
        return $this->updateStatus($id, 'approved');
    }

    /**
     * Reject a review for admin and recalculate product rating.
     *
     * @param int $id
     * @return bool
     */
    public function rejectReviewAdmin(int $id): bool
    {
        return $this->updateStatus($id, 'rejected');
    }

    /**
     * Delete a review for admin and recalculate product rating if it was approved.
     *
     * @param int $id
     * @return bool
     */
    public function deleteReviewAdmin(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT product_id, status FROM `{$this->table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $review = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$review) {
            return false;
        }

        $delStmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id");
        $deleted = $delStmt->execute(['id' => $id]);

        if ($deleted && $review['status'] === 'approved') {
            $this->recalculateProductRating((int) $review['product_id']);
        }

        return $deleted;
    }

    /**
     * Bulk moderate multiple reviews (approve, reject, delete).
     *
     * @param array $ids
     * @param string $action ('approve', 'reject', 'delete')
     * @return int Count of modified reviews
     */
    public function bulkModerate(array $ids, string $action): int
    {
        $count = 0;
        foreach ($ids as $rawId) {
            $id = (int) $rawId;
            if ($id <= 0) {
                continue;
            }

            $success = match ($action) {
                'approve' => $this->approveReviewAdmin($id),
                'reject' => $this->rejectReviewAdmin($id),
                'delete' => $this->deleteReviewAdmin($id),
                default => false,
            };

            if ($success) {
                $count++;
            }
        }

        return $count;
    }
}
