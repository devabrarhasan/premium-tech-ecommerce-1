<?php

declare(strict_types=1);

namespace App\Core\Security;

use Exception;

class SecurityException extends Exception
{
    private string $securityCategory;

    public function __construct(string $message = 'Security violation detected', int $code = 403, string $securityCategory = 'general')
    {
        parent::__construct($message, $code);
        $this->securityCategory = $securityCategory;
    }

    public function getSecurityCategory(): string
    {
        return $this->securityCategory;
    }
}
