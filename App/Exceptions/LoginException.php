<?php
namespace App\Exceptions;

use Exception;

class LoginException extends Exception
{
    // Optional: you can define constants for different error types
    public const INVALID_CREDENTIALS = 1;
    public const DISABLED_ACCOUNT = 2;
}