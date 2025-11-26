<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\ProductService;

// 1. services initialiseren
$productService = new ProductService();

// 2. Data ophalen voor view
$productList = $productService->getAllProducts();

/* 3. Debug output
echo "<pre>";
print_r($productList);
echo "</pre>";
*/

require_once 'bootstrap.php';

$title = 'Home';
$view = 'App/Views/home/home.php';

include_once 'App/Views/layout/main.php';

include_once 'App/Views/home/home.php';
