<?php

declare(strict_types=1);

namespace App\Entities;

use DateTime;

class Order
{
    private int $bestelId;
    private DateTime $besteldatum;
    private int $klantId;
    private int $betaald;
    private string $betalingscode;
    private int $betaalwijzeId;
    private int $annulatie;
    private DateTime $annulatiedatum;
    private string $terugbetalingscode;
    private int $bestellingsStatusId;
    private int $actiecodeGebruikt;
    private string $bedrijfsnaam;
    private string $btwNummer;
    private string $voornaam;
    private string $familienaam;
    private int $facturatieAdresId;
    private int $leveringsAdresId;
    
    

    public function __construct(
    int $bestelId,
     DateTime $besteldatum,
    int $klantId,
     int $betaald,
     string $betalingscode,
     int $betaalwijzeId,
    int $annulatie,
     DateTime $annulatiedatum,
    string $terugbetalingscode,
     int $bestellingsStatusId,
   int $actiecodeGebruikt,
     string $bedrijfsnaam,
     string $btwNummer,
     string $voornaam,
     string $familienaam,
     int $facturatieAdresId,
     int $leveringsAdresId
) {
    $this->bestelId = $bestelId;
    $this->besteldatum = $besteldatum;
    $this->klantId = $klantId;
    $this->betaald = $betaald;
    $this->betalingscode = $betalingscode;
    $this->betaalwijzeId = $betaalwijzeId;
    $this->annulatie = $annulatie;
    $this->annulatiedatum = $annulatiedatum;
    $this->terugbetalingscode = $terugbetalingscode;
    $this->bestellingsStatusId = $bestellingsStatusId;
    $this->actiecodeGebruikt = $actiecodeGebruikt;
    $this->bedrijfsnaam = $bedrijfsnaam;
    $this->btwNummer = $btwNummer;
    $this->voornaam = $voornaam;
    $this->familienaam = $familienaam;
    $this->facturatieAdresId = $facturatieAdresId;
    $this->leveringsAdresId = $leveringsAdresId;
}

public function getBestelId(): int
{
    return $this->bestelId;
}

public function getBesteldatum(): DateTime
{
    return $this->besteldatum;
}

public function getKlantId(): int
{
    return $this->klantId;
}

public function getBetaald(): int
{
    return $this->betaald;
}

public function getBetalingscode(): string
{
    return $this->betalingscode;
}

public function getBetaalwijzeId(): int
{
    return $this->betaalwijzeId;
}

public function getAnnulatie(): int
{
    return $this->annulatie;
}

public function getAnnulatiedatum(): DateTime
{
    return $this->annulatiedatum;
}

public function getTerugbetalingscode(): string
{
    return $this->terugbetalingscode;
}

public function getBestellingsStatusId(): int
{
    return $this->bestellingsStatusId;
}

public function getActiecodeGebruikt(): int
{
    return $this->actiecodeGebruikt;
}

public function getBedrijfsnaam(): string
{
    return $this->bedrijfsnaam;
}

public function getBtwNummer(): string
{
    return $this->btwNummer;
}

public function getVoornaam(): string
{
    return $this->voornaam;
}

public function getFamilienaam(): string
{
    return $this->familienaam;
}

public function getFacturatieAdresId(): int
{
    return $this->facturatieAdresId;
}

public function getLeveringsAdresId(): int
{
    return $this->leveringsAdresId;
}
}
