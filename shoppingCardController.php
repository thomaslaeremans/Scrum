<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Services\CartService;

$cartService = new CartService();

// Haal alle winkelmandgegevens op
$cart = $cartService->getCartDetails() ?? [];

// Productenlijst
$cartItems = $cart['items'] ?? [];

// Samenvatting
$summary = [
    'subtotal'  => $cart['subtotal']  ?? 0,
    'promoCode' => $cart['promoCode'] ?? null,
    'discount'  => $cart['discount']  ?? 0,
    'total'     => $cart['total']     ?? 0,
];

// Flash promo-meldingen
$promoError   = $_SESSION['promo_error']   ?? null;
$promoSuccess = $_SESSION['promo_success'] ?? null;
unset($_SESSION['promo_error'], $_SESSION['promo_success']);

// User (optioneel)
$user     = SessionService::getUser();
$username = $user ? $user->getName() : null;

// Page title
$title = 'Winkelwagen';

// Load the view
include_once 'App/Views/shoppingcard/shoppingcard.php';
