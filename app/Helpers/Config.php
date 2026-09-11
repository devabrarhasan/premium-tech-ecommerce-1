<?php

namespace App\Helpers;

class Config
{
    /**
     * Cached configuration repository.
     *
     * @var array<string, mixed>
     */
    private static array $items = [];

    /**
     * Get a configuration item using dot notation (e.g. 'app.name', 'database.connections.mysql.host').
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $parts = explode('.', $key);
        $file = array_shift($parts);

        if (!isset(self::$items[$file])) {
            $path = dirname(__DIR__, 2) . '/config/' . $file . '.php';
            if (file_exists($path)) {
                self::$items[$file] = require $path;
            } else {
                return $default;
            }
        }

        $target = self::$items[$file];
        foreach ($parts as $segment) {
            if (is_array($target) && array_key_exists($segment, $target)) {
                $target = $target[$segment];
            } else {
                return $default;
            }
        }

        return $target;
    }
}
