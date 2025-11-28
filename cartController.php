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
        break;

    case 'remove':
        $cartService->removeProduct($id);
        break;

    case 'update':
        $cartService->updateAmount($id, $amount);
        break;
}

header("Location: homeController.php");
exit;
