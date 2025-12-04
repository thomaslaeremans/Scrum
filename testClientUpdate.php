<?php
declare(strict_types=1);

require_once __DIR__ . '/App/Entities/Client.php';
require_once __DIR__ . '/App/Data/ClientDataDAO.php';

use App\Entities\Client;
use App\Data\ClientDataDAO;

// Vul hier een bestaand emailadres in van een RP of NP in je DB
$email = 'ad.ministrateur@vdab.be';

$dao = new ClientDataDAO();

// Huidige client ophalen
$client = $dao->getClientByEmail($email);

if (!$client) {
    die("Geen client gevonden met email: $email\n");
}

echo "=== Huidige client gegevens ===\n";
print_r($client);

// Pas wat velden aan voor test
if ($client->klantType === 'RP') {
    $client->voornaam = $client->voornaam . '_TEST';
    $client->familienaam = $client->familienaam . '_TEST';
    $client->contact_functie = 'CTO_TEST';
    $client->bedrijfsnaam = $client->bedrijfsnaam . '_TEST';
    $client->btwNummer = $client->btwNummer . '9';
} else {
    $client->voornaam = $client->voornaam . '_TEST';
    $client->familienaam = $client->familienaam . '_TEST';
}

// Debug update uitvoeren
echo "\n=== Probeer updateClient() uit te voeren ===\n";
$success = $dao->updateClient($client);

if ($success) {
    echo "Update geslaagd!\n";
} else {
    echo "Update mislukt!\n";
}

// Huidige client opnieuw ophalen om te zien of update is doorgevoerd
$updatedClient = $dao->getClientByEmail($email);

echo "\n=== Client na update ===\n";
print_r($updatedClient);

// Check RP velden apart
if ($updatedClient->klantType === 'RP') {
    echo "\nRP check:\n";
    echo "Bedrijfsnaam: " . $updatedClient->bedrijfsnaam . "\n";
    echo "BTW: " . $updatedClient->btwNummer . "\n";
    echo "Functie: " . $updatedClient->contact_functie . "\n";
}
