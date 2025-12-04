<?php
declare(strict_types=1);

require_once __DIR__ . '/ClientController.php';
require_once __DIR__ . '/App/Services/SessionService.php';
require_once __DIR__ . '/App/Entities/User.php';

use App\Services\SessionService;
use App\Entities\User;

// Start session
session_start();

// De session user wordt hier normaal door je login gezet
// Bijvoorbeeld na echte login:
// $user = User::create('ad.ministrateur@vdab.be', 'realpassword', 1);
// SessionService::addUser($user);

$controller = new ClientController();
$controller->showCurrentUser();
