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
                (float) $row['price'],
                (int) $row['weightInGrams'],
                (int) $row['stock'],
                (int) $row['minimumStock'],
                (int) $row['maximumStock'],
                (int) $row['deliveryTime'],
                (int) $row['numberOrderedSupplier'],
                (int) $row['maxNumberInWarehouse'],
                (int) $row['supplierId']
            );
        }
        return $productList;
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

    public function fetchFiltered(array $categoryIds = [], ?string $keyword = null, ?float $priceMin = null, ?float $priceMax = null): array
    {
        $this->connectToDB();

        $sql = "
        SELECT DISTINCT
            a.artikelId       AS productId,
            a.ean             AS ean,
            a.naam            AS name,
            a.beschrijving    AS description,
            a.prijs           AS price,
            a.gewichtInGram   AS weightInGrams,
            a.bestelpeil      AS reorderLevel,
            a.voorraad        AS stock,
            a.minimumVoorraad AS minimumStock,
            a.maximumVoorraad AS maximumStock,
            a.levertijd       AS deliveryTime,
            a.aantalBesteldLeverancier AS numberOrderedSupplier,
            a.maxAantalInMagazijnPlaats AS maxNumberInWarehouse,
            a.leveranciersId  AS supplierId
        FROM artikelen a
    ";

        $params = [];
        $conditions = [];

        if (!empty($categoryIds)) {
            $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
            $sql .= " JOIN artikelcategorieen ac ON ac.artikelId = a.artikelId ";
            $conditions[] = "ac.categorieId IN ($placeholders)";
            $params = array_merge($params, $categoryIds);
        }

        if ($keyword) {
            $conditions[] = "a.naam LIKE ?";
            $params[] = '%' . $keyword . '%';
        }

        if ($priceMin !== null && $priceMax !== null) {
            $conditions[] = "(a.prijs * 1.21) BETWEEN ? AND ?";
            $params[] = $priceMin;
            $params[] = $priceMax;
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $products = [];

        foreach ($rows as $row) {
            $products[] = new Product(
                (int) $row['productId'],
                $row['ean'],
                $row['name'],
                $row['description'],
                (float) $row['price'],
                (int) $row['weightInGrams'],
                (int) $row['stock'],
                (int) $row['minimumStock'],
                (int) $row['maximumStock'],
                (int) $row['deliveryTime'],
                (int) $row['numberOrderedSupplier'],
                (int) $row['maxNumberInWarehouse'],
                (int) $row['supplierId']
            );
        }

        return $products;
    }

    public function getMinMaxPrice(): array
    {
        $this->connectToDB();

        $sql = "SELECT MIN(a.prijs) AS minPrice, MAX(a.prijs) AS maxPrice FROM artikelen a";
        $stmt = $this->pdo->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'min' => (float) $row['minPrice'],
            'max' => (float) $row['maxPrice'],
        ];
    }
}
