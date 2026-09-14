<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use Throwable;

/**
 * Setting Repository
 * Phase 15 — Step 44 (PRD Section 101 & Worklog Step 44)
 */
class SettingRepository extends BaseRepository
{
    protected string $table = 'settings';

    /**
     * Retrieve all settings mapped as key => value associative array.
     *
     * @return array<string, string|null>
     */
    public function getAllMapped(): array
    {
        $db = $this->getConnection();
        $stmt = $db->query("SELECT `key`, `value` FROM `{$this->table}`");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $mapped = [];
        foreach ($rows as $row) {
            $mapped[$row['key']] = $row['value'];
        }
        return $mapped;
    }

    /**
     * Retrieve settings belonging to a specific group as key => value.
     *
     * @param string $group
     * @return array<string, string|null>
     */
    public function getByGroup(string $group): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT `key`, `value` FROM `{$this->table}` WHERE `group` = :group");
        $stmt->execute(['group' => $group]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $mapped = [];
        foreach ($rows as $row) {
            $mapped[$row['key']] = $row['value'];
        }
        return $mapped;
    }

    /**
     * Retrieve a single setting by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT `value` FROM `{$this->table}` WHERE `key` = :key LIMIT 1");
        $stmt->execute(['key' => $key]);
        $val = $stmt->fetchColumn();

        if ($val === false || $val === null) {
            return $default;
        }

        return $val;
    }

    /**
     * Upsert a single setting key and value with its group.
     *
     * @param string $key
     * @param mixed $value
     * @param string $group
     * @return bool
     */
    public function set(string $key, mixed $value, string $group = 'general'): bool
    {
        $db = $this->getConnection();
        $valStr = is_bool($value) ? ($value ? '1' : '0') : (string) $value;

        $sql = "INSERT INTO `{$this->table}` (`group`, `key`, `value`, `created_at`, `updated_at`)
                VALUES (:group, :key, :value, NOW(), NOW())
                ON DUPLICATE KEY UPDATE `value` = :updateVal, `updated_at` = NOW()";

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            'group' => $group,
            'key' => $key,
            'value' => $valStr,
            'updateVal' => $valStr,
        ]);
    }

    /**
     * Bulk update or insert settings for a given group within a transaction.
     *
     * @param string $group
     * @param array<string, mixed> $data
     * @return bool
     */
    public function updateGroup(string $group, array $data): bool
    {
        $db = $this->getConnection();
        $inTx = $db->inTransaction();

        if (!$inTx) {
            $db->beginTransaction();
        }

        try {
            $sql = "INSERT INTO `{$this->table}` (`group`, `key`, `value`, `created_at`, `updated_at`)
                    VALUES (:group, :key, :value, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE `value` = :updateVal, `updated_at` = NOW()";
            $stmt = $db->prepare($sql);

            foreach ($data as $key => $value) {
                $valStr = is_bool($value) ? ($value ? '1' : '0') : (string) $value;
                $stmt->execute([
                    'group' => $group,
                    'key' => (string) $key,
                    'value' => $valStr,
                    'updateVal' => $valStr,
                ]);
            }

            if (!$inTx) {
                $db->commit();
            }
            return true;
        } catch (Throwable $e) {
            if (!$inTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}
