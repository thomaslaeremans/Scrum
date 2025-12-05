<?php
declare(strict_types=1);

namespace App\Data;

require_once __DIR__ . '/AbstractDataHandler.php';
require_once __DIR__ . '/../Entities/Client.php';

use PDO;
use App\Entities\Client;

class ClientDataDAO extends AbstractDataHandler
{
    public function getClientByEmail(string $email): ?Client
    {
        $this->connectToDB();

        $sql = "
            SELECT 
                ga.gebruikersAccountId,
                ga.emailadres,
                COALESCE(np.voornaam, cp.voornaam) AS voornaam,
                COALESCE(np.familienaam, cp.familienaam) AS familienaam,
                rp.naam AS bedrijfsnaam,
                rp.btwNummer,
                cp.functie AS contact_functie,
                k.klantId,
                k.facturatieAdresId,
                k.leveringsAdresId,
                np.gebruikersAccountId IS NOT NULL AS isNP,
                cp.gebruikersAccountId IS NOT NULL AS isRP,
                fa.straat AS facturatie_straat,
                fa.huisnummer AS facturatie_nummer,
                fa.bus AS facturatie_bus,
                CONCAT(fp.postcode,' ',fp.plaats) AS facturatie_postcode_plaats,
                la.straat AS leverings_straat,
                la.huisnummer AS leverings_nummer,
                la.bus AS leverings_bus,
                CONCAT(lp.postcode,' ',lp.plaats) AS leverings_postcode_plaats
            FROM gebruikersaccounts ga
            LEFT JOIN natuurlijkepersonen np ON np.gebruikersAccountId = ga.gebruikersAccountId
            LEFT JOIN contactpersonen cp ON cp.gebruikersAccountId = ga.gebruikersAccountId
            LEFT JOIN rechtspersonen rp ON rp.klantId = cp.klantId
            LEFT JOIN klanten k ON k.klantId = COALESCE(np.klantId, cp.klantId)
            LEFT JOIN adressen fa ON k.facturatieAdresId = fa.adresId
            LEFT JOIN adressen la ON k.leveringsAdresId = la.adresId
            LEFT JOIN plaatsen fp ON fa.plaatsId = fp.plaatsId
            LEFT JOIN plaatsen lp ON la.plaatsId = lp.plaatsId
            WHERE ga.emailadres = :email
            LIMIT 1
        ";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }

        $this->disconnect();

        if (!$row)
            return null;

        $client = new Client();
        $client->gebruikersAccountId = (int) $row['gebruikersAccountId'];
        $client->klantId = (int) $row['klantId'];
        $client->facturatieAdresId = (int) $row['facturatieAdresId'];
        $client->leveringsAdresId = (int) $row['leveringsAdresId'];
        $client->emailadres = $row['emailadres'];
        $client->voornaam = $row['voornaam'];
        $client->familienaam = $row['familienaam'];
        $client->bedrijfsnaam = $row['bedrijfsnaam'];
        $client->btwNummer = $row['btwNummer'];
        $client->contact_functie = $row['contact_functie'];
        $client->klantType = $row['isRP'] ? 'RP' : 'NP';
        $client->facturatie_straat = $row['facturatie_straat'];
        $client->facturatie_nummer = $row['facturatie_nummer'];
        $client->facturatie_bus = $row['facturatie_bus'];
        $client->facturatie_postcode_plaats = $row['facturatie_postcode_plaats'];
        $client->leverings_straat = $row['leverings_straat'];
        $client->leverings_nummer = $row['leverings_nummer'];
        $client->leverings_bus = $row['leverings_bus'];
        $client->leverings_postcode_plaats = $row['leverings_postcode_plaats'];

        return $client;
    }

    public function updateClient(Client $client): bool
    {
        $this->connectToDB();
        try {
            $this->pdo->beginTransaction();

            if ($client->klantType === 'RP') {
                // Update contactpersoon
                $stmt1 = $this->pdo->prepare(
                    "UPDATE contactpersonen SET voornaam=:voornaam, familienaam=:familienaam, functie=:functie WHERE gebruikersAccountId=:accountId"
                );
                $stmt1->execute([
                    ':voornaam' => $client->voornaam,
                    ':familienaam' => $client->familienaam,
                    ':functie' => $client->contact_functie,
                    ':accountId' => $client->gebruikersAccountId
                ]);

                // Update rechtspersoon
                $stmt2 = $this->pdo->prepare(
                    "UPDATE rechtspersonen SET naam=:bedrijfsnaam, btwNummer=:btwNummer WHERE klantId=:klantId"
                );
                $stmt2->execute([
                    ':bedrijfsnaam' => $client->bedrijfsnaam,
                    ':btwNummer' => $client->btwNummer,
                    ':klantId' => $client->klantId
                ]);
            } else {
                // Update natuurlijke persoon
                $stmt = $this->pdo->prepare(
                    "UPDATE natuurlijkepersonen SET voornaam=:voornaam, familienaam=:familienaam WHERE gebruikersAccountId=:accountId"
                );
                $stmt->execute([
                    ':voornaam' => $client->voornaam,
                    ':familienaam' => $client->familienaam,
                    ':accountId' => $client->gebruikersAccountId
                ]);
            }

            $this->pdo->commit();
            return true;
        } catch (\PDOException $e) {
            $this->pdo->rollBack();
            return false;
        } finally {
            $this->disconnect();
        }
    }
    public function getFullNameByEmail(string $email): ?string
    {
        $this->connectToDB();
        try {
            $sql = "
            SELECT COALESCE(np.voornaam, cp.voornaam) AS voornaam,
                   COALESCE(np.familienaam, cp.familienaam) AS familienaam
            FROM gebruikersaccounts ga
            LEFT JOIN natuurlijkepersonen np ON np.gebruikersAccountId = ga.gebruikersAccountId
            LEFT JOIN contactpersonen cp ON cp.gebruikersAccountId = ga.gebruikersAccountId
            WHERE ga.emailadres = :email
            LIMIT 1
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }
        $this->disconnect();

        if (!$row)
            return null;

        return trim($row['voornaam'] . ' ' . $row['familienaam']);
    }
    public function getKlantIdByEmail(string $email): ?int
    {
        $this->connectToDB();
        try {
            $sql = "
            SELECT k.klantId
            FROM gebruikersaccounts ga
            LEFT JOIN natuurlijkepersonen np ON np.gebruikersAccountId = ga.gebruikersAccountId
            LEFT JOIN contactpersonen cp ON cp.gebruikersAccountId = ga.gebruikersAccountId
            LEFT JOIN klanten k ON k.klantId = COALESCE(np.klantId, cp.klantId)
            WHERE ga.emailadres = :email
            LIMIT 1
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }

        $this->disconnect();

        if (!$row) {
            return null;
        }

        return (int) $row['klantId'];
    }
    public function getBedrijfsnaamById(int $klantId): ?string
    {
        $this->connectToDB();
        try {
            $sql = "SELECT naam FROM rechtspersonen WHERE klantId = :klantId LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':klantId' => $klantId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }
        $this->disconnect();

        return $row['naam'] ?? null;
    }

    public function getBtwNummerById(int $klantId): ?string
    {
        $this->connectToDB();
        try {
            $sql = "SELECT btwNummer FROM rechtspersonen WHERE klantId = :klantId LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':klantId' => $klantId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }
        $this->disconnect();

        return $row['btwNummer'] ?? null;
    }

    public function getVoornaamById(int $gebruikersAccountId): ?string
    {
        $this->connectToDB();
        try {
            $sql = "
            SELECT COALESCE(np.voornaam, cp.voornaam) AS voornaam
            FROM gebruikersaccounts ga
            LEFT JOIN natuurlijkepersonen np ON np.gebruikersAccountId = ga.gebruikersAccountId
            LEFT JOIN contactpersonen cp ON cp.gebruikersAccountId = ga.gebruikersAccountId
            WHERE ga.gebruikersAccountId = :accountId
            LIMIT 1
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':accountId' => $gebruikersAccountId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }
        $this->disconnect();

        return $row['voornaam'] ?? null;
    }

    public function getAchternaamById(int $gebruikersAccountId): ?string
    {
        $this->connectToDB();
        try {
            $sql = "
            SELECT COALESCE(np.familienaam, cp.familienaam) AS familienaam
            FROM gebruikersaccounts ga
            LEFT JOIN natuurlijkepersonen np ON np.gebruikersAccountId = ga.gebruikersAccountId
            LEFT JOIN contactpersonen cp ON cp.gebruikersAccountId = ga.gebruikersAccountId
            WHERE ga.gebruikersAccountId = :accountId
            LIMIT 1
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':accountId' => $gebruikersAccountId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }
        $this->disconnect();

        return $row['familienaam'] ?? null;
    }

    public function getFacturatieAdresById(int $facturatieAdresId): ?array
    {
        $this->connectToDB();
        try {
            $sql = "
            SELECT fa.straat, fa.huisnummer, fa.bus, CONCAT(fp.postcode, ' ', fp.plaats) AS postcode_plaats
            FROM adressen fa
            LEFT JOIN plaatsen fp ON fa.plaatsId = fp.plaatsId
            WHERE fa.adresId = :adresId
            LIMIT 1
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':adresId' => $facturatieAdresId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }
        $this->disconnect();

        return $row ?: null;
    }

    public function getLeveringsAdresById(int $leveringsAdresId): ?array
    {
        $this->connectToDB();
        try {
            $sql = "
            SELECT la.straat, la.huisnummer, la.bus, CONCAT(lp.postcode, ' ', lp.plaats) AS postcode_plaats
            FROM adressen la
            LEFT JOIN plaatsen lp ON la.plaatsId = lp.plaatsId
            WHERE la.adresId = :adresId
            LIMIT 1
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':adresId' => $leveringsAdresId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $this->disconnect();
            return null;
        }
        $this->disconnect();

        return $row ?: null;
    }

}
