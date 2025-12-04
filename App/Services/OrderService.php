<?php

declare(strict_types=1);

namespace App\Services;

use App\Entities\PromoCode;

class OrderService
{

    private float $vat = 0.21;
    private PromoCodeService $promoService;

    public function __construct()
    {
        $this->promoService = new PromoCodeService;
    }

    public function vatPromoTotal(array $cartSummary, ?PromoCode $promo): array
    {
        $subTotal = $cartSummary['subTot'] ?? 0;

        $discount = $promo ? $this->promoService->calculateDiscount($subTotal) : 0; // Korting berekenen als promcode ingegeven word

        $totWithDiscount = $subTotal - $discount;

        $vatAmount = $totWithDiscount * $this->vat;

        $total = $totWithDiscount;

        $netto = $subTotal - $vatAmount;

        return ['subTot' => $netto, 'discount' => $discount, 'vat' => $this->vat, 'vatAmount' => $vatAmount, 'total' => $total,];
    }
}
