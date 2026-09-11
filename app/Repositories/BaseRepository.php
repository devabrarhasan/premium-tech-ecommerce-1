<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use RuntimeException;

abstract class BaseRepository implements RepositoryInterface
{
    protected ?PDO $db;
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected ?string $modelClass = null;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db;
    }

    public function setConnection(PDO $db): self
    {
        $this->db = $db;
        return $this;
    }

    public function getConnection(): PDO
    {
        if ($this->db === null) {
            throw new RuntimeException("Database connection not established in " . static::class);
        }
        return $this->db;
    }

    public function all(array $columns = ['*']): array
    {
        $cols = implode(', ', $columns);
        $stmt = $this->getConnection()->query("SELECT {$cols} FROM {$this->table}");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($this->modelClass && class_exists($this->modelClass)) {
            return array_map(fn($row) => new $this->modelClass($row), $results);
        }

        return $results;
    }

    public function find(int|string $id): mixed
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        if ($this->modelClass && class_exists($this->modelClass)) {
            return new $this->modelClass($row);
        }

        return $row;
    }

    public function findBy(string $column, mixed $value): mixed
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM {$this->table} WHERE {$column} = :val LIMIT 1");
        $stmt->execute(['val' => $value]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        if ($this->modelClass && class_exists($this->modelClass)) {
            return new $this->modelClass($row);
        }

        return $row;
    }

    public function where(string $column, mixed $value): array
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM {$this->table} WHERE {$column} = :val");
        $stmt->execute(['val' => $value]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($this->modelClass && class_exists($this->modelClass)) {
            return array_map(fn($row) => new $this->modelClass($row), $results);
        }

        return $results;
    }

    public function create(array $data): int|string
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($data);

        return $this->getConnection()->lastInsertId();
    }

    public function update(int|string $id, array $data): bool
    {
        $fields = [];
        foreach ($data as $col => $val) {
            $fields[] = "{$col} = :{$col}";
        }
        $fieldsSql = implode(', ', $fields);

        $sql = "UPDATE {$this->table} SET {$fieldsSql} WHERE {$this->primaryKey} = :_primary_id";
        $stmt = $this->getConnection()->prepare($sql);
        $data['_primary_id'] = $id;

        return $stmt->execute($data);
    }

    public function delete(int|string $id): bool
    {
        $stmt = $this->getConnection()->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id");
        return $stmt->execute(['id' => $id]);
    }
}
