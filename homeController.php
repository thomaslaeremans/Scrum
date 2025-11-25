<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\CategoryService;

// 1. services initialiseren
$categoryService = new CategoryService();

// 2. Data ophalen voor view
$categoryTree = $categoryService->getCategoryTreeWithCounters();

// 3. Debug output
foreach ($categoryTree as $group) {
    echo '<h3>'
        . $group['parentCategory']->getName()
        . ' (' . $group['amount'] . ')'
        . '</h3>';

    foreach ($group['subcategories'] as $sub) {
        echo '- '
            . $sub['category']->getName()
            . ' (' . $sub['amount'] . ')'
            . '<br>';
    }

    echo '<hr>';
}



require_once 'bootstrap.php';

$title = 'Home';

include_once 'App/Views/home/home.php';
