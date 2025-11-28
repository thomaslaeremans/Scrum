<?php
namespace App\Services;
use App\Entities\User;
require_once __DIR__ . '/../Entities/User.php';

class SessionService
{
    public static function addUser(User $user): void
    {
        self::start();
        $_SESSION['user'] = serialize($user);
    }

    public static function getUser(): ?User
    {
        self::start();
        return isset($_SESSION['user']) ? unserialize($_SESSION['user']) : null;
    }

    public static function removeUser(): void
    {
        self::start();
        unset($_SESSION['user']);
    }
    private static function start()
    {
        if (session_status() !== PHP_SESSION_ACTIVE)
            session_start();
    }
    public static function addError(string $message): void
    {
        self::start();
        $_SESSION['login_error'] = $message;
    }

    public static function getError(): ?string
    {
        self::start();
        if (!empty($_SESSION['login_error'])) {
            $msg = $_SESSION['login_error'];
            unset($_SESSION['login_error']); // remove after reading
            return $msg;
        }
        return null;
    }

}
