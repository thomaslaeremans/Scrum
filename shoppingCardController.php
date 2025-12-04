<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\CategoryService;

$cartService = new CartService();
$categoryService = new CategoryService();

//$cartTotal = $cart['tot'];

//error ophalen van cartController
$error = $_SESSION['error'] ?? null;

// Flash promo-meldingen
$promoError   = $_SESSION['promo_error']   ?? null;
$promoSuccess = $_SESSION['promo_success'] ?? null;
unset($_SESSION['error'], $_SESSION['promo_error'], $_SESSION['promo_success']);

// Haal alle winkelmandgegevens op
$cartDetails = $cartService->getCartDetails() ?? [];

// Product met gegevens
$cartItems = $cartDetails['items'] ?? [];
$subTot = $cartDetails['subTot'] ?? 0;

// Samenvatting
$orderService = new OrderService();
$promo = $cartService->getAppliedPromo();
$summary = $orderService->vatPromoTotal(['subTot' => $subTot], $promo);


// User (optioneel)
$user     = SessionService::getUser();
$username = $user ? $user->getName() : null;
$clientDAO = new \App\Data\ClientDataDAO();
$klantId = $username ? $clientDAO->getKlantIdByEmail($username) : null;
// Page title
$title = 'Winkelwagen';

// Load the view
include_once 'App/Views/shoppingcard/shoppingcard.php';
