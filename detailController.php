<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;
use App\Exceptions\CartException;

$cartService = new CartService();

// Alleen POST requests zijn toegelaten
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: homeController.php");
    exit;
}

$action = $_POST['action'] ?? null;

// Product ID uit POST halen (indien beschikbaar)
$productId = isset($_POST['productId']) ? (int) $_POST['productId'] : null;

// Standaard redirect: terug naar product detail als we een ID hebben, anders naar home
$redirect = $productId !== null
    ? "productDetailController.php?id=" . $productId
    : "homeController.php";

// Geen action? Gewoon redirecten
if ($action === null) {
    header("Location: $redirect");
    exit;
}

try {
    switch ($action) {

        case 'add':
            if ($productId === null) {
                throw new CartException('Geen product geselecteerd om toe te voegen.');
            }
            $amount = isset($_POST['productAmount']) ? (int) $_POST['productAmount'] : 1;
            $cartService->addProduct($productId, $amount);
            break;

        case 'remove':
            if ($productId === null) {
                throw new CartException('Geen product geselecteerd om te verwijderen.');
            }
            $cartService->removeProduct($productId);
            break;

        case 'update':
            if ($productId === null) {
                throw new CartException('Geen product geselecteerd om bij te werken.');
            }
            $amount = isset($_POST['productAmount']) ? (int) $_POST['productAmount'] : 1;
            $cartService->updateAmount($productId, $amount);
            break;

        case 'apply_promo':
            $promoCodeName = trim($_POST['promoCode'] ?? '');
            if ($promoCodeName === '') {
                $_SESSION['promo_error'] = "Gelieve een promotiecode in te vullen.";
            } else {
                $error = $cartService->applyPromoCode($promoCodeName);
                if ($error !== null) {
                    $_SESSION['promo_error'] = $error;
                } else {
                    $_SESSION['promo_success'] = "Promotiecode succesvol toegepast!";
                }
            }
            // redirect blijft naar productDetail met id (als aanwezig)
            break;

        case 'remove_promo':
            $cartService->removePromoCode();
            $_SESSION['promo_success'] = "Promotiecode verwijderd.";
            // redirect blijft naar productDetail met id (als aanwezig)
            break;

        case 'clear_cart':
            $cartService->clearCart();
            $_SESSION['promo_success'] = "Winkelwagen geleegd.";
            // hier willen we expliciet naar home
            $redirect = "homeController.php";
            break;

        default:
            // Onbekende actie → gewoon redirecten naar standaard redirect
            break;
    }
} catch (CartException $e) {
    $_SESSION['error'] = $e->getMessage();
    // redirect blijft hetzelfde (meestal product detail)
}

header("Location: $redirect");
exit;
