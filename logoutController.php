<?php
declare(strict_types=1);

require_once './App/Services/SessionService.php';

use App\SessionService;

// Remove the user from session
SessionService::removeUser();

// Redirect back to login page
header('Location: loginController.php');
exit;
