<?php

declare(strict_types=1);

namespace App\Data;

use App\Entities\PromoCode;
use DateTime;
use PDO;

class PromoCodeDAO extends AbstractDataHandler
{
    // Retrieves a valid promo code by its name
    public function getValidPromoCodeByName(string $name): ?PromoCode
    {
        $sql = "SELECT actiecodeId, naam, geldigVanDatum, geldigTotDatum, isEenmalig
                FROM actiecodes
                WHERE naam = :name
                  AND geldigVanDatum <= CURDATE()
                  AND geldigTotDatum >= CURDATE()
                LIMIT 1";

        $this->connectToDB();
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $name);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new PromoCode(
            (int)$row['actiecodeId'],
            $row['naam'],
            new DateTime($row['geldigVanDatum']),
            new DateTime($row['geldigTotDatum']),
            (int)$row['isEenmalig']
        );
    }

    public function deleteSingleUsePromoCode(int $promoCodeId): void
    {
        $sql = "DELETE FROM actiecodes
                WHERE actiecodeId = :id
                AND isEenmalig = 1";

        $this->connectToDB();
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $promoCodeId, PDO::PARAM_INT);
        $stmt->execute();
    }
}
