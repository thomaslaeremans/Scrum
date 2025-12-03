<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Services\ProductService;

$user = SessionService::getUser();
$username = $user ? $user->getName() : null;

$productService = new ProductService();
$productId = (int)$_GET['id'];
$product = $productService->getById($productId);

$title = 'Detail Page';
$view = 'App/Views/products/productDetail.php';

include_once 'App/Views/layout/main.php';
