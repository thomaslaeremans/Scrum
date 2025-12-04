<?php
declare(strict_types=1);

require_once __DIR__ . '/App/Services/ClientService.php';
require_once __DIR__ . '/App/Services/SessionService.php';
require_once __DIR__ . '/App/Entities/Client.php';
require_once __DIR__ . '/App/Data/RegisterDao.php';

use App\Services\ClientService;
use App\Services\SessionService;
use App\Entities\Client;
use App\Data\RegisterDao;

session_start();

$service = new ClientService();
$errors = [];
$success = null;

// Huidige gebruiker ophalen
$user = SessionService::getUser();
$email = $user ? $user->getName() : null;
if (!$email)
    die("Niet ingelogd");

// Clientgegevens ophalen
$client = $service->getCurrentUser($email);

// POST-verwerking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->voornaam = $_POST['voornaam'] ?? $client->voornaam;
    $client->familienaam = $_POST['familienaam'] ?? $client->familienaam;
    $client->facturatie_straat = $_POST['facturatie_straat'] ?? $client->facturatie_straat;
    $client->facturatie_nummer = $_POST['facturatie_nummer'] ?? $client->facturatie_nummer;
    $client->facturatie_bus = $_POST['facturatie_bus'] ?? $client->facturatie_bus;
    $client->facturatie_postcode_plaats = $_POST['facturatie_postcode_plaats'] ?? $client->facturatie_postcode_plaats;

    $client->leverings_straat = $_POST['leverings_straat'] ?? $client->leverings_straat;
    $client->leverings_nummer = $_POST['leverings_nummer'] ?? $client->leverings_nummer;
    $client->leverings_bus = $_POST['leverings_bus'] ?? $client->leverings_bus;
    $client->leverings_postcode_plaats = $_POST['leverings_postcode_plaats'] ?? $client->leverings_postcode_plaats;

    if ($client->klantType === 'RP') {
        $client->bedrijfsnaam = $_POST['bedrijfsnaam'] ?? $client->bedrijfsnaam;
        $client->btwNummer = $_POST['btwNummer'] ?? $client->btwNummer;
        $client->contact_functie = $_POST['contact_functie'] ?? $client->contact_functie;
    }

    if ($service->updateClient($client)) {
        $_SESSION['success'] = "Gegevens succesvol aangepast!";
    } else {
        $_SESSION['errors'][] = "Er is iets misgegaan bij het opslaan.";
    }
}

// Redirect terug naar view
header('Location: personalInformationController.php');
exit;
