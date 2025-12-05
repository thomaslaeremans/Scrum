<?php

declare(strict_types=1);

namespace App\Entities;

class Reviews
{
    private int $customersReviewId;
    private string $nickname;
    private int $score;

    private string $commentary;

    private string $date;

    private int $orderLineId;

    public function __construct(int $customersReviewId, string $nickname, int $score, string $commentary, string $date, int $orderLineId)
    {
        $this->customersReviewId = $customersReviewId;
        $this->nickname = $nickname;
        $this->score = $score;
        $this->commentary = $commentary;
        $this->date = $date;
        $this->orderLineId = $orderLineId;

    }

    public function getCustomersReviewId(): int
    {
        return $this->customersReviewId;
    }

    public function getNickname(): string
    {
        return $this->nickname;
    }
    public function getScore(): int
    {
        return $this->score;
    }

    public function getCommentary(): string
    {
        return $this->commentary;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getOrderLineId(): int
    {
        return $this->orderLineId;
    }
}