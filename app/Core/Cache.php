<?php

declare(strict_types=1);

namespace App\Core;

/**
 * High-Performance File & In-Memory Cache Manager
 * Phase 17 — Step 47 (Performance Optimization & PRD Section 108)
 *
 * Provides sub-millisecond in-memory runtime caching backed by atomic
 * file caching in storage/cache/ with automatic TTL expiration.
 */
class Cache
{
    /**
     * In-memory cache for current request lifecycle (L1 Cache).
     *
     * @var array<string, mixed>
     */
    private static array $memory = [];

    /**
     * Cache directory path.
     */
    private static ?string $storagePath = null;

    /**
     * Get the cache storage directory, ensuring it exists.
     */
    public static function getStoragePath(): string
    {
        if (self::$storagePath === null) {
            $basePath = defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 2);
            self::$storagePath = $basePath . '/storage/cache';
            if (!is_dir(self::$storagePath)) {
                @mkdir(self::$storagePath, 0775, true);
            }
        }
        return self::$storagePath;
    }

    /**
     * Generate file path for a cache key.
     */
    private static function getFilePath(string $key): string
    {
        $hash = hash('sha256', $key);
        return self::getStoragePath() . '/' . $hash . '.cache';
    }

    /**
     * Retrieve an item from the cache.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        // 1. Check L1 memory cache first (instant)
        if (array_key_exists($key, self::$memory)) {
            return self::$memory[$key];
        }

        // 2. Check L2 file cache
        $file = self::getFilePath($key);
        if (!file_exists($file)) {
            return $default;
        }

        $raw = @file_get_contents($file);
        if ($raw === false || strlen($raw) < 10) {
            @unlink($file);
            return $default;
        }

        $expiresAt = (int) substr($raw, 0, 10);
        if ($expiresAt !== 0 && $expiresAt < time()) {
            @unlink($file);
            return $default;
        }

        $serialized = substr($raw, 10);
        $value = @unserialize($serialized);

        if ($value === false && $serialized !== serialize(false)) {
            @unlink($file);
            return $default;
        }

        self::$memory[$key] = $value;
        return $value;
    }

    /**
     * Store an item in the cache with a specified TTL in seconds.
     *
     * @param string $key
     * @param mixed $value
     * @param int $ttlSeconds (0 for permanent until cleared)
     * @return bool
     */
    public static function set(string $key, mixed $value, int $ttlSeconds = 3600): bool
    {
        self::$memory[$key] = $value;

        $expiresAt = $ttlSeconds > 0 ? time() + $ttlSeconds : 0;
        $header = sprintf('%010d', $expiresAt);
        $data = $header . serialize($value);

        $file = self::getFilePath($key);
        $temp = $file . '.' . uniqid('tmp_', true);

        // Atomic write to prevent race conditions
        if (@file_put_contents($temp, $data, LOCK_EX) !== false) {
            return @rename($temp, $file);
        }

        return false;
    }

    /**
     * Check if an item exists and is not expired.
     */
    public static function has(string $key): bool
    {
        if (array_key_exists($key, self::$memory)) {
            return true;
        }

        $file = self::getFilePath($key);
        if (!file_exists($file)) {
            return false;
        }

        $fp = @fopen($file, 'rb');
        if (!$fp) {
            return false;
        }

        $header = fread($fp, 10);
        fclose($fp);

        if (strlen($header) < 10) {
            @unlink($file);
            return false;
        }

        $expiresAt = (int) $header;
        if ($expiresAt !== 0 && $expiresAt < time()) {
            @unlink($file);
            return false;
        }

        return true;
    }

    /**
     * Get an item from cache, or execute the given callback and store the result.
     *
     * @param string $key
     * @param int $ttlSeconds
     * @param callable $callback
     * @return mixed
     */
    public static function remember(string $key, int $ttlSeconds, callable $callback): mixed
    {
        $value = self::get($key);

        if ($value !== null) {
            return $value;
        }

        $value = $callback();
        self::set($key, $value, $ttlSeconds);

        return $value;
    }

    /**
     * Remove an item from the cache.
     */
    public static function forget(string $key): bool
    {
        unset(self::$memory[$key]);
        $file = self::getFilePath($key);
        if (file_exists($file)) {
            return @unlink($file);
        }
        return true;
    }

    /**
     * Retrieve an item and delete it immediately.
     */
    public static function pull(string $key, mixed $default = null): mixed
    {
        $value = self::get($key, $default);
        self::forget($key);
        return $value;
    }

    /**
     * Flush all items from the cache.
     */
    public static function flush(): bool
    {
        self::$memory = [];
        $dir = self::getStoragePath();
        if (!is_dir($dir)) {
            return true;
        }

        $files = glob($dir . '/*.cache');
        if ($files) {
            foreach ($files as $f) {
                @unlink($f);
            }
        }

        return true;
    }
}
