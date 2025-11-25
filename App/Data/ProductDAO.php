<?php

declare(strict_types=1);

namespace App\Data;

use App\Entities\Product;
use PDO;

class ProductDAO extends AbstractDataHandler
{
    public function getAllProducts()
    {
        $sql = "SELECT artikelId AS productId,
        ean AS ean,
        naam AS name, 
        beschrijving AS description, 
        prijs AS price,
        gewichtInGram AS weightInGrams,
        voorraad AS stock,
        minimumStock AS minimumStock, 
        maximumVoorraad AS maximumStock,
        levertijd AS deliveryTime, 
        aantalBesteldLeverancier AS numberOrderedSupplier,
        maxAantalMagazijnPlaats AS maxNumberWarehousePlace,
        leveranciersId AS supplierId 
        FROM artikelen 
        ORDER BY artikelId";

        $this->connectToDB();
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $productList = array();
        foreach ($result as $row) {
            $productList[] = new Product(
                (int) $row['productId'],
                $row['ean'],
                $row['name'],
                $row['description'],
                (float)$row['price'],
                (int)$row['weightInGrams'],
                (int)$row['stock'],
                (int)$row['minimumStock'],
                (int)$row['maximumStock'],
                (int)$row['deliveryTime'],
                (int)$row['numberOrderedSupplier'],
                (int)$row['maxNumberWarehousePlace'],
                (int)$row['supplierId']
            );
        }
        return $productList;

         $this->disconnect();
    }
}
