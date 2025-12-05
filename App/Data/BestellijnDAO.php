<?php
// App/Data/BestellijnDAO.php
declare(strict_types=1);

namespace App\Data;

require_once __DIR__ . '/AbstractDataHandler.php';
use App\Entities\Bestellijn;
use PDO;

class BestellijnDAO extends AbstractDataHandler
{
    public function insertBestellijn(Bestellijn $lijn): int
    {
        $this->connectToDB();
        $sql = "INSERT INTO bestellijnen (bestelId, artikelId, aantalBesteld, aantalGeannuleerd)
                VALUES (:bestelId, :artikelId, :aantalBesteld, :aantalGeannuleerd)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':bestelId' => $lijn->bestelId,
            ':artikelId' => $lijn->artikelId,
            ':aantalBesteld' => $lijn->aantalBesteld,
            ':aantalGeannuleerd' => $lijn->aantalGeannuleerd
        ]);
        $lastId = (int) $this->pdo->lastInsertId();
        $this->disconnect();
        return $lastId; // bestellijnId teruggeven
    }

    public function getBestellijnenByBestelId(int $bestelId): array
    {
        $this->connectToDB();
        $stmt = $this->pdo->prepare("SELECT * FROM bestellijnen WHERE bestelId = :bestelId");
        $stmt->execute([':bestelId' => $bestelId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->disconnect();

        $lijnen = [];
        foreach ($rows as $row) {
            $lijnen[] = new Bestellijn($row);
        }
        return $lijnen;
    }
}
