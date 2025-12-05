<?php
declare(strict_types=1);

namespace App\Data;

require_once __DIR__ . '/AbstractDataHandler.php';
use App\Entities\Bestelling;
use PDO;

class BestellingDAO extends AbstractDataHandler
{
    public function insertBestelling(Bestelling $b): int
    {
        $this->connectToDB();

        $sql = "INSERT INTO bestellingen
            (besteldatum, klantId, betaald, betalingscode, betaalwijzeId, annulatie, annulatiedatum, terugbetalingscode,
             bestellingsStatusId, actieCodeGebruikt, bedrijfsnaam, btwNummer, voornaam, familienaam, facturatieAdresId, leveringsAdresId)
             VALUES
             (:besteldatum, :klantId, :betaald, :betalingscode, :betaalwijzeId, :annulatie, :annulatiedatum, :terugbetalingscode,
              :bestellingsStatusId, :actieCodeGebruikt, :bedrijfsnaam, :btwNummer, :voornaam, :familienaam, :facturatieAdresId, :leveringsAdresId)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':besteldatum' => $b->besteldatum,
            ':klantId' => $b->klantId,
            ':betaald' => $b->betaald,
            ':betalingscode' => $b->betaalcode,
            ':betaalwijzeId' => $b->betaalwijzeId,
            ':annulatie' => $b->annulatie,
            ':annulatiedatum' => $b->annulatiedatum,
            ':terugbetalingscode' => $b->terugbetalingscode,
            ':bestellingsStatusId' => $b->bestellingsStatusId,
            ':actieCodeGebruikt' => $b->actieCodeGebruikt,
            ':bedrijfsnaam' => $b->bedrijfsnaam,
            ':btwNummer' => $b->btwNummer,
            ':voornaam' => $b->voornaam,
            ':familienaam' => $b->familienaam,
            ':facturatieAdresId' => $b->facturatieAdresId,
            ':leveringsAdresId' => $b->leveringsAdresId
        ]);

        $lastId = (int) $this->pdo->lastInsertId();
        $this->disconnect();
        return $lastId;
    }

    public function getBestellingen(): array
    {
        $this->connectToDB();
        $stmt = $this->pdo->query("SELECT * FROM bestellingen ORDER BY besteldatum DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->disconnect();

        $bestellingen = [];
        foreach ($rows as $row) {
            $bestellingen[] = new Bestelling($row);
        }
        return $bestellingen;
    }

}
