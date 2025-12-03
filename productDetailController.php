<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\SessionService;

$user = SessionService::getUser();
$username = $user ? $user->getName() : null;

$title = 'Detail Page';
$view = 'App/Views/products/productDetail.php';

include_once 'App/Views/layout/main.php';
