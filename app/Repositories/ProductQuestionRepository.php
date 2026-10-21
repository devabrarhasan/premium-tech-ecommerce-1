<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ProductQuestion;
use PDO;

class ProductQuestionRepository extends BaseRepository
{
    protected string $table = 'product_questions';
    protected ?string $modelClass = ProductQuestion::class;

    /**
     * Get questions for customer product details page.
     * Shows all answered public questions. If user is logged in, also shows their own pending questions.
     */
    public function getByProduct(int $productId, ?int $userId = null): array
    {
        $db = $this->getConnection();
        if ($userId && $userId > 0) {
            $sql = "
                SELECT pq.*, a.name AS admin_name
                FROM `{$this->table}` pq
                LEFT JOIN `admins` a ON pq.answered_by = a.id
                WHERE pq.product_id = :pid
                  AND ((pq.status = 'answered' AND pq.is_public = 1) OR (pq.user_id = :uid))
                ORDER BY (pq.status = 'answered') DESC, pq.id DESC
            ";
            $stmt = $db->prepare($sql);
            $stmt->execute(['pid' => $productId, 'uid' => $userId]);
        } else {
            $sql = "
                SELECT pq.*, a.name AS admin_name
                FROM `{$this->table}` pq
                LEFT JOIN `admins` a ON pq.answered_by = a.id
                WHERE pq.product_id = :pid
                  AND pq.status = 'answered'
                  AND pq.is_public = 1
                ORDER BY pq.id DESC
            ";
            $stmt = $db->prepare($sql);
            $stmt->execute(['pid' => $productId]);
        }

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($row) => new ProductQuestion($row), $rows);
    }

    /**
     * Get paginated questions for admin Asked Questions page with full product details.
     */
    public function getAllForAdmin(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $db = $this->getConnection();
        $where = ["1 = 1"];
        $params = [];

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'answered', 'rejected'], true)) {
            $where[] = "pq.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $where[] = "(pq.question LIKE :search OR pq.author_name LIKE :search OR p.name LIKE :search OR p.sku LIKE :search)";
            $params['search'] = '%' . trim((string)$filters['search']) . '%';
        }

        if (!empty($filters['product_id']) && is_numeric($filters['product_id'])) {
            $where[] = "pq.product_id = :pid";
            $params['pid'] = (int)$filters['product_id'];
        }

        $whereClause = implode(' AND ', $where);

        $sql = "
            SELECT pq.*,
                   p.name AS product_name,
                   p.slug AS product_slug,
                   p.sku AS product_sku,
                   p.thumbnail AS product_thumbnail,
                   c.name AS category_name,
                   a.name AS admin_name
            FROM `{$this->table}` pq
            INNER JOIN `products` p ON pq.product_id = p.id
            LEFT JOIN `categories` c ON p.category_id = c.id
            LEFT JOIN `admins` a ON pq.answered_by = a.id
            WHERE {$whereClause}
            ORDER BY (pq.status = 'pending') DESC, pq.id DESC
            LIMIT {$limit} OFFSET {$offset}
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new ProductQuestion($row), $rows);
    }

    public function countForAdmin(array $filters = []): int
    {
        $db = $this->getConnection();
        $where = ["1 = 1"];
        $params = [];

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'answered', 'rejected'], true)) {
            $where[] = "pq.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $where[] = "(pq.question LIKE :search OR pq.author_name LIKE :search OR p.name LIKE :search OR p.sku LIKE :search)";
            $params['search'] = '%' . trim((string)$filters['search']) . '%';
        }

        if (!empty($filters['product_id']) && is_numeric($filters['product_id'])) {
            $where[] = "pq.product_id = :pid";
            $params['pid'] = (int)$filters['product_id'];
        }

        $whereClause = implode(' AND ', $where);
        $sql = "
            SELECT COUNT(*)
            FROM `{$this->table}` pq
            INNER JOIN `products` p ON pq.product_id = p.id
            WHERE {$whereClause}
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function countPending(): int
    {
        $db = $this->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM `{$this->table}` WHERE `status` = 'pending'");
        return (int) ($stmt ? $stmt->fetchColumn() : 0);
    }

    public function countAnswered(): int
    {
        $db = $this->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM `{$this->table}` WHERE `status` = 'answered'");
        return (int) ($stmt ? $stmt->fetchColumn() : 0);
    }

    public function countTotal(): int
    {
        $db = $this->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM `{$this->table}`");
        return (int) ($stmt ? $stmt->fetchColumn() : 0);
    }

    public function findWithProduct(int $id): ?ProductQuestion
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT pq.*,
                   p.name AS product_name,
                   p.slug AS product_slug,
                   p.sku AS product_sku,
                   p.thumbnail AS product_thumbnail,
                   c.name AS category_name,
                   a.name AS admin_name
            FROM `{$this->table}` pq
            INNER JOIN `products` p ON pq.product_id = p.id
            LEFT JOIN `categories` c ON p.category_id = c.id
            LEFT JOIN `admins` a ON pq.answered_by = a.id
            WHERE pq.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new ProductQuestion($row) : null;
    }

    public function createQuestion(array $data): int
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            INSERT INTO `{$this->table}` (
                `product_id`, `user_id`, `author_name`, `author_email`, `question`, `status`, `is_public`, `created_at`
            ) VALUES (
                :product_id, :user_id, :author_name, :author_email, :question, 'pending', 1, NOW()
            )
        ");
        $stmt->execute([
            'product_id' => (int) $data['product_id'],
            'user_id' => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'author_name' => trim((string) $data['author_name']),
            'author_email' => !empty($data['author_email']) ? trim((string) $data['author_email']) : null,
            'question' => trim((string) $data['question']),
        ]);
        return (int) $db->lastInsertId();
    }

    public function answerQuestion(int $id, string $answer, int $adminId): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `{$this->table}`
            SET `answer` = :answer,
                `answered_by` = :admin_id,
                `answered_at` = NOW(),
                `status` = 'answered'
            WHERE `id` = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'answer' => trim($answer),
            'admin_id' => $adminId,
        ]);
    }

    public function deleteQuestion(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id");
        return $stmt->execute(['id' => $id]);
    }
}
