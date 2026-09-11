<?php

declare(strict_types=1);

namespace App\Core\Security;

class Sanitizer
{
    /**
     * Escape output safely against XSS.
     */
    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Recursively sanitize strings in arrays or scalars.
     */
    public static function clean(mixed $input): mixed
    {
        if (is_array($input)) {
            $cleaned = [];
            foreach ($input as $k => $v) {
                $cleaned[self::clean($k)] = self::clean($v);
            }
            return $cleaned;
        }

        if (is_string($input)) {
            return trim(strip_tags($input));
        }

        return $input;
    }

    /**
     * Purify HTML for rich text fields by stripping executable tags and malicious attributes.
     */
    public static function purifyHtml(string $html): string
    {
        // Allowed tags for product description / rich text
        $allowedTags = '<p><br><b><strong><i><em><u><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><table><thead><tbody><tr><th><td><hr>';
        $stripped = strip_tags($html, $allowedTags);

        // Remove dangerous attributes like onerror=, onclick=, onload=, etc.
        $purified = preg_replace('/<([a-z1-6]+)[^>]*?(on[a-z]+=[^>]*?)>/i', '<$1>', $stripped);

        // Remove javascript: pseudo-protocols
        return preg_replace('/javascript:[^"\']*/i', '', (string) $purified);
    }
}
