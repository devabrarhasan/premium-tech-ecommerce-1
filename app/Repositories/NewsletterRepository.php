<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class NewsletterRepository extends BaseRepository
{
    protected string $table = 'newsletter_subscribers';

    /**
     * Subscribe an email address.
     * Returns array with 'success' => bool, 'message' => string, 'is_new' => bool
     */
    public function subscribe(string $email): array
    {
        $email = strtolower(trim($email));

        $stmt = $this->getConnection()->prepare("SELECT id, status FROM `{$this->table}` WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            if ($existing['status'] === 'subscribed') {
                return [
                    'success' => true,
                    'is_new' => false,
                    'message' => 'You are already subscribed to the flagship hardware newsletter!',
                ];
            }

            // Resubscribe
            $upd = $this->getConnection()->prepare("UPDATE `{$this->table}` SET status = 'subscribed', subscribed_at = CURRENT_TIMESTAMP WHERE id = :id");
            $upd->execute(['id' => $existing['id']]);

            return [
                'success' => true,
                'is_new' => true,
                'message' => 'Welcome back! Your newsletter subscription has been renewed with exclusive perks.',
            ];
        }

        $token = bin2hex(random_bytes(16));
        $ins = $this->getConnection()->prepare("INSERT INTO `{$this->table}` (email, status, token) VALUES (:email, 'subscribed', :token)");
        $ins->execute(['email' => $email, 'token' => $token]);

        return [
            'success' => true,
            'is_new' => true,
            'message' => 'Welcome to the elite club! Enjoy ৳5,000 off your first flagship order with code TECHPRO20.',
        ];
    }
}
