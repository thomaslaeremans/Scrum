<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\SessionService;

// user ophalen
$user = SessionService::getUser();
$username = $user ? $user->getName() : null;

// page title
$title = 'Persoonlijke gegevens';

// view inladen
include_once 'App/Views/profile/persoonlijkeGegevens.php';
