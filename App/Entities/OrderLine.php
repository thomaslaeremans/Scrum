<?php

declare(strict_types=1);

namespace App\Entities;

class OrderLine
{
    private int $bestellijnId;
    private int $bestelId;
    private int $artikelId;
    private int $aantalBesteld;
    private int $aantalGeannuleerd;

    private ?Product $product = null;
    

    public function __construct(int $bestellijnId, int $bestelId, int $artikelId, int $aantalBesteld, int $aantalGeannuleerd)
    {
        $this->bestellijnId = $bestellijnId;
        $this->bestelId = $bestelId;
        $this->artikelId = $artikelId;
        $this->aantalBesteld = $aantalBesteld;
        $this->aantalGeannuleerd = $aantalGeannuleerd;
    }

    public function getOrderLineId(): int
    {
        return $this->bestellijnId;
    }
    public function getOrderId(): int
    {
        return $this->bestelId;
    }
    public function getArtikelId(): int
    {
        return $this->artikelId;
    }
    
    public function getQuantityOrdered(): int
    {
        return $this->aantalBesteld;
    }

    public function getQuantityCancelled(): int
    {
        return $this->aantalGeannuleerd;
    }

//product
    public function setProduct(Product $product): void
    {
        $this->product = $product;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

}
