<?php

declare(strict_types=1);

namespace App\Core\Security;

class GraphQLSecurity
{
    private const MAX_QUERY_DEPTH = 6;
    private const MAX_QUERY_LENGTH = 10000;

    /**
     * Validate an incoming GraphQL query against common attack vectors.
     *
     * @param string $query Raw GraphQL query string
     * @param bool $allowIntrospection Whether __schema introspection is permitted (true in dev, false in prod)
     * @throws SecurityException
     */
    public static function validateQuery(string $query, ?bool $allowIntrospection = null): void
    {
        $allowIntro = $allowIntrospection ?? (bool) config('app.debug', false);

        // 1. Length check
        if (strlen($query) > self::MAX_QUERY_LENGTH) {
            throw new SecurityException("GraphQL query exceeds maximum allowed length.", 413, 'graphql_length');
        }

        // 2. Introspection check in production
        if (!$allowIntro) {
            if (preg_match('/__schema|__type/i', $query)) {
                throw new SecurityException("GraphQL introspection is disabled in production environments.", 403, 'graphql_introspection');
            }
        }

        // 3. Query depth limit check (counts nested curly braces)
        $maxDepth = 0;
        $currentDepth = 0;
        $len = strlen($query);

        for ($i = 0; $i < $len; $i++) {
            $char = $query[$i];
            if ($char === '{') {
                $currentDepth++;
                if ($currentDepth > $maxDepth) {
                    $maxDepth = $currentDepth;
                }
                if ($currentDepth > self::MAX_QUERY_DEPTH) {
                    throw new SecurityException("GraphQL query depth exceeds the maximum permitted depth of " . self::MAX_QUERY_DEPTH . ".", 400, 'graphql_depth');
                }
            } elseif ($char === '}') {
                if ($currentDepth > 0) {
                    $currentDepth--;
                }
            }
        }
    }
}
