<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';


use App\Services\CartService;
use App\Exceptions\CartException;


$cartService = new CartService();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: shoppingCardController.php");
    exit;
}

$action = $_POST['action'] ?? null;

if ($action === null) {
    header("Location: shoppingCardController.php");
    exit;
}

$redirect = "shoppingCardController.php";

try {
    switch ($action) {

        case 'add':
            $id = (int) $_POST['productId'];
            $amount = (int) $_POST['productAmount'];
            $cartService->addProduct($id, $amount);
            $redirect = "homeController.php";
            break;

        case 'remove':
            $id = (int) $_POST['productId'];
            $cartService->removeProduct($id);
            $redirect = "shoppingCardController.php";
            break;

        case 'update':
            $id = (int) $_POST['productId'];
            $amount = (int) $_POST['productAmount'];
            $cartService->updateAmount($id, $amount);
            $redirect = "shoppingCardController.php";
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
            $redirect = "shoppingCardController.php";
            break;

        case 'remove_promo':
            $cartService->removePromoCode();
            $_SESSION['promo_success'] = "Promotiecode verwijderd.";
            $redirect = "shoppingCardController.php";
            break;

        case 'clear_cart':
            $cartService->clearCart();
            $_SESSION['promo_success'] = "Winkelwagen geleegd.";
            $redirect = "homeController.php";
            break;

        default:
            $redirect = "shoppingCardController.php";
            break;
    }
} catch (CartException $e) {
    $_SESSION['error'] = $e->getMessage();
    $redirect = "shoppingCardController.php";
}

header("Location: $redirect");
exit;
