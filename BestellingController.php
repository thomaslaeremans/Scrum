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
            header('Location: cartController.php');
            exit;
        }

        $client = $this->clientDAO->getClientByEmail($user->getName());
        if (!$client) {
            header('Location: cartController.php');
            exit;
        }

        $cartItems = $_SESSION['cart'] ?? [];
        if (empty($cartItems)) {
            header('Location: cartController.php');
            exit;
        }

        // POST: bestelling plaatsen
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check of terms checkbox is aangevinkt
            if (empty($_POST['terms'])) {
                $_SESSION['error'] = "Je moet akkoord gaan met de voorwaarden.";
                header('Location: cartController.php');
                exit;
            }

            // Betaalwijze ophalen: 1=Overschrijving, 2=Kaart
            $betaalwijzeId = isset($_POST['betaalwijze']) ? (int) $_POST['betaalwijze'] : 0;
            if ($betaalwijzeId === 0) {
                $_SESSION['error'] = "Kies een betaalwijze.";
                header('Location: cartController.php');
                exit;
            }

            // Structuur van cart items controleren
            foreach ($cartItems as $productId => &$amount) {
                if (!is_array($amount)) {
                    $amount = ['id' => (int) $productId, 'amount' => (int) $amount];
                } else {
                    $amount['id'] = isset($amount['id']) ? (int) $amount['id'] : (int) $productId;
                    $amount['amount'] = isset($amount['amount']) ? (int) $amount['amount'] : 1;
                }
            }
            unset($amount);

            $besteldatum = date("Y-m-d H:i:s");
            $betaald = ($betaalwijzeId === 2) ? 1 : 0;
            $bestellingsStatusId = ($betaalwijzeId === 2) ? 2 : 1;
            $prefix = ($betaalwijzeId === 2) ? "K" : "O";
            $betaalcode = $prefix . date("YmdHis");

            $actieCodeGebruikt = !empty($_SESSION['promoCode']) ? 1 : 0;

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

            // Opslaan bestelling
            $bestelId = $this->service->createBestelling($bestelling, $cartItems);
            $bestelling->bestelId = $bestelId;

            // Opslaan in sessie voor overzicht
            $_SESSION['laatste_bestelling'] = [
                'bestelling' => $bestelling,
                'cartItems' => $cartItems
            ];

            // Winkelwagen en promoCode leegmaken
            unset($_SESSION['cart'], $_SESSION['promoCode']);

            // Direct terug naar winkelwagen met succesmelding
            $_SESSION['success'] = "Bestelling succesvol geplaatst!";
            header('Location: cartController.php');
            exit;
        }

        // GET → direct terug naar winkelwagen
        header('Location: cartController.php');
        exit;
    }
}

// Aanroepen controller
$controller = new BestellingController();
$controller->create();
