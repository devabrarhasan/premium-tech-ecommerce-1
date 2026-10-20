<?php

namespace App\Helpers;

class Env
{
    /**
     * Load environment variables from a .env file into $_ENV and putenv().
     */
    public static function load(string $filePath): void
    {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip comments and empty lines
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            // Must contain an equals sign
            if (!str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // Remove enclosing quotes if present
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }

            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv("{$key}={$value}");
            }
        }
    }

    /**
     * Update or append environment variables in the .env file.
     * Keeps formatting, comments, and structure intact.
     *
     * @param array<string, mixed> $keyValuePairs Key => Value pairs to update or append.
     * @param string|null $filePath Path to .env file (defaults to project root .env)
     * @return bool True on success, false on failure.
     */
    public static function write(array $keyValuePairs, ?string $filePath = null): bool
    {
        $filePath = $filePath ?? (defined('ROOT_PATH') ? ROOT_PATH . '/.env' : dirname(__DIR__, 2) . '/.env');

        // Always update runtime memory first
        foreach ($keyValuePairs as $k => $v) {
            $strVal = (string) $v;
            $_ENV[$k] = $strVal;
            putenv("{$k}={$strVal}");
        }

        if (!file_exists($filePath) || !is_writable($filePath)) {
            return false;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return false;
        }

        $handledKeys = [];
        $newLines = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // Preserve comments, empty lines, and lines without '='
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($line, '=')) {
                $newLines[] = $line;
                continue;
            }

            [$key, $origVal] = explode('=', $line, 2);
            $key = trim($key);

            if (array_key_exists($key, $keyValuePairs)) {
                $val = (string) $keyValuePairs[$key];
                $formattedVal = self::formatValue($val);
                $newLines[] = "{$key}={$formattedVal}";
                $handledKeys[$key] = true;
            } else {
                $newLines[] = $line;
            }
        }

        // Append any new keys that weren't already present in .env
        $hasAppended = false;
        foreach ($keyValuePairs as $key => $val) {
            if (!isset($handledKeys[$key])) {
                if (!$hasAppended) {
                    $newLines[] = "";
                    $hasAppended = true;
                }
                $formattedVal = self::formatValue((string) $val);
                $newLines[] = "{$key}={$formattedVal}";
            }
        }

        $content = implode("\n", $newLines) . "\n";
        return file_put_contents($filePath, $content, LOCK_EX) !== false;
    }

    /**
     * Safely format a value for .env output (quoting when spaces/special chars are present).
     */
    private static function formatValue(string $value): string
    {
        if (preg_match('/[\s#"\'=\\\\]/', $value) || $value === '') {
            return '"' . addcslashes($value, '"\\$') . '"';
        }
        return $value;
    }
}
