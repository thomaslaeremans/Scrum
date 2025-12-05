<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/App/Services/BestellingService.php';
require_once __DIR__ . '/App/Data/ClientDataDAO.php';
require_once __DIR__ . '/App/Services/SessionService.php';
require_once __DIR__ . '/App/Entities/Bestelling.php';

use App\Services\BestellingService;
use App\Data\ClientDataDAO;
use App\Services\SessionService;
use App\Entities\Bestelling;

class BestellingController
{
    private ClientDataDAO $clientDAO;
    private BestellingService $service;

    public function __construct()
    {
        $this->clientDAO = new ClientDataDAO();
        $this->service = new BestellingService();
    }

    public function create(): void
    {
        $user = SessionService::getUser();
        if (!$user) {
            die("Geen ingelogde gebruiker gevonden.");
        }

        $client = $this->clientDAO->getClientByEmail($user->getName());
        if (!$client) {
            die("Geen klant gevonden.");
        }

        $rawCart = $_SESSION['cart'] ?? [];
        if (empty($rawCart)) {
            die("Winkelwagen is leeg.");
        }

        // **Normalize cart**: altijd ['id' => productId, 'amount' => aantal]
        $cartItems = [];
        foreach ($rawCart as $productId => $item) {
            if (!is_array($item)) {
                $cartItems[] = ['id' => (int) $productId, 'amount' => (int) $item];
            } else {
                $cartItems[] = [
                    'id' => (int) $productId,
                    'amount' => isset($item['amount']) ? (int) $item['amount'] : 1,
                    'name' => $item['name'] ?? '',
                    'stock' => $item['stock'] ?? 0,
                    'ean' => $item['ean'] ?? ''
                ];
            }
        }

        // Haal betaalwijze en actiecode op, standaardwaarden voor GET
        $betaalwijzeId = isset($_POST['betaalwijze']) ? (int) $_POST['betaalwijze'] : 0;
        $actieCodeGebruikt = isset($_POST['promoCode']) ? (int) $_POST['promoCode'] : 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $besteldatum = date("Y-m-d H:i:s");
            $betaald = ($betaalwijzeId == 2) ? 1 : 0;
            $bestellingsStatusId = ($betaalwijzeId == 2) ? 2 : 1;
            $prefix = ($betaalwijzeId == 2) ? "K" : "O";
            $betaalcode = $prefix . date("YmdHis");

            $bestelling = new Bestelling([
                'besteldatum' => $besteldatum,
                'klantId' => $client->klantId,
                'betaald' => $betaald,
                'betaalcode' => $betaalcode,
                'betaalwijzeId' => $betaalwijzeId,
                'annulatie' => 0,
                'annulatiedatum' => null,
                'terugbetalingscode' => null,
                'bestellingsStatusId' => $bestellingsStatusId,
                'actieCodeGebruikt' => $actieCodeGebruikt,
                'bedrijfsnaam' => $client->bedrijfsnaam ?? '',
                'btwNummer' => $client->btwNummer ?? '',
                'voornaam' => $client->voornaam,
                'familienaam' => $client->familienaam,
                'facturatieAdresId' => $client->facturatieAdresId ?? 0,
                'leveringsAdresId' => $client->leveringsAdresId ?? 0
            ]);

            // Opslaan bestelling + bestellijnen
            $bestelId = $this->service->createBestelling($bestelling, $cartItems);
            $bestelling->bestelId = $bestelId;

            // Sessies bijwerken
            $_SESSION['laatste_bestelling'] = [
                'bestelling' => $bestelling,
                'cartItems' => $cartItems
            ];

            unset($_SESSION['cart'], $_SESSION['bestelmethode'], $_SESSION['promoCode']);

            // Toon overzicht van bestelling
            include __DIR__ . '/App/Views/overzicht_bestelling.php';
            exit;
        }

        // **Altijd tonen: selectiepagina voor betaalwijze & actiecode**
        include __DIR__ . '/App/Views/create_bestelling.php';
    }

    public function overzicht(): void
    {
        $last = $_SESSION['laatste_bestelling'] ?? null;
        if (!$last) {
            die("Geen recente bestelling gevonden.");
        }

        $bestelling = $last['bestelling'];
        $cartItems = $last['cartItems'];

        include __DIR__ . '/App/Views/overzicht_bestelling.php';
    }
}

// ===== TEST SCRIPT =====
$controller = new BestellingController();
$controller->create();
