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
        return $this->productDao->getProductById((int)$productId);
    }

    public function getFiltered(array $categoryIds = [], ?string $keyword = null, ?float $priceMin = null, ?float $priceMax = null): array
    {
        return $this->productDao->fetchFiltered($categoryIds, $keyword, $priceMin, $priceMax);
    }
    public function getMinMaxPrice(): array
    {
        return $this->productDao->getMinMaxPrice();
    }
    public function getProductById(int $id): ?array
    {
        // Roep private getProductById aan van ProductDAO
        return $this->productDao->getProductById($id);
    }
}
