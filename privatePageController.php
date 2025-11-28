<?php
declare(strict_types=1);

// Load SecurityService
require_once __DIR__ . '/App/Services/SecurityService.php';
require_once __DIR__ . '/App/Services/SessionService.php';
require_once __DIR__ . '/App/Entities/User.php';

use App\Services\SecurityService;
use App\Services\SessionService;
use App\Entities\User;

// Security check
// kijken of er een user is aangemeld, zo niet de gebruiker naar het aanmeld form leiden
if (!SecurityService::authenticateUser()) {
    header('location: loginController.php');
    die;
}

// indien aangemeld, toon de private pagina
require_once './App/Views/loggedinForm.php';