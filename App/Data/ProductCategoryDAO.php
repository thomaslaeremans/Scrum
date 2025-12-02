<?php

declare(strict_types=1);

namespace App\Data;

use PDO;

class ProductCategoryDAO extends AbstractDataHandler
{
    // Haal alle koppelingen op
    public function getAllRelations(): array
    {
        $this->connectToDB();
        $stmt = $this->pdo->query("SELECT * FROM artikelcategorieen");
        $result = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = [
                'categoryId' => (int)$row['categorieId'],
                'productId'   => (int)$row['artikelId']
            ];
        }

        return $result;
    }

    // Count articles per category
    public function getArticleCountPerCategory(): array
    {
        $this->connectToDB();
        $sql = "
            SELECT categorieId, COUNT(artikelId) AS count
            FROM artikelcategorieen
            GROUP BY categorieId
        ";
        $stmt = $this->pdo->query($sql);

        $counts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $counts[(int)$row['categorieId']] = (int)$row['count'];
        }

        return $counts;
    }

    public function getCategoryByProductId(int $productId): int
    {
        $this->connectToDB();

        $sql = "SELECT categorieId 
            FROM artikelcategorieen 
            WHERE artikelId = :artikelId 
            LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['artikelId' => $productId]);

        $categorieId = $stmt->fetchColumn();

        return $categorieId !== false ? (int)$categorieId : 0;
    }
}
