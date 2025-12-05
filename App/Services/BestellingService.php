<?php
// App/Services/BestellingService.php
declare(strict_types=1);

namespace App\Services;

require_once __DIR__ . '/../Data/BestellingDAO.php';
require_once __DIR__ . '/../Data/BestellijnDAO.php';
require_once __DIR__ . '/../Entities/Bestellijn.php';

use App\Data\BestellingDAO;
use App\Data\BestellijnDAO;
use App\Entities\Bestelling;
use App\Entities\Bestellijn;

class BestellingService
{
    private BestellingDAO $bestellingDAO;
    private BestellijnDAO $bestellijnDAO;

    public function __construct()
    {
        $this->bestellingDAO = new BestellingDAO();
        $this->bestellijnDAO = new BestellijnDAO();
    }

    public function createBestelling(Bestelling $b, array $cartItems): int
    {
        // 1️⃣ Bestelling invoegen
        $bestelId = $this->bestellingDAO->insertBestelling($b);

        // 2️⃣ Bestellijnen invoegen
        foreach ($cartItems as $item) {
            $lijn = new Bestellijn([
                'bestelId' => $bestelId,
                'artikelId' => (int) $item['id'],
                'aantalBesteld' => (int) $item['amount'],
                'aantalGeannuleerd' => 0
            ]);
            $bestellijnId = $this->bestellijnDAO->insertBestellijn($lijn);
            $lijn->bestellijnId = $bestellijnId; // optioneel opslaan voor debug
        }

        return $bestelId;
    }

}
