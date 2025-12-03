<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';
use App\Services\SessionService;

use App\Services\CartService;

$cartService = new CartService();
$cart = $cartService->getCartDetails();

$cartItems = $cart['items'];
$cartTotal = $cart['tot'];
//5. user ophalen als die bestaat
$user = SessionService::getUser();
$username = $user ? $user->getName() : null;
$clientDAO = new \App\Data\ClientDataDAO();
$fullName = $username ? $clientDAO->getFullNameByEmail($username) : null;
// Page title
$title = 'Log In';

// Load the view
include_once 'App/Views/shoppingcard/shoppingcard.php';
