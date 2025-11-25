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
}
