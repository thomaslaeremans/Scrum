<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\SessionService;
// 1. services initialiseren
$productService = new ProductService();
$categoryService = new CategoryService();

// 2. categorieën ophalen uit GET (checkboxen)
$categoryIds = $_GET['category'] ?? [];
$keyword = $_GET['keyword'] ?? null;

//zorg dat het altijd een array is
if (!is_array($categoryIds)) {
    $categoryIds = [$categoryIds];
}
// 3. producten ophalen
if (!empty($categoryIds)) {
    // filteren op categorie
    $productList = $productService->getByCategory(array_map('intval', $categoryIds));
} elseif ($keyword) {
    // filteren op keyword
    $productList = $productService->getByKeyword($keyword);
} else {
    // alles tonen
    $productList = $productService->getAllProducts();
}
// 4. Categorieboom ophalen
$categoryTree = $categoryService->getCategoryTreeWithCounters();
//5. user ophalen als die bestaat
$user = SessionService::getUser();
$username = $user ? $user->getName() : null;


require_once 'bootstrap.php';

$title = 'Home';
$view = 'App/Views/home/home.php';

include_once 'App/Views/layout/main.php';
include_once 'App/Views/home/home.php';
