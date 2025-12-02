<?php

declare(strict_types=1);

namespace App\Services;

class CartService
{
    private $sessionCart = 'cart'; // session key for cart (session_start in cartController)

    private ProductService $productService; // service to get productdetails

    //mapping afbeeldingen hier

    public function __construct()
    {
        $this->productService = new ProductService();

        if (!isset($_SESSION[$this->sessionCart])) {
            $_SESSION[$this->sessionCart] = [];
        }
    }

    public function getCart(): array // Id & amount of product 
    {
        return $_SESSION[$this->sessionCart] ?? [];
    }

    public function addProduct(int $productId, int $productAmount)
    {
        $cart = $this->getCart();
        if (isset($cart[$productId])) {
            $cart[$productId] += $productAmount;
        } else {
            $cart[$productId] = $productAmount;
        }

        $_SESSION[$this->sessionCart] = $cart;
    }

    public function updateAmount(int $productId, int $productAmount)
    {
        $cart = $this->getCart();

        if ($productAmount <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $productAmount;
        }

        $_SESSION[$this->sessionCart] = $cart;
    }

    public function removeProduct(int $productId)
    {
        $cart = $this->getCart();

        unset($cart[$productId]);

        $_SESSION[$this->sessionCart] = $cart;
    }

    public function getCartDetails(): ?array // View for cart
    {
        $cart = $this->getCart();
        $details = []; //product lijn gegevens
        $tot = 0; // tot bedrag wunkelmand

        foreach ($cart as $productId => $amount) {
            $product = $this->productService->getById($productId);

            if (!$product) {
                unset($_SESSION[$this->sessionCart][$productId]);
                continue;
            }

            if ($amount > $product->getStock()) {
            }

            $subTot = $product->getPrice() * $amount;

            $details[] = [
                'id' => $product->getProductId(),
                'image' => 'https://dummyimage.com/250x150', // veranderen wanneer we afbeelding hebben
                'name' => $product->getName(),
                'stock' => $product->getStock(),
                'price' => $product->getPrice(),
                'subTot' => $subTot,
                'amount' => $amount,
                'ean' => $product->getEan(),
            ];

            $tot += $subTot;
        }

        return [
            'items' => $details,
            'tot' => $tot
        ];
    }
}
