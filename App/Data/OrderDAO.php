<?php

declare(strict_types=1);

namespace App\Data;

use PDO;

class OrderDAO extends AbstractDataHandler
{
    // Get all orders from the Client with klantId
    public function getOrdersByClientId(int $klantId): array
    {
        $sql = "SELECT 
                    bestelId,
                    besteldatum,
                    klantId,
                    betaald,
                    betalingscode,
                    betaalwijzeId,
                    annulatie,
                    annulatiedatum,
                    terugbetalingscode,
                    bestellingsStatusId,
                    actiecodeGebruikt,
                    bedrijfsnaam,
                    btwNummer,
                    voornaam,
                    familienaam,
                    facturatieAdresId,
                    leveringsAdresId
                FROM bestellingen
                WHERE klantId = :klantId
                ORDER BY besteldatum DESC";

        $this->connectToDB();
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['klantId' => $klantId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
   public function getOrderLinesByOrderId(int $bestelId): array
{
    $sql = "SELECT 
                    bl.bestellijnId,
                    bl.bestelId,
                    bl.artikelId,
                    bl.aantalBesteld,
                    bl.aantalGeannuleerd,

                    a.artikelId AS productId,
                    a.ean,
                    a.naam,
                    a.beschrijving AS description,
                    a.prijs,
                    a.gewichtInGram AS weightInGrams,
                    a.voorraad AS stock,
                    a.minimumVoorraad AS minimumStock,
                    a.maximumVoorraad AS maximumStock,
                    a.levertijd AS deliveryTime,
                    a.aantalBesteldLeverancier AS numberOrderedSupplier,
                    a.maxAantalInMagazijnPlaats AS maxNumberWarehousePlace,
                    a.leveranciersId AS supplierId

                FROM bestellijnen bl
                JOIN artikelen a ON bl.artikelId = a.artikelId
                WHERE bl.bestelId = :bestelId";

    $this->connectToDB();
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['bestelId' => $bestelId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
