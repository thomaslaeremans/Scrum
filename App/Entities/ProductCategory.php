<?php

declare(strict_types=1);

namespace App\Entities;

class ProductCategory
{
    private int $categoryId;
    private int $productId;

    public function __construct(int $categoryId, int $productId)
    {
        $this->categoryId = $categoryId;
        $this->productId = $productId;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }
    public function getProductId(): int
    {
        return $this->productId;
    }
}
