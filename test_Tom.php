<?php

declare(strict_types=1);

// Handmatig include van de classbestanden
require_once __DIR__ . '/App/Data/AbstractDataHandler.php';
require_once __DIR__ . '/App/Data/RegisterDao.php';

// Gebruik de namespace
use App\Data\RegisterDao;

// -------------------------------
// TestConnection Class
// -------------------------------
class TestConnection extends App\Data\AbstractDataHandler
{
    public function test()
    {
        try {
            $this->connectToDB();
            echo "✅ Connected successfully.<br>";

            // Test een simpele query
            $stmt = $this->pdo->query("SELECT straat FROM adressen WHERE actief = 1 LIMIT 1");
            $result = $stmt->fetchColumn();

            echo "Test query result: <strong>{$result}</strong><br>";
        } catch (PDOException $e) {
            echo "❌ Connection failed: " . $e->getMessage() . "<br>";
        }
    }
}

// -------------------------------
// Voer database connectie test uit
// -------------------------------
$connectionTest = new TestConnection();
$connectionTest->test();

// -------------------------------
// Testdata voor registratie
// -------------------------------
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
