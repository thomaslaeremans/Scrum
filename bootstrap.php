<?php
// bootstrap.php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';


use App\Services\CartService;
use App\Services\SessionService;
// Autoload
spl_autoload_register();

// Globale services
$cartService = new CartService();

$user = SessionService::getUser();
$username = $user ? $user->getName() : null;
$clientDAO = new \App\Data\ClientDataDAO();
$fullName = $username ? $clientDAO->getFullNameByEmail($username) : null;
