<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\ProductService;
use App\Services\CategoryService;

// 1. services initialiseren
$productService = new ProductService();
$categoryService = new CategoryService();

// 2. Data ophalen voor view
$productList = $productService->getAllProducts();
$categoryTree = $categoryService->getCategoryTreeWithCounters();


require_once 'bootstrap.php';

$title = 'Home';
$view = 'App/Views/home/home.php';

include_once 'App/Views/home/home.php';
