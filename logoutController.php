<?php
declare(strict_types=1);

require_once './App/Services/SessionService.php';

use App\Services\SessionService;

// Remove the user from session
SessionService::removeUser();
session_destroy();


// Redirect back to login page
header('Location: index.php');
exit;
