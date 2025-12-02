<?php
namespace App\Services; // give SecurityService its own namespace

require_once __DIR__ . '/SessionService.php';
require_once __DIR__ . '/../Entities/User.php';

use App\Services\SessionService;
use App\Entities\User;

class SecurityService
{
    public static function authenticateUser(): bool
    {
        $user = SessionService::getUser();
        return $user instanceof User;
    }
}
