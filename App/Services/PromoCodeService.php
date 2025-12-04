<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\PromoCodeDAO;
use App\Entities\PromoCode;

class PromoCodeService
{
    private PromoCodeDAO $promoDAO;
    private const DISCOUNT_PERCENTAGE = 10;

    public function __construct()
    {
        $this->promoDAO = new PromoCodeDAO();
    }

    public function validatePromoCode(string $input): ?PromoCode
    {
        return $this->promoDAO->getValidPromoCodeByName($input);
    }

    public function calculateDiscount(float $subtotal): float
    {
        return round($subtotal * (self::DISCOUNT_PERCENTAGE / 100), 2);
    }

    public function calculateTotal(float $subtotal, float $discount): float
    {
        return round($subtotal - $discount, 2);
    }

    public function handleSingleUsePromoDeletion(?PromoCode $promo): void
    {
        if ($promo !== null && $promo->isSingleUse()) {
            $this->promoDAO->deleteSingleUsePromoCode($promo->getPromoCodeId());
        }
    }
}
