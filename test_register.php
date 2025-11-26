<?php

declare(strict_types=1);

// Handmatig include van de classbestanden
require_once __DIR__ . '/App/Data/AbstractDataHandler.php';
require_once __DIR__ . '/App/Data/RegisterDao.php';

// Gebruik de namespace
use App\Data\RegisterDao;

// Testdata
$voornaam = "Test";
$familienaam = "Persoon";
$email = "test" . rand(1000, 9999) . "@example.com";
$wachtwoord = "Test123!";
$straat = "Nieuwstraat";
$huisnummer = "45";
$postcode = "9300";
$plaats = "Aalst";

try {
    $dao = new RegisterDao();

    $klantId = $dao->registreer(
        $voornaam,
        $familienaam,
        $email,
        $wachtwoord,
        $straat,
        $huisnummer,
        $postcode,
        $plaats
    );

    echo "<h2>Registratie geslaagd!</h2>";
    echo "Nieuwe klantId: <strong>{$klantId}</strong><br>";
    echo "Email: <strong>{$email}</strong><br>";
    echo "Plaats: <strong>{$plaats}</strong> ({$postcode})<br>";

} catch (Exception $e) {
    echo "<h2>Fout tijdens registratie!</h2>";
    echo "<pre>{$e->getMessage()}</pre>";
}
