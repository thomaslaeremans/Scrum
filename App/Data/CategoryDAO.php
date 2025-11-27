<?php

declare(strict_types=1);

namespace App\Data;

use App\Entities\Category;
use PDO;

class CategoryDAO extends AbstractDataHandler
{

    public function getAllCategories(): array
    {
        $this->connectToDB();
        $stmt = $this->pdo->query("SELECT * FROM categorieen");
        $result = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = new Category(
                (int)$row['categorieId'],
                $row['naam'],
                isset($row['hoofdCategorieId']) ? (int)$row['hoofdCategorieId'] : null
            );
        }

        return $result;
    }
}
