<?php
declare(strict_types=1);

require_once './App/Services/SessionService.php';

use App\SessionService;

// Page title
$title = 'Log In';

// Get the error from session (and remove it)
$error = SessionService::getError();

// Load the view
include_once 'App/Views/login/login.php';
