<?php

declare(strict_types=1);

namespace App\Repositories;

interface RepositoryInterface
{
    /**
     * Retrieve all records.
     */
    public function all(array $columns = ['*']): array;

    /**
     * Find a record by its primary key.
     */
    public function find(int|string $id): mixed;

    /**
     * Find first record matching a specific column value.
     */
    public function findBy(string $column, mixed $value): mixed;

    /**
     * Retrieve records matching a specific column value.
     */
    public function where(string $column, mixed $value): array;

    /**
     * Insert a new record and return its inserted ID.
     */
    public function create(array $data): int|string;

    /**
     * Update a record by its primary key.
     */
    public function update(int|string $id, array $data): bool;

    /**
     * Delete a record by its primary key.
     */
    public function delete(int|string $id): bool;
}
