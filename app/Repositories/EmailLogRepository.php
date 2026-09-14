<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\EmailLog;
use PDO;

class EmailLogRepository extends BaseRepository
{
    protected string $table = 'email_logs';
    protected ?string $modelClass = EmailLog::class;

    /**
     * Record an email dispatch attempt.
     */
    public function logEmail(
        string $recipientEmail,
        ?string $recipientName,
        string $subject,
        string $template,
        array $payload,
        string $status = 'sent',
        ?string $errorMessage = null
    ): int {
        $db = $this->getConnection();

        $sentAt = in_array($status, ['sent', 'simulated'], true) ? date('Y-m-d H:i:s') : null;

        $sql = "INSERT INTO `{$this->table}` 
                (`recipient_email`, `recipient_name`, `subject`, `template`, `payload`, `status`, `error_message`, `sent_at`, `created_at`) 
                VALUES (:email, :name, :subject, :template, :payload, :status, :err, :sent_at, NOW())";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'email' => $recipientEmail,
            'name' => $recipientName,
            'subject' => $subject,
            'template' => $template,
            'payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'status' => $status,
            'err' => $errorMessage,
            'sent_at' => $sentAt,
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * Retrieve filtered email notification logs.
     *
     * @return array<int, EmailLog>
     */
    public function getLogs(array $filters = [], int $limit = 50, int $offset = 0): array
    {
        $db = $this->getConnection();
        $conditions = [];
        $params = [];

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $conditions[] = "`status` = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['template'])) {
            $conditions[] = "`template` = :template";
            $params['template'] = $filters['template'];
        }

        if (!empty($filters['search'])) {
            $conditions[] = "(`recipient_email` LIKE :search_email OR `recipient_name` LIKE :search_name OR `subject` LIKE :search_subj)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params['search_email'] = $searchTerm;
            $params['search_name'] = $searchTerm;
            $params['search_subj'] = $searchTerm;
        }

        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $sql = "SELECT * FROM `{$this->table}` {$whereClause} ORDER BY `id` DESC LIMIT " . (int) $limit . " OFFSET " . (int) $offset;

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return array_map(fn($row) => new EmailLog($row), $rows);
    }

    /**
     * Count total logs for filters.
     */
    public function countTotal(array $filters = []): int
    {
        $db = $this->getConnection();
        $conditions = [];
        $params = [];

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $conditions[] = "`status` = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['template'])) {
            $conditions[] = "`template` = :template";
            $params['template'] = $filters['template'];
        }

        if (!empty($filters['search'])) {
            $conditions[] = "(`recipient_email` LIKE :c_search_email OR `recipient_name` LIKE :c_search_name OR `subject` LIKE :c_search_subj)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params['c_search_email'] = $searchTerm;
            $params['c_search_name'] = $searchTerm;
            $params['c_search_subj'] = $searchTerm;
        }

        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $sql = "SELECT COUNT(*) FROM `{$this->table}` {$whereClause}";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Aggregate statistics for email activity.
     */
    public function getStats(): array
    {
        $db = $this->getConnection();

        $sql = "SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN `status` = 'sent' THEN 1 ELSE 0 END) as sent,
            SUM(CASE WHEN `status` = 'failed' THEN 1 ELSE 0 END) as failed,
            SUM(CASE WHEN `status` = 'simulated' THEN 1 ELSE 0 END) as simulated
        FROM `{$this->table}`";

        $stmt = $db->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total' => (int) ($row['total'] ?? 0),
            'sent' => (int) ($row['sent'] ?? 0),
            'failed' => (int) ($row['failed'] ?? 0),
            'simulated' => (int) ($row['simulated'] ?? 0),
        ];
    }

    /**
     * Find single log by ID.
     */
    public function findById(int $id): ?EmailLog
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `{$this->table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new EmailLog($row) : null;
    }

    /**
     * Delete log by ID.
     */
    public function deleteLog(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id LIMIT 1");
        return $stmt->execute(['id' => $id]);
    }
}
