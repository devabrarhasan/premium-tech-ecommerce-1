<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Wishlist;
use App\Models\WishlistItem;
use PDO;

class WishlistRepository extends BaseRepository
{
    protected string $table = 'wishlists';
    protected ?string $modelClass = Wishlist::class;

    /**
     * Get existing wishlist ID or create a new one for customer or guest session.
     */
    public function getOrCreateWishlist(?int $userId, ?string $sessionId): int
    {
        $db = $this->getConnection();

        if ($userId !== null && $userId > 0) {
            $stmt = $db->prepare("SELECT id FROM `{$this->table}` WHERE user_id = :uid LIMIT 1");
            $stmt->execute(['uid' => $userId]);
            $existingId = $stmt->fetchColumn();

            if ($existingId !== false) {
                return (int) $existingId;
            }

            // Create for user
            $insert = $db->prepare("INSERT INTO `{$this->table}` (`user_id`, `session_id`) VALUES (:uid, :sid)");
            $insert->execute([
                'uid' => $userId,
                'sid' => $sessionId ?: null,
            ]);
            return (int) $db->lastInsertId();
        }

        // Guest session
        if (empty($sessionId)) {
            $sessionId = session_id() ?: 'guest_' . bin2hex(random_bytes(16));
        }

        $stmt = $db->prepare("SELECT id FROM `{$this->table}` WHERE session_id = :sid AND user_id IS NULL LIMIT 1");
        $stmt->execute(['sid' => $sessionId]);
        $existingId = $stmt->fetchColumn();

        if ($existingId !== false) {
            return (int) $existingId;
        }

        $insert = $db->prepare("INSERT INTO `{$this->table}` (`user_id`, `session_id`) VALUES (NULL, :sid)");
        $insert->execute(['sid' => $sessionId]);
        return (int) $db->lastInsertId();
    }

    /**
     * Fetch all items in the user or guest wishlist with joined product metadata.
     */
    public function getWishlistItems(?int $userId, ?string $sessionId = null): array
    {
        $wishlistId = $this->getWishlistId($userId, $sessionId);
        if (!$wishlistId) {
            return [];
        }

        $sql = "SELECT wi.id AS item_id, wi.wishlist_id, wi.product_id, wi.created_at AS added_at,
                       p.name AS product_name, p.slug AS product_slug, p.sku AS product_sku,
                       p.price AS product_price, p.sale_price AS product_sale_price,
                       p.stock AS product_stock, p.low_stock_threshold,
                       p.thumbnail AS product_thumbnail, p.rating AS product_rating, 
                       p.reviews_count AS product_reviews_count, p.status AS product_status,
                       p.category_id, c.name AS category_name, c.slug AS category_slug,
                       b.name AS brand_name, b.slug AS brand_slug
                FROM `wishlist_items` wi
                JOIN `products` p ON wi.product_id = p.id
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE wi.wishlist_id = :wid AND p.status = 'published'
                ORDER BY wi.id DESC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['wid' => $wishlistId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new WishlistItem($row), $rows);
    }

    /**
     * Get total count of active published items in the wishlist.
     */
    public function getWishlistCount(?int $userId, ?string $sessionId = null): int
    {
        $wishlistId = $this->getWishlistId($userId, $sessionId);
        if (!$wishlistId) {
            return 0;
        }

        $sql = "SELECT COUNT(*) 
                FROM `wishlist_items` wi 
                JOIN `products` p ON wi.product_id = p.id 
                WHERE wi.wishlist_id = :wid AND p.status = 'published'";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['wid' => $wishlistId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Check if a specific product exists in the wishlist.
     */
    public function isInWishlist(int $productId, ?int $userId, ?string $sessionId): bool
    {
        $wishlistId = $this->getWishlistId($userId, $sessionId);
        if (!$wishlistId) {
            return false;
        }

        $sql = "SELECT COUNT(*) FROM `wishlist_items` WHERE wishlist_id = :wid AND product_id = :pid";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'wid' => $wishlistId,
            'pid' => $productId,
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Add product to wishlist.
     */
    public function add(int $productId, ?int $userId, ?string $sessionId): bool
    {
        $wishlistId = $this->getOrCreateWishlist($userId, $sessionId);

        $sql = "INSERT IGNORE INTO `wishlist_items` (`wishlist_id`, `product_id`) VALUES (:wid, :pid)";
        $stmt = $this->getConnection()->prepare($sql);
        return $stmt->execute([
            'wid' => $wishlistId,
            'pid' => $productId,
        ]);
    }

    /**
     * Remove product from wishlist.
     */
    public function remove(int $productId, ?int $userId, ?string $sessionId): bool
    {
        $wishlistId = $this->getWishlistId($userId, $sessionId);
        if (!$wishlistId) {
            return true;
        }

        $sql = "DELETE FROM `wishlist_items` WHERE `wishlist_id` = :wid AND `product_id` = :pid";
        $stmt = $this->getConnection()->prepare($sql);
        return $stmt->execute([
            'wid' => $wishlistId,
            'pid' => $productId,
        ]);
    }

    /**
     * Toggle product presence in wishlist.
     */
    public function toggle(int $productId, ?int $userId, ?string $sessionId): array
    {
        if ($this->isInWishlist($productId, $userId, $sessionId)) {
            $this->remove($productId, $userId, $sessionId);
            $inWishlist = false;
            $message = 'Removed from Wishlist';
        } else {
            $this->add($productId, $userId, $sessionId);
            $inWishlist = true;
            $message = 'Saved to Wishlist';
        }

        $count = $this->getWishlistCount($userId, $sessionId);

        return [
            'success' => true,
            'in_wishlist' => $inWishlist,
            'count' => $count,
            'message' => $message,
            'product_id' => $productId,
        ];
    }

    /**
     * Clear all items in the wishlist.
     */
    public function clear(?int $userId, ?string $sessionId): bool
    {
        $wishlistId = $this->getWishlistId($userId, $sessionId);
        if (!$wishlistId) {
            return true;
        }

        $stmt = $this->getConnection()->prepare("DELETE FROM `wishlist_items` WHERE `wishlist_id` = :wid");
        return $stmt->execute(['wid' => $wishlistId]);
    }

    /**
     * Merge guest session wishlist into customer account upon login/registration.
     */
    public function mergeGuestWishlist(string $sessionId, int $userId): void
    {
        if (empty($sessionId) || $userId <= 0) {
            return;
        }

        $db = $this->getConnection();

        // Check if guest wishlist exists
        $stmt = $db->prepare("SELECT id FROM `{$this->table}` WHERE session_id = :sid AND user_id IS NULL LIMIT 1");
        $stmt->execute(['sid' => $sessionId]);
        $guestWishlistId = $stmt->fetchColumn();

        if ($guestWishlistId === false) {
            return;
        }

        $guestWishlistId = (int) $guestWishlistId;
        $userWishlistId = $this->getOrCreateWishlist($userId, $sessionId);

        // Copy all guest items into user wishlist
        $copyStmt = $db->prepare("
            INSERT IGNORE INTO `wishlist_items` (`wishlist_id`, `product_id`)
            SELECT :user_wid, product_id 
            FROM `wishlist_items` 
            WHERE wishlist_id = :guest_wid
        ");
        $copyStmt->execute([
            'user_wid' => $userWishlistId,
            'guest_wid' => $guestWishlistId,
        ]);

        // Remove guest wishlist and its cascaded items
        $delStmt = $db->prepare("DELETE FROM `{$this->table}` WHERE id = :guest_wid");
        $delStmt->execute(['guest_wid' => $guestWishlistId]);
    }

    /**
     * Lookup existing wishlist ID without creating a new record.
     */
    private function getWishlistId(?int $userId, ?string $sessionId): ?int
    {
        $db = $this->getConnection();

        if ($userId !== null && $userId > 0) {
            $stmt = $db->prepare("SELECT id FROM `{$this->table}` WHERE user_id = :uid LIMIT 1");
            $stmt->execute(['uid' => $userId]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int) $id : null;
        }

        if (!empty($sessionId)) {
            $stmt = $db->prepare("SELECT id FROM `{$this->table}` WHERE session_id = :sid AND user_id IS NULL LIMIT 1");
            $stmt->execute(['sid' => $sessionId]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int) $id : null;
        }

        return null;
    }
}
