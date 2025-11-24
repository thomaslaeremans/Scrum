<?php

declare(strict_types=1);

namespace App\Data;

use App\Entities\Artikel;
use PDO;

class ArtikelDAO extends AbstractDataHandler
{
    public function getAll(): array
    {
        $this->connectToDB();
        $stmt = $this->pdo->prepare("select artikelId, ean, naam, beschrijving, prijs, gewichtInGram, bestelpeil, voorraad, minimumVoorraad, maximumVoorraad, levertijd, aantalBesteldLeverancier, maxAantalinMagazijnPlaats, leveranciersId from artikelen order by artikelId");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $artikellijst = array();
        foreach ($result as $rij) {
            $artikel = new Artikel(
                (int)$rij['artikelId'],
                (int)$rij['ean'],
                $rij['naam'],
                $rij['beschrijving'],
                (float)$rij['prijs'],
                (int)$rij['gewichtInGram'],
                (int)$rij['bestelpeil'],
                (int)$rij['voorraad'],
                (int)$rij['minimumVoorraad'],
                (int)$rij['maximumVoorraad'],
                (int)$rij['levertijd'],
                (int)$rij['aantalBesteldLeverancier'],
                (int)$rij['maxAantalinMagazijnPlaats'],
                (int)$rij['leveranciersId'],
            );
            $artikellijst[] = $artikel;
        }
        return $artikellijst;
    }
}
