<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\CartException;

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

    public function getProductOrFail(int $productId)
    { // zelfde code werd meerdere keren in de functies gedeclareerd, hier wordt controle gemaakt ofdat productId degelijk bestaat
        $product = $this->productService->getById($productId);

        if (!$product) { // voorkom html injecties voor foute productId
            throw new CartException("Dit product bestaat niet.");
        }
        return $product;
    }

    public function addProduct(int $productId, int $productAmount)
    {
        $product = $this->getProductOrFail($productId);

        $stock = $product->getStock();
        $cart = $this->getCart();

        // current amount
        $currentAmount = $cart[$productId] ?? 0;
        $newAmount = $currentAmount + $productAmount;

        if ($newAmount > $stock) {
            throw new CartException("Je kan niet meer dan {$stock} stuks toevoegen.");
        }

        $cart[$productId] = $newAmount;
        $_SESSION[$this->sessionCart] = $cart;
    }

    public function updateAmount(int $productId, int $productAmount)
    {
        $cart = $this->getCart();
        $product = $this->getProductOrFail($productId);

        $stock = $product->getStock();

        if ($productAmount > $stock) {
            $productAmount = $stock;
        }
        /* button moet aangemaakt worden voor ja/nee, a href links voor confirmRemove bij nee verwijzen naar shoppingcardcontroller, ja cartcontrolelr?? Of pop-up javascript?
        if ($productAmount < 1) {
            throw new CartException("Wil je dit product verwijderen uit je winkelmand?");
        }
*/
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
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }


        $_SESSION[$this->sessionCart] = $cart;
    }

    public function getCartDetails(): ?array // View for cart
    {
        $cart = $this->getCart();
        $details = []; //product lijn gegevens
        $tot = 0; // tot bedrag wunkelmand

        foreach ($cart as $productId => $amount) {
            $product = $this->productService->getById($productId);

            if (!$product) { //product bestaat niet meer in db controle
                unset($_SESSION[$this->sessionCart][$productId]);
                continue;
            }

            if ($amount > $product->getStock()) {
                $amount = $product->getStock();
                $_SESSION[$this->sessionCart][$productId] = $amount;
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
