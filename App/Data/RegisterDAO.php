<?php
declare(strict_types=1);

namespace App\Data;
require_once __DIR__ . '/AbstractDataHandler.php';
use PDO;
use Exception;

class RegisterDao extends AbstractDataHandler
{
    public function __construct()
    {
        $this->connectToDB();
    }

    public function __destruct()
    {
        $this->disconnect();
    }

    // --- Registratie ---
    public function registreer(
        string $voornaam,
        string $familienaam,
        string $email,
        string $wachtwoord,
        string $straat,
        string $huisnummer,
        ?string $bus,
        int $plaatsId
    ): int {
        try {
            $this->pdo->beginTransaction();

            // Controleer of email al bestaat
            $stmt = $this->pdo->prepare("SELECT gebruikersAccountId FROM gebruikersaccounts WHERE emailadres = :email");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                throw new Exception("Er bestaat al een account met dit e-mailadres.");
            }

            // Gebruikersaccount aanmaken
            $stmt = $this->pdo->prepare("
                INSERT INTO gebruikersaccounts (emailadres, paswoord, disabled)
                VALUES (:email, :wachtwoord, 0)
            ");
            $stmt->execute([
                ':email' => $email,
                ':wachtwoord' => password_hash($wachtwoord, PASSWORD_DEFAULT)
            ]);
            $gebruikersAccountId = (int) $this->pdo->lastInsertId();

            // Adres aanmaken of ophalen
            $adresId = $this->findOrCreateAdres($straat, $huisnummer, $bus, $plaatsId);

            // Klant aanmaken
            $stmt = $this->pdo->prepare("
                INSERT INTO klanten (facturatieAdresId, leveringsAdresId)
                VALUES (:adresId, :adresId)
            ");
            $stmt->execute([':adresId' => $adresId]);
            $klantId = (int) $this->pdo->lastInsertId();

            // Natuurlijk persoon koppelen
            $stmt = $this->pdo->prepare("
                INSERT INTO natuurlijkepersonen (klantId, voornaam, familienaam, gebruikersAccountId)
                VALUES (:klantId, :voornaam, :familienaam, :accountId)
            ");
            $stmt->execute([
                ':klantId' => $klantId,
                ':voornaam' => $voornaam,
                ':familienaam' => $familienaam,
                ':accountId' => $gebruikersAccountId
            ]);

            $this->pdo->commit();
            return $klantId;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // --- Adres ophalen of toevoegen ---
    private function findOrCreateAdres(string $straat, string $huisnummer, ?string $bus, int $plaatsId): int
    {
        // Zoek bestaande adres, bus kan NULL zijn
        $stmt = $this->pdo->prepare("
            SELECT adresId 
            FROM adressen 
            WHERE straat = :straat 
              AND huisnummer = :huisnummer 
              AND (bus = :bus OR (bus IS NULL AND :bus IS NULL))
              AND plaatsId = :plaatsId
        ");
        $stmt->bindValue(':straat', $straat, PDO::PARAM_STR);
        $stmt->bindValue(':huisnummer', $huisnummer, PDO::PARAM_STR);
        $stmt->bindValue(':bus', $bus, $bus === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':plaatsId', $plaatsId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            return (int) $result['adresId'];
        }

        // Nieuw adres invoegen
        $stmt = $this->pdo->prepare("
            INSERT INTO adressen (straat, huisnummer, bus, plaatsId, actief)
            VALUES (:straat, :huisnummer, :bus, :plaatsId, 1)
        ");
        $stmt->bindValue(':straat', $straat, PDO::PARAM_STR);
        $stmt->bindValue(':huisnummer', $huisnummer, PDO::PARAM_STR);
        $stmt->bindValue(':bus', $bus, $bus === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':plaatsId', $plaatsId, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $this->pdo->lastInsertId();
    }

    // --- Haal alle plaatsen op voor dropdown ---
    public function getAllPlaatsen(): array
    {
        $stmt = $this->pdo->query("SELECT plaatsId, postcode, plaats FROM plaatsen ORDER BY postcode ASC, plaats ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
