<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\SessionService;

// 1. services initialiseren
$productService = new ProductService();
$categoryService = new CategoryService();

// 2. filters ophalen uit GET
$categoryIds = $_GET['category'] ?? [];
$keyword = $_GET['keyword'] ?? null;
$priceMin = isset($_GET['price_min']) ? (float) $_GET['price_min'] : null;
$priceMax = isset($_GET['price_max']) ? (float) $_GET['price_max'] : null;

// zorg dat categorie altijd een array is
if (!is_array($categoryIds)) {
    $categoryIds = [$categoryIds];
}

// 3. producten ophalen via centrale filtermethode
$productList = $productService->getFiltered(
    array_map('intval', $categoryIds),
    $keyword,
    $priceMin,
    $priceMax
);

// 4. min/max prijs ophalen voor het filterformulier
$range = $productService->getMinMaxPrice();

// 5. categorieboom ophalen
$categoryTree = $categoryService->getCategoryTreeWithCounters();

// 6. actieve filters opbouwen
$activeFilters = [];

if ($keyword) {
    $activeFilters[] = "zoekwoord: <strong>" . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') . "</strong>";
}

if (!empty($categoryIds)) {
    $names = [];
    foreach ($categoryTree as $group) {
        if (in_array($group['parentCategory']->getId(), $categoryIds)) {
            $names[] = $group['parentCategory']->getName();
        }
        foreach ($group['subcategories'] as $sub) {
            if (in_array($sub['category']->getId(), $categoryIds)) {
                $names[] = $sub['category']->getName();
            }
            foreach ($sub['subcategories'] as $subsub) {
                if (in_array($subsub['category']->getId(), $categoryIds)) {
                    $names[] = $subsub['category']->getName();
                }
            }
        }
    }
    if (!empty($names)) {
        $activeFilters[] = "categorie: <strong>" . implode(', ', $names) . "</strong>";
    }
}

// Alleen prijs tonen als gebruiker afwijkt van standaard range
if (
    ($priceMin !== null && $priceMin != $range['min']) ||
    ($priceMax !== null && $priceMax != $range['max'])
) {

    $min = htmlspecialchars((string) ($priceMin ?? $range['min']), ENT_QUOTES, 'UTF-8');
    $max = htmlspecialchars((string) ($priceMax ?? $range['max']), ENT_QUOTES, 'UTF-8');
    $activeFilters[] = "prijs tussen <strong>€{$min}</strong> en <strong>€{$max}</strong>";
}

//7. user ophalen als die bestaat
$user = SessionService::getUser();
$username = $user ? $user->getName() : null;
$clientDAO = new \App\Data\ClientDataDAO();
$fullName = $username ? $clientDAO->getFullNameByEmail($username) : null;

require_once 'bootstrap.php';

$title = 'Home';
$view = 'App/Views/home/home.php';

// 8. views inladen
include_once 'App/Views/layout/main.php';
include_once 'App/Views/home/home.php';
