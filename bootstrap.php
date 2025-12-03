<?php
// bootstrap.php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;

// Autoload
spl_autoload_register();

// Globale services
$cartService = new CartService();
