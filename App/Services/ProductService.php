<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\ProductDAO;

class ProductService
{
    private ProductDAO $productDao;

    public function __construct()
    {
        $this->productDao = new ProductDAO();
    }

    public function getAllProducts(): array
    {
        return $this->productDao->getAllProducts();
    }

    public function getById(int $productId): ?int
    {
        return $this->productDao->getProductById($productId);
    }
    public function getByCategory(array $categoryIds): array
    {
        return $this->productDao->fetchByCategory($categoryIds);
    }
}
