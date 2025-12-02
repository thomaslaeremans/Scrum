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

//error ophalen van cartController
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

//5. user ophalen als die bestaat
$user = SessionService::getUser();
$username = $user ? $user->getName() : null;

// Page title
$title = 'Log In';

// Load the view
include_once 'App/Views/shoppingcard/shoppingcard.php';
