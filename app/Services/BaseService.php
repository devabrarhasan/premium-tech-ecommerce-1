<?php

declare(strict_types=1);

namespace App\Services;

abstract class BaseService
{
    /**
     * Format a standard successful service response.
     */
    protected function success(mixed $data = null, string $message = 'Operation successful', int $code = 200): array
    {
        return [
            'success' => true,
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ];
    }

    /**
     * Format a standard error service response.
     */
    protected function error(string $message = 'An error occurred', int $code = 400, mixed $errors = null): array
    {
        return [
            'success' => false,
            'code' => $code,
            'message' => $message,
            'errors' => $errors,
        ];
    }
}
