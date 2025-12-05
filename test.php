<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/BestellingController.php';

$_SESSION['cart'] = [
    ['id' => 101, 'amount' => 2],
    ['id' => 102, 'amount' => 1]
];

$controller = new BestellingController();

echo "<h2>BestellingController testen - create()</h2>";
try {
    $controller->create();
} catch (\Throwable $e) {
    echo "Fout bij create(): " . $e->getMessage();
}

echo "<hr><h2>BestellingController testen - overzicht()</h2>";
try {
    $controller->overzicht();
} catch (\Throwable $e) {
    echo "Fout bij overzicht(): " . $e->getMessage();
}
