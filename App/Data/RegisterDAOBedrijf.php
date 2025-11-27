<?php
declare(strict_types=1);

namespace App\Data;

require_once __DIR__ . '/AbstractDataHandler.php';
use PDO;
use Exception;

class RegisterDaoBedrijf extends AbstractDataHandler
{
    public function __construct()
    {
        $this->connectToDB();
    }

    public function __destruct()
    {
        $this->disconnect();
    }

    public function registreerBedrijf(
        string $companyName,
        string $btwNummer,
        string $voornaam,
        string $familienaam,
        string $functie,
        string $email,
        string $wachtwoord,
        string $straat,
        string $huisnummer,
        ?string $bus,
        int $plaatsId
    ): int {
        try {
            $this->pdo->beginTransaction();

            // --- Controleer of e-mail al bestaat ---
            $stmt = $this->pdo->prepare("SELECT gebruikersAccountId FROM gebruikersaccounts WHERE emailadres = :email");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                throw new Exception("Er bestaat al een account met dit e-mailadres.");
            }

            // --- Kijk of bedrijf + BTW al bestaat ---
            $stmt = $this->pdo->prepare("SELECT klantId FROM rechtspersonen WHERE naam = :naam AND btwNummer = :btw");
            $stmt->execute([
                ':naam' => $companyName,
                ':btw' => $btwNummer
            ]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                // Gebruik bestaande klantId
                $klantId = (int) $result['klantId'];
            } else {
                // Adres ophalen of aanmaken
                $adresId = $this->findOrCreateAdres($straat, $huisnummer, $bus, $plaatsId);

                // Klant aanmaken
                $stmt = $this->pdo->prepare("INSERT INTO klanten (facturatieAdresId, leveringsAdresId) VALUES (:adresId, :adresId)");
                $stmt->execute([':adresId' => $adresId]);
                $klantId = (int) $this->pdo->lastInsertId();
                if ($klantId === 0) {
                    throw new Exception("Klant niet aangemaakt!");
                }

                // Rechtspersoon aanmaken
                $stmt = $this->pdo->prepare("INSERT INTO rechtspersonen (klantId, naam, btwNummer) VALUES (:klantId, :naam, :btw)");
                $stmt->execute([
                    ':klantId' => $klantId,
                    ':naam' => $companyName,
                    ':btw' => $btwNummer
                ]);
                if ($stmt->rowCount() === 0) {
                    throw new Exception("Rechtspersoon niet toegevoegd!");
                }
            }

            // --- Gebruikersaccount aanmaken ---
            $stmt = $this->pdo->prepare("INSERT INTO gebruikersaccounts (emailadres, paswoord, disabled) VALUES (:email, :wachtwoord, 0)");
            $stmt->execute([
                ':email' => $email,
                ':wachtwoord' => password_hash($wachtwoord, PASSWORD_DEFAULT)
            ]);
            $gebruikersAccountId = (int) $this->pdo->lastInsertId();
            if ($gebruikersAccountId === 0) {
                throw new Exception("Gebruikersaccount niet aangemaakt!");
            }

            // --- Contactpersoon toevoegen ---
            $stmt = $this->pdo->prepare("INSERT INTO contactpersonen (voornaam, familienaam, functie, klantId, gebruikersAccountId) VALUES (:voornaam, :familienaam, :functie, :klantId, :accountId)");
            $stmt->execute([
                ':voornaam' => $voornaam,
                ':familienaam' => $familienaam,
                ':functie' => $functie,
                ':klantId' => $klantId,
                ':accountId' => $gebruikersAccountId
            ]);
            $contactId = (int) $this->pdo->lastInsertId();
            if ($contactId === 0) {
                throw new Exception("Contactpersoon niet toegevoegd!");
            }

            $this->pdo->commit();
            return $klantId;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }



    private function findOrCreateAdres(string $straat, string $huisnummer, ?string $bus, int $plaatsId): int
    {
        $stmt = $this->pdo->prepare("
            SELECT adresId 
            FROM adressen 
            WHERE straat = :straat 
              AND huisnummer = :huisnummer 
              AND (bus = :bus OR (bus IS NULL AND :bus IS NULL)) 
              AND plaatsId = :plaatsId
        ");
        $stmt->execute([
            ':straat' => $straat,
            ':huisnummer' => $huisnummer,
            ':bus' => $bus,
            ':plaatsId' => $plaatsId
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            return (int) $result['adresId'];
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO adressen (straat, huisnummer, bus, plaatsId, actief) 
            VALUES (:straat, :huisnummer, :bus, :plaatsId, 1)
        ");
        $stmt->execute([
            ':straat' => $straat,
            ':huisnummer' => $huisnummer,
            ':bus' => $bus,
            ':plaatsId' => $plaatsId
        ]);
        if ($stmt->rowCount() === 0) {
            throw new Exception("Adres niet toegevoegd!");
        }

        return (int) $this->pdo->lastInsertId();
    }

    public function getAllPlaatsen(): array
    {
        $stmt = $this->pdo->query("SELECT plaatsId, postcode, plaats FROM plaatsen ORDER BY postcode ASC, plaats ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
