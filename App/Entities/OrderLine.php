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
    

    public function __construct(int $bestellijnId, int $bestelId, int $artikelId, int $aantalBesteld, int $aantalGeannuleerd)
    {
        $this->bestellijnId = $$bestellijnId;
        $this->bestelId = $bestelId;
        $this->artikelId = $artikelId;
        $this->aantalBesteld = $aantalBesteld;
        $this->aantalGeannuleerd = $aantalGeannuleerd;
    }

    public function getbesllijnId(): int
    {
        return $this->bestellijnId;
    }
    public function getbestelId(): int
    {
        return $this->bestelId;
    }
    public function getArtikelId(): int
    {
        return $this->artikelId;
    }
    
    public function getAantalBesteld(): int
    {
        return $this->aantalBesteld;
    }

    public function getAantalGeannuleerd(): int
    {
        return $this->aantalGeannuleerd;
    }
}
