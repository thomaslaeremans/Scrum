<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;

$cartService = new CartService();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) $_POST['productId'];
    $amount = (int)$_POST['productAmount'];

    $cartService->addProduct($id, $amount);

    header("location: cart_test.php");
    exit;
}

//$cartDetails = $cartService->getCardDetails(); toon winkelmand