<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Services\ArtikelService;

// 1. services initialiseren
$artikelService = new ArtikelService();

// 2. Data ophalen voor view
$artikellijst = $artikelService->getAllArtikels();

// 3. Debug output
echo "<pre>";
print_r($artikellijst);
echo "</pre>";


require_once 'bootstrap.php';

$title = 'Home';

include_once 'App/Views/home/home.php';
