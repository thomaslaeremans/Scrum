<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;

$cartService = new CartService();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: shoppingCardController.php");
    exit;
}

$action = $_POST['action'];

$id = (int) $_POST['productId'];

$amount = (int)$_POST['productAmount'];

switch ($action) {

    case 'add':
        $cartService->addProduct($id, $amount);
        $redirect = "homeController.php";
        break;

    case 'remove':
        $cartService->removeProduct($id);
        $redirect = "shoppingCardController.php";
        break;

    case 'update':
        $cartService->updateAmount($id, $amount);
        $redirect = "shoppingCardController.php";
        break;
}

header("Location: $redirect");
exit;
