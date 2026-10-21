<?php

declare(strict_types=1);

namespace App\Core\Security;

class PathTraversal
{
    /**
     * Sanitize a filename to prevent path traversal and illegal characters.
     *
     * @param string $filename
     * @return string
     */
    public static function sanitizeFilename(string $filename): string
    {
        // 1. Remove null bytes and control characters
        $clean = preg_replace('/[\x00-\x1F\x7F]/', '', $filename);

        // 2. Extract base name to strip any directory path prefixes
        $clean = basename(str_replace('\\', '/', (string) $clean));

        // 3. Strip directory traversal sequences
        $clean = str_replace(['..', '/', '\\'], '', $clean);

        // 4. Keep safe alphanumeric characters, dashes, underscores, and dots
        $clean = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $clean);

        // 5. Avoid hidden files starting with dot
        $clean = ltrim((string) $clean, '.');

        return $clean !== '' ? $clean : 'file_' . bin2hex(random_bytes(4));
    }

    /**
     * Normalize a relative path, stripping directory traversal patterns.
     */
    public static function sanitizeRelativePath(string $path): string
    {
        // Decode URL encodings that might hide directory traversal
        $decoded = rawurldecode($path);

        // Remove null bytes
        $clean = str_replace(chr(0), '', $decoded);

        // Normalize slashes
        $clean = str_replace('\\', '/', $clean);

        // Remove multiple consecutive slashes
        $clean = preg_replace('#/+#', '/', $clean);

        // Prevent traversal tokens
        $segments = explode('/', (string) $clean);
        $safeSegments = [];

        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                continue; // Skip traversal attempt
            }
            $safeSegments[] = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $segment);
        }

        return implode('/', $safeSegments);
    }

    /**
     * Assert that a target path resides strictly within the designated base directory.
     * Throws SecurityException if path escapes base directory.
     *
     * @param string $targetPath
     * @param string $baseDirectory
     * @return string The resolved real path
     * @throws SecurityException
     */
    public static function assertWithin(string $targetPath, string $baseDirectory): string
    {
        $realBase = realpath($baseDirectory);
        if ($realBase === false) {
            throw new SecurityException("Base directory does not exist: [{$baseDirectory}]", 500, 'path_traversal');
        }

        $realTarget = realpath($targetPath);

        // If file does not exist yet (e.g. for write), verify parent directory
        if ($realTarget === false) {
            $parentDir = dirname($targetPath);
            $realParent = realpath($parentDir);
            if ($realParent === false || (!str_starts_with($realParent, $realBase) && $realParent !== $realBase)) {
                throw new SecurityException("Path traversal attempt detected outside permitted directory.", 403, 'path_traversal');
            }
            return $targetPath;
        }

        $realBaseNormalized = rtrim(str_replace('\\', '/', $realBase), '/') . '/';
        $realTargetNormalized = str_replace('\\', '/', $realTarget);

        if (!str_starts_with($realTargetNormalized . '/', $realBaseNormalized)) {
            throw new SecurityException("Access denied: Target path traverses outside base directory boundary.", 403, 'path_traversal');
        }

        return $realTarget;
    }
}
