<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;
use App\Entities\PromoCode;



// CartService instantie
$cartService = new CartService();

// Checken of er een promo-code in session zit
$appliedPromo = $cartService->getAppliedPromo();

if ($appliedPromo !== null) {
    echo "Er is een promo-code in de session: " . $appliedPromo->getName() . "<br>";

    // Check of de promo geldig is
    if ($appliedPromo->isValid()) {
        echo "De promo-code is geldig.<br>";
    } else {
        echo "De promo-code is niet geldig.<br>";
    }

    // Check of het een single-use code is
    if ($appliedPromo->isSingleUse()) {
        echo "De promo-code kan maar één keer gebruikt worden.<br>";
    } else {
        echo "De promo-code kan meerdere keren gebruikt worden.<br>";
    }
} else {
    echo "Er is geen promo-code actief in de session.<br>";
}
