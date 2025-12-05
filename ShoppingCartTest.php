<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Data\ClientDataDAO;

// ==== Huidige gebruiker ophalen ====
$user = SessionService::getUser();
if (!$user) {
    die("<h2>❌ Geen ingelogde gebruiker gevonden.</h2>");
}

$username = $user->getName();
$clientDAO = new ClientDataDAO();
$klantId = $clientDAO->getKlantIdByEmail($username);
if (!$klantId) {
    die("<h2>❌ Geen klant gevonden voor deze gebruiker.</h2>");
}

// Extra klantgegevens
$bedrijfsnaam = $clientDAO->getBedrijfsnaamById($klantId);
$btwNummer = $clientDAO->getBtwNummerById($klantId);
$gebruikersAccountId = $user->getId();
$voornaam = $clientDAO->getVoornaamById($gebruikersAccountId);
$familienaam = $clientDAO->getAchternaamById($gebruikersAccountId);
$client = $clientDAO->getClientByEmail($username);
$facturatieAdresId = $client?->facturatieAdresId;
$leveringsAdresId = $client?->leveringsAdresId;

// Winkelwagen ophalen uit sessie
$cartItems = $_SESSION['cart'] ?? [];
if (empty($cartItems)) {
    die("<h2>❌ Winkelwagen is leeg.</h2>");
}

// ==== Keuze betalingswijze ====
$betaalwijzeId = $_POST['betaalwijze'] ?? 3; // default overschrijving
$actieCodeGebruikt = isset($_POST['actiecode']) ? (int) $_POST['actiecode'] : 0;

// Betaald = 1 bij kaart (2), anders 0
$betaald = ($betaalwijzeId == 2) ? 1 : 0;

// BestellingsStatusId
$bestellingsStatusId = ($betaalwijzeId == 2) ? 2 : 1;

// Besteldatum
$besteldatum = date("Y-m-d H:i:s");

// Betaalcode
$prefix = ($betaalwijzeId == 2) ? "K" : "O";
$betaalcode = $prefix . date("YmdHis");

// ==== Voorbeeld Bestelling opstellen ====
$bestelling = [
    'Besteldatum' => $besteldatum,
    'KlantId' => $klantId,
    'Betaald' => $betaald,
    'Betaalcode' => $betaalcode,
    'BetaalwijzeId' => $betaalwijzeId,
    'BestellingsStatusId' => $bestellingsStatusId,
    'ActieCodeGebruikt' => $actieCodeGebruikt,
    'Bedrijfsnaam' => $bedrijfsnaam,
    'BTWNummer' => $btwNummer,
    'Voornaam' => $voornaam,
    'Familienaam' => $familienaam,
    'FacturatieAdresId' => $facturatieAdresId,
    'LeveringsAdresId' => $leveringsAdresId
];

// ==== HTML formulier voor keuzes ====
echo "
<h2>Keuzes voor bestelling</h2>
<form method='POST'>
    <label>Betaalwijze:</label>
    <select name='betaalwijze'>
        <option value='2' " . ($betaalwijzeId == 2 ? "selected" : "") . ">Kaart</option>
        <option value='3' " . ($betaalwijzeId == 3 ? "selected" : "") . ">Overschrijving</option>
    </select>
    <br><br>

    <label>Actiecode gebruikt?</label>
    <select name='actiecode'>
        <option value='0' " . ($actieCodeGebruikt == 0 ? "selected" : "") . ">Nee</option>
        <option value='1' " . ($actieCodeGebruikt == 1 ? "selected" : "") . ">Ja</option>
    </select>
    <br><br>

    <button type='submit'>Bestelling vernieuwen</button>
</form>
<hr>
";

// ==== HTML weergave Bestelling ====
echo "<h2>Voorbeeld Bestelling</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Veld</th><th>Waarde</th></tr>";
foreach ($bestelling as $key => $value) {
    $valueDisplay = $value === null ? "NULL" : htmlspecialchars((string) $value);
    echo "<tr><td>$key</td><td>$valueDisplay</td></tr>";
}
echo "</table>";

// ==== HTML weergave Bestellijnen ====
echo "<h2>Voorbeeld Bestellijnen</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>BestellijnId</th>
        <th>ArtikelId</th>
        <th>AantalBesteld</th>
        <th>AantalGeannuleerd</th>
      </tr>";

$bestellijnId = 1;
foreach ($cartItems as $item) {
    $artikelId = $item['id'] ?? 'NULL';
    $aantalBesteld = $item['amount'] ?? 'NULL';
    echo "<tr>
            <td>{$bestellijnId}</td>
            <td>{$artikelId}</td>
            <td>{$aantalBesteld}</td>
            <td>0</td>
          </tr>";
    $bestellijnId++;
}

echo "</table>";
