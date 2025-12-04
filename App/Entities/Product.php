<?php

declare(strict_types=1);

namespace App\Entities;

class Product
{
    private int $productId;
    private string $ean;
    private string $name;
    private string $description;
    private float $price;
    private int $weightInGrams;
    private int $stock;
    private int $minimumStock;
    private int $maximumStock;
    private int $deliveryTime;
    private int $numberOrderedSupplier;
    private int $maxNumberWarehousePlace;
    private int $supplierId;

    // Constructor
    public function __construct(
        int $productId,
        string $ean,
        string $name,
        string $description,
        float $price,
        int $weightInGrams,
        int $stock,
        int $minimumStock,
        int $maximumStock,
        int $deliveryTime,
        int $numberOrderedSupplier,
        int $maxNumberWarehousePlace,
        int $supplierId
    ) {
        $this->productId = $productId;
        $this->ean = $ean;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->weightInGrams = $weightInGrams;
        $this->stock = $stock;
        $this->minimumStock = $minimumStock;
        $this->maximumStock = $maximumStock;
        $this->deliveryTime = $deliveryTime;
        $this->numberOrderedSupplier = $numberOrderedSupplier;
        $this->maxNumberWarehousePlace = $maxNumberWarehousePlace;
        $this->supplierId = $supplierId;
    }

    // Getters
    public function getProductId(): int
    {
        return $this->productId;
    }
    public function getEan(): string
    {
        return $this->ean;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getPrice(): float
    {
        return $this->price; // BTW zal berekend worden in de service laag, klant dan makkelijk de btw verhogen of verlagen
    }
    public function getWeightInGrams(): int
    {
        return $this->weightInGrams;
    }
    public function getStock(): int
    {
        return $this->stock;
    }
    public function getMinimumStock(): int
    {
        return $this->minimumStock;
    }
    public function getMaximumStock(): int
    {
        return $this->maximumStock;
    }
    public function getDeliveryTime(): int
    {
        return $this->deliveryTime;
    }
    public function getNumberOrderedSupplier(): int
    {
        return $this->numberOrderedSupplier;
    }
    public function getMaxNumberWarehousePlace(): int
    {
        return $this->maxNumberWarehousePlace;
    }
    public function getSupplierId(): int
    {
        return $this->supplierId;
    }
    public function getPriceFormatted(): string
    {
        return number_format($this->getPrice(), 2, ',', '.');
    }
}
