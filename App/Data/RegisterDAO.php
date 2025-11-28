<?php
declare(strict_types=1);

namespace App\Data;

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

    /**
     * Registreer een nieuwe klant
     */
    public function registreer(
        string $voornaam,
        string $familienaam,
        string $email,
        string $wachtwoord,
        string $straat,
        string $huisnummer,
        string $postcode,
        string $plaats
    ): int {
        try {
            $this->pdo->beginTransaction();

            // 1) Gebruikersaccount aanmaken
            $stmt = $this->pdo->prepare("
                INSERT INTO gebruikersaccounts (emailadres, paswoord, disabled)
                VALUES (:email, :wachtwoord, 0)
            ");
            $stmt->execute([
                ':email' => $email,
                ':wachtwoord' => password_hash($wachtwoord, PASSWORD_DEFAULT)
            ]);
            $gebruikersAccountId = (int) $this->pdo->lastInsertId();

            // 2) Alleen bestaande plaats opzoeken
            $plaatsId = $this->findPlaats($postcode, $plaats);

            // 3) Adres toevoegen
            $stmt = $this->pdo->prepare("
                INSERT INTO adressen (straat, huisnummer, plaatsId, actief)
                VALUES (:straat, :huisnummer, :plaatsId, 1)
            ");
            $stmt->execute([
                ':straat' => $straat,
                ':huisnummer' => $huisnummer,
                ':plaatsId' => $plaatsId
            ]);
            $adresId = (int) $this->pdo->lastInsertId();

            // 4) Klant aanmaken met facturatie + leveringsadres
            $stmt = $this->pdo->prepare("
                INSERT INTO klanten (facturatieAdresId, leveringsAdresId)
                VALUES (:adresId, :adresId)
            ");
            $stmt->execute([':adresId' => $adresId]);
            $klantId = (int) $this->pdo->lastInsertId();

            // 5) Natuurlijk persoon koppelen aan klant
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

    /**
     * Zoek alleen bestaande plaats, geef fout als niet gevonden
     */
    private function findPlaats(string $postcode, string $plaats): int
    {
        $stmt = $this->pdo->prepare("
            SELECT plaatsId FROM plaatsen
            WHERE postcode = :postcode AND plaats = :plaats
        ");
        $stmt->execute([
            ':postcode' => $postcode,
            ':plaats' => $plaats
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new Exception("Plaats '{$plaats}' met postcode '{$postcode}' bestaat niet.");
        }

        return (int) $result['plaatsId'];
    }
}
