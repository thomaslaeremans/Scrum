<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\ProductDAO;
use App\Entities\Product;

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

    public function getById(int $productId): ?Product
    {
        return $this->productDao->getProductById($productId);
    }

    public function getByCategory(array $categoryIds): array
    {
        return $this->productDao->fetchByCategory($categoryIds);
    }

    public function getByKeyword(string $keyword): array
    {
        return $this->productDao->fetchByKeyword($keyword);
    }
}
