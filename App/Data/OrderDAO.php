<?php

declare(strict_types=1);

namespace App\Data;

use PDO;

class OrderDAO extends AbstractDataHandler
{
    // Get all orders from the Client with klantId
    public function getOrdersByClientId(int $klantId): array
    {
      
        $sql = "SELECT bestelId, besteldatum, bestellingsStatusId, betalingscode 
                FROM bestellingen
                WHERE klantId = :klantId
                ORDER BY besteldatum DESC";
        
        $this->connectToDB();   
        $stmt = $this->pdo->prepare($sql); 
        $stmt->execute(['klantId' => $klantId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

        
        }
 

    // Get all lines of 1 order with bestelId
    public function getOrderLinesByOrderId(int $bestelId): array
    {
        
        $sql = "SELECT bl.aantalBesteld,
                        a.artikelId, a.naam, a.prijs
                FROM bestellijnen bl
                JOIN artikelen a ON bl.artikelId = a.artikelId
                WHERE bl.bestelId = :bestelId";

        $this->connectToDB();
        $stmt = $this->pdo->query($sql);
        $stmt->execute(['bestelId' => $bestelId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
