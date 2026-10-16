<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Request;
use App\Core\Session;

class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    /**
     * Get or generate the current session CSRF token.
     */
     public static function token(): string
     {
         $token = Session::get(self::SESSION_KEY);

         if (!$token || !is_string($token)) {
             $token = bin2hex(random_bytes(32));
             Session::set(self::SESSION_KEY, $token);
         }

         return $token;
     }

     /**
      * Alias for token().
      */
     public static function generateToken(): string
     {
         return self::token();
     }

    /**
     * Regenerate CSRF token (recommended on authentication transitions).
     */
    public static function regenerate(): string
    {
        $token = bin2hex(random_bytes(32));
        Session::set(self::SESSION_KEY, $token);
        return $token;
    }

    /**
     * Generate HTML hidden input field for forms.
     */
    public static function field(): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }

    /**
     * Validate an incoming request's CSRF token.
     */
    public static function validate(Request $request): bool
    {
        $sessionToken = Session::get(self::SESSION_KEY);

        if (!$sessionToken || !is_string($sessionToken)) {
            return false;
        }

        // Check POST field or Header (X-CSRF-TOKEN or X-XSRF-TOKEN)
        $submittedToken = $request->post('_csrf_token')
            ?? $request->post('csrf_token')
            ?? $request->input('_csrf_token')
            ?? $request->input('csrf_token')
            ?? $request->header('X-CSRF-TOKEN')
            ?? $request->header('X-XSRF-TOKEN');

        if (!$submittedToken || !is_string($submittedToken)) {
            return false;
        }

        return hash_equals($sessionToken, $submittedToken);
    }
}
