<?php
declare(strict_types=1);

require_once __DIR__ . '/App/Services/SecurityService.php';
require_once __DIR__ . '/App/Services/SessionService.php';
require_once __DIR__ . '/App/Entities/User.php';

use App\Services\SecurityService;
use App\Services\SessionService;
use App\Entities\User;

// Security check
if (!SecurityService::authenticateUser()) {
    header('Location: loginController.php');
    exit;
}

// Get logged-in user from session
$user = SessionService::getUser();

// Prepare view data
$title = "Logged in";
$loggedInName = $user instanceof User ? $user->getName() : "onbekende gebruiker";

// Load view
include_once './App/Views/loggedinForm.php';
