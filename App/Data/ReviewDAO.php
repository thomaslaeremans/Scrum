<?php

declare(strict_types=1);

namespace App\Data;

use App\Entities\Review;
use PDO;

class ReviewDAO extends AbstractDataHandler
{
    public function getAllReviews(): array
    {
        $this->connectToDB();
        $sql = "SELECT * from KlantenReviews";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $reviews = array();

        foreach ($result as $row) {
            $reviews[] = new Review(
                (int) $row['klantenReviewId'],
                (string) $row['nickname'],
                (int) $row['score'],
                (string) $row['commentaar'],
                (string) $row['datum'],
                (int) $row['bestellijnId'],
            );
        }
        return $reviews;
    }
}