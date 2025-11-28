<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;

$cartService = new CartService();
$cart = $cartService->getCartDetails();

$cartItems = $cart['items'];
$cartTotal = $cart['tot'];

// Page title
$title = 'Log In';

// Load the view
include_once 'App/Views/shoppingcard/shoppingcard.php';
