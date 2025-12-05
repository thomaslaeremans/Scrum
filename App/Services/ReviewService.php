<?php

declare(strict_types=1);

namespace App\Services;

use App\Entities\Review;
use App\Data\ReviewDAO;

class ReviewService
{
    private ReviewDAO $reviewDao;

    public function __construct()
    {
        $this->reviewDao = new ReviewDAO();
    }

    public function getReviews(): array
    {
        return $this->reviewDao->getAllReviews();
    }
}