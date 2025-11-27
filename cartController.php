<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;

class CartController
{

    private CartService $cartService;

    public function __construct()
    {
        $this->cartService = new CartService();
    }

    public function index()
    {
        $cartDetails = $this->cartService->getCartDetails();
    }
}
