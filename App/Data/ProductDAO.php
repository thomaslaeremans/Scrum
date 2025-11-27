<?php

declare(strict_types=1);

namespace App\Data;

use App\Entities\Product;
use PDO;

class ProductDAO extends AbstractDataHandler
{
    public function getAllProducts()
    {
        $sql = "SELECT 
        artikelId AS productId,
        ean AS ean,
        naam AS name, 
        beschrijving AS description, 
        prijs AS price,
        gewichtInGram AS weightInGrams,
        bestelpeil AS orderLevel,
        voorraad AS stock,
        minimumVoorraad AS minimumStock, 
        maximumVoorraad AS maximumStock,
        levertijd AS deliveryTime, 
        aantalBesteldLeverancier AS numberOrderedSupplier,
        maxAantalInMagazijnPlaats AS maxNumberInWarehouse,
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
                (int)$row['maxNumberInWarehouse'],
                (int)$row['supplierId']
            );
        }
        return $productList;

        $this->disconnect();
    }

    public function getProductById(int $productId): ?Product
    {
        $sql = "SELECT 
        artikelId AS productId,
        ean AS ean,
        naam AS name, 
        beschrijving AS description, 
        prijs AS price,
        gewichtInGram AS weightInGrams,
        bestelpeil AS orderLevel,
        voorraad AS stock,
        minimumVoorraad AS minimumStock, 
        maximumVoorraad AS maximumStock,
        levertijd AS deliveryTime, 
        aantalBesteldLeverancier AS numberOrderedSupplier,
        maxAantalInMagazijnPlaats AS maxNumberInWarehouse,
        leveranciersId AS supplierId
        FROM artikelen 
        WHERE artikelId = :id";

        $this->connectToDB();

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return new Product(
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
            (int)$row['maxNumberInWarehouse'],
            (int)$row['supplierId']
        );
    }
}
