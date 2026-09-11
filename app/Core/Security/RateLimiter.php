<?php

declare(strict_types=1);

namespace App\Core\Security;

class RateLimiter
{
    private static string $storagePath = '';

    private static function getStorageDir(): string
    {
        if (self::$storagePath === '') {
            self::$storagePath = ROOT_PATH . '/storage/cache/rate_limits';
            if (!is_dir(self::$storagePath)) {
                mkdir(self::$storagePath, 0777, true);
            }
        }
        return self::$storagePath;
    }

    private static function getFilePath(string $key): string
    {
        $hash = md5($key);
        return self::getStorageDir() . '/' . $hash . '.json';
    }

    /**
     * Determine if the given key has been "accessed" too many times.
     */
    public static function tooManyAttempts(string $key, int $maxAttempts): bool
    {
        $file = self::getFilePath($key);
        if (!file_exists($file)) {
            return false;
        }

        $data = json_decode((string) file_get_contents($file), true);
        if (!$data || !isset($data['attempts'], $data['reset_at'])) {
            return false;
        }

        if (time() >= $data['reset_at']) {
            @unlink($file);
            return false;
        }

        return $data['attempts'] >= $maxAttempts;
    }

    /**
     * Increment the counter for a given key for a given decay time in seconds.
     */
    public static function hit(string $key, int $decaySeconds = 60): int
    {
        $file = self::getFilePath($key);
        $now = time();

        if (file_exists($file)) {
            $data = json_decode((string) file_get_contents($file), true);
            if ($data && isset($data['reset_at']) && $now < $data['reset_at']) {
                $data['attempts'] = ($data['attempts'] ?? 0) + 1;
                file_put_contents($file, json_encode($data));
                return $data['attempts'];
            }
        }

        $data = [
            'attempts' => 1,
            'reset_at' => $now + $decaySeconds,
        ];
        file_put_contents($file, json_encode($data));

        return 1;
    }

    /**
     * Get the number of remaining attempts for a given key.
     */
    public static function remaining(string $key, int $maxAttempts = 60): int
    {
        $file = self::getFilePath($key);
        if (!file_exists($file)) {
            return $maxAttempts;
        }

        $data = json_decode((string) file_get_contents($file), true);
        if (!$data || time() >= ($data['reset_at'] ?? 0)) {
            return $maxAttempts;
        }

        return max(0, $maxAttempts - ($data['attempts'] ?? 0));
    }

    /**
     * Get the number of seconds until the "key" is accessible again.
     */
    public static function availableIn(string $key): int
    {
        $file = self::getFilePath($key);
        if (!file_exists($file)) {
            return 0;
        }

        $data = json_decode((string) file_get_contents($file), true);
        if (!$data || !isset($data['reset_at'])) {
            return 0;
        }

        return max(0, $data['reset_at'] - time());
    }

    /**
     * Clear the hits and lockout for the given key.
     */
    public static function clear(string $key): void
    {
        $file = self::getFilePath($key);
        if (file_exists($file)) {
            @unlink($file);
        }
    }
}
