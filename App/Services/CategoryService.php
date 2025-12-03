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

        // Hoofdcategorieën
        foreach ($all as $cat) {
            if ($cat->isMainCategory()) {
                $tree[$cat->getId()] = [
                    'parentCategory' => $cat,
                    'amount' => 0,
                    'subcategories' => []
                ];
            }
        }

        // Subcategorieën
        foreach ($all as $cat) {
            $parentId = $cat->getParentId();
            $count = $counters[$cat->getId()] ?? 0;

            if ($parentId !== null && isset($tree[$parentId])) {
                $tree[$parentId]['subcategories'][$cat->getId()] = [
                    'category' => $cat,
                    'amount' => $count,
                    'subcategories' => []
                ];
                $tree[$parentId]['amount'] += $count;
            }
        }

        // Sub-subcategorieën
        foreach ($all as $cat) {
            $parentId = $cat->getParentId();
            $count = $counters[$cat->getId()] ?? 0;

            // Zoek of parent een subcategorie is
            foreach ($tree as &$group) {
                if (isset($group['subcategories'][$parentId])) {
                    $group['subcategories'][$parentId]['subcategories'][] = [
                        'category' => $cat,
                        'amount' => $count
                    ];
                    // Tel door naar subcategorie én hoofdcategorie
                    $group['subcategories'][$parentId]['amount'] += $count;
                    $group['amount'] += $count;
                }
            }
        }

        return $tree;
    }

    public function getCategoryByProductId(int $productId): int
    {
        return $this->productCategoryDao->getCategoryByProductId($productId);
    }

    public function getCategoryNameById(int $categoryId): string
    {
        return $this->categoryDao->getCategoryNameById($categoryId);
    }
}
