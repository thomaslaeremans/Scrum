<?php
declare(strict_types=1);

namespace App\Data;

require_once __DIR__ . '/AbstractDataHandler.php';

use PDO;

class ClientDataDAO extends AbstractDataHandler
{
    public function getClientDataByEmail(string $email): ?array
    {
        $this->connectToDB();

        $sql = "
        SELECT 
            ga.emailadres,
            COALESCE(np.voornaam, cp.voornaam) AS voornaam,
            COALESCE(np.familienaam, cp.familienaam) AS familienaam,
            rp.naam AS bedrijfsnaam,
            rp.btwNummer AS btwNummer,
            cp.functie AS contact_functie,
            -- Facturatie adres opgesplitst
            fa.straat AS facturatie_straat,
            fa.huisnummer AS facturatie_nummer,
            fa.bus AS facturatie_bus,
            CONCAT(fp.postcode,' ',fp.plaats) AS facturatie_postcode_plaats,
            -- Leverings adres opgesplitst
            la.straat AS leverings_straat,
            la.huisnummer AS leverings_nummer,
            la.bus AS leverings_bus,
            CONCAT(lp.postcode,' ',lp.plaats) AS leverings_postcode_plaats,
            CASE 
                WHEN np.gebruikersAccountId IS NOT NULL THEN 'NP'
                WHEN cp.gebruikersAccountId IS NOT NULL THEN 'RP'
                ELSE 'ONBEKEND'
            END AS klantType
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

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->disconnect();
        return $row ?: null;
    }
}
