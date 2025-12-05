<?php
declare(strict_types=1);

// 👇 PHP errors zichtbaar maken
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// 👇 Start sessie indien nog niet gestart
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
echo "DEBUG: Session gestart\n";

// 👇 Autoload / require
require_once __DIR__ . '/App/Entities/Bestelling.php';

use App\Entities\Bestelling;

class OverzichtController
{
    public function show(): void
    {
        echo "DEBUG: Start overzicht\n";

        $last = $_SESSION['laatste_bestelling'] ?? null;
        if (!$last) {
            die("<h2>❌ Geen recente bestelling gevonden.</h2>");
        }

        $bestelling = $last['bestelling'];
        $cartItems = $last['cartItems'];

        echo "DEBUG: Laatste bestelling ophalen\n";
        var_dump($bestelling, $cartItems);

        include __DIR__ . '/App/Views/overzicht_bestelling.php';
    }
}

// ===== TEST SCRIPT =====
$controller = new OverzichtController();
$controller->show();
