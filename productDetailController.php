<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Services\ProductService;
use App\Services\ReviewService;
use App\Services\CategoryService;
use App\Services\CartService;

$categoryService = new CategoryService();
$cartService = new CartService();

$user = SessionService::getUser();
$username = $user ? $user->getName() : null;

$productService = new ProductService();
$productId = (int) $_GET['id'];
$product = $productService->getById($productId);

$title = 'Detail Page';
$view = 'App/Views/products/productDetail.php';



$reviewsService = new ReviewService();

$reviews = $reviewsService->getReviews();

$user = SessionService::getUser();
$username = $user ? $user->getName() : null;
$clientDAO = new \App\Data\ClientDataDAO();
$fullName = $username ? $clientDAO->getFullNameByEmail($username) : null;

include_once 'App/Views/products/productReview.php';
include_once 'App/Views/layout/main.php';
