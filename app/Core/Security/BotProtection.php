<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Request;

class BotProtection
{
    private const HONEYPOT_FIELD = '_tech_hp_token';
    private const TIMESTAMP_FIELD = '_tech_hp_timestamp';
    private const MIN_SUBMIT_SECONDS = 1.0; // Humans take at least 1-1.5s to fill a form

    /**
     * Render hidden honeypot and timestamp inputs for forms.
     */
    public static function renderHoneypot(): string
    {
        $now = time();
        $salt = config('app.key', 'hp_salt_token_2026');
        $signature = hash_hmac('sha256', (string) $now, $salt);
        $timeToken = base64_encode("{$now}|{$signature}");

        return <<<HTML
        <div style="display:none !important; visibility:hidden !important; position:absolute !important; left:-9999px !important;" aria-hidden="true">
            <input type="text" name="_tech_hp_token" value="" tabindex="-1" autocomplete="off">
            <input type="hidden" name="_tech_hp_timestamp" value="{$timeToken}">
        </div>
HTML;
    }

    /**
     * Verify that a form submission was made by a legitimate human user.
     * Returns true if human, false if bot is detected.
     */
    public static function verify(Request $request): bool
    {
        // 1. Check honeypot field - bots will fill this in
        $hpValue = $request->input(self::HONEYPOT_FIELD);
        if ($hpValue !== null && trim((string) $hpValue) !== '') {
            // Honeypot tripped
            return false;
        }

        // 2. Check submission timing
        $timeToken = $request->input(self::TIMESTAMP_FIELD);
        if ($timeToken !== null && is_string($timeToken)) {
            $decoded = base64_decode($timeToken, true);
            if ($decoded && str_contains($decoded, '|')) {
                [$formTime, $signature] = explode('|', $decoded, 2);
                $salt = config('app.key', 'hp_salt_token_2026');
                $expectedSig = hash_hmac('sha256', (string) $formTime, $salt);

                if (hash_equals($expectedSig, $signature)) {
                    $elapsed = time() - (int) $formTime;
                    // Submitted too fast (under 1 second) indicates automated bot script
                    if ($elapsed < self::MIN_SUBMIT_SECONDS) {
                        return false;
                    }
                }
            }
        }

        return true;
    }
}
