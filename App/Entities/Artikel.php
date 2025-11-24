<?php

declare(strict_types=1);

namespace App\Entities;

class Artikel
{
    private int $artikelId;
    private int $ean;
    private string $naam;
    private string $beschrijving;
    private float $prijs;
    private int $gewichtInGram;
    private int $bestelpeil;
    private int $voorraad;
    private int $minimumVoorraad;
    private int $maximumVoorraad;
    private int $levertijd;
    private int $aantalBesteldLeverancier;
    private int $maxaantalInMagazijnPlaats;
    private int $leveranciersId;

    // Constructor
    public function __construct(
        int $artikelId,
        int $ean,
        string $naam,
        string $beschrijving,
        float $prijs,
        int $gewichtInGram,
        int $bestelpeil,
        int $voorraad,
        int $minimumVoorraad,
        int $maximumVoorraad,
        int $levertijd,
        int $aantalBesteldLeverancier,
        int $maxaantalInMagazijnPlaats,
        int $leveranciersId
    ) {
        $this->artikelId = $artikelId;
        $this->ean = $ean;
        $this->naam = $naam;
        $this->beschrijving = $beschrijving;
        $this->prijs = $prijs;
        $this->gewichtInGram = $gewichtInGram;
        $this->bestelpeil = $bestelpeil;
        $this->voorraad = $voorraad;
        $this->minimumVoorraad = $minimumVoorraad;
        $this->maximumVoorraad = $maximumVoorraad;
        $this->levertijd = $levertijd;
        $this->aantalBesteldLeverancier = $aantalBesteldLeverancier;
        $this->maxaantalInMagazijnPlaats = $maxaantalInMagazijnPlaats;
        $this->leveranciersId = $leveranciersId;
    }

    // Getters
    public function getArtikelId(): int
    {
        return $this->artikelId;
    }
    public function getEan(): int
    {
        return $this->ean;
    }
    public function getNaam(): string
    {
        return $this->naam;
    }
    public function getBeschrijving(): string
    {
        return $this->beschrijving;
    }
    public function getPrijs(): float
    {
        return round($this->prijs * 1.21, 2); // prijs inclusief BTW
    }
    public function getGewichtInGram(): int
    {
        return $this->gewichtInGram;
    }
    public function getBestelpeil(): int
    {
        return $this->bestelpeil;
    }
    public function getVoorraad(): int
    {
        return $this->voorraad;
    }
    public function getMinimumVoorraad(): int
    {
        return $this->minimumVoorraad;
    }
    public function getMaximumVoorraad(): int
    {
        return $this->maximumVoorraad;
    }
    public function getLevertijd(): int
    {
        return $this->levertijd;
    }
    public function getaantalBesteldLeverancier(): int
    {
        return $this->aantalBesteldLeverancier;
    }
    public function getMaxaantalInMagazijnPlaats(): int
    {
        return $this->maxaantalInMagazijnPlaats;
    }
    public function getLeveranciersId(): int
    {
        return $this->leveranciersId;
    }
    public function getPrijsFormatted(): string
    {
        return number_format($this->getPrijs(), 2, ',', '.');
    }
}
