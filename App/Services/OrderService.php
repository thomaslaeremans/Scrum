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
        $subTotaalZonderBTW = $subTotal * 0.79;

        $discount = $promo ? $this->promoService->calculateDiscount($subTotal) : 0; // Korting berekenen als promcode ingegeven word
        $subtotaalZonderBtwMetKorting = $subTotaalZonderBTW - $discount;

        // $totWithDiscount = $subTotal - $discount;

        $vatAmount = $subtotaalZonderBtwMetKorting * $this->vat;

        $total = $subtotaalZonderBtwMetKorting + $vatAmount;


        return ['subTot' => $subTotaalZonderBTW, 'discount' => $discount, 'vat' => $this->vat, 'vatAmount' => $vatAmount, 'total' => $total,];
    }
}
