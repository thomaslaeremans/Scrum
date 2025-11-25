<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\CategoryDAO;
use App\Data\ProductCategoryDAO;

class CategoryService
{
    private CategoryDAO $categoryDao;
    private ProductCategoryDAO $productCategoryDao;

    public function __construct()
    {
        $this->categoryDao = new CategoryDAO();
        $this->productCategoryDao = new ProductCategoryDAO();
    }

    public function getCategoryTreeWithCounters(): array
    {
        $all = $this->categoryDao->getAllCategories();
        $counters = $this->productCategoryDao->getArticleCountPerCategory();
        $tree = [];

        // Eerst de hoofdcategorieën
        foreach ($all as $cat) {
            if ($cat->isMainCategory()) {
                $tree[$cat->getId()] = [
                    'parentCategory' => $cat,
                    'amount' => 0, // voorlopig 0, vullen we later op
                    'subcategories' => []
                ];
            }
        }

        // Dan de subcategorieën koppelen
        foreach ($all as $cat) {
            $parentId = $cat->getParentId();
            $count = $counters[$cat->getId()] ?? 0;

            if ($parentId !== null && isset($tree[$parentId])) {
                $tree[$parentId]['subcategories'][] = [
                    'category' => $cat,
                    'amount' => $count
                ];

                // Tel meteen door naar de hoofdcategorie
                $tree[$parentId]['amount'] += $count;
            }
        }
        return $tree;
    }
}
