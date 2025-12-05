<?php
declare(strict_types=1);

namespace App\Entities;

class Bestelling
{
    public int $bestelId;
    public string $besteldatum;
    public int $klantId;
    public int $betaald;
    public string $betaalcode;
    public int $betaalwijzeId;
    public ?int $annulatie;
    public ?string $annulatiedatum;
    public ?string $terugbetalingscode;
    public int $bestellingsStatusId;
    public int $actieCodeGebruikt;
    public string $bedrijfsnaam;
    public string $btwNummer;
    public string $voornaam;
    public string $familienaam;
    public int $facturatieAdresId;
    public int $leveringsAdresId;

    public function __construct(array $data)
    {
        $this->bestelId = $data['bestelId'] ?? 0;
        $this->besteldatum = $data['besteldatum'];
        $this->klantId = $data['klantId'];
        $this->betaald = $data['betaald'];
        $this->betaalcode = $data['betaalcode'];
        $this->betaalwijzeId = $data['betaalwijzeId'];
        $this->annulatie = $data['annulatie'] ?? null;
        $this->annulatiedatum = $data['annulatiedatum'] ?? null;
        $this->terugbetalingscode = $data['terugbetalingscode'] ?? null;
        $this->bestellingsStatusId = $data['bestellingsStatusId'];
        $this->actieCodeGebruikt = $data['actieCodeGebruikt'];
        $this->bedrijfsnaam = $data['bedrijfsnaam'] ?? '';
        $this->btwNummer = $data['btwNummer'] ?? '';
        $this->voornaam = $data['voornaam'];
        $this->familienaam = $data['familienaam'];
        $this->facturatieAdresId = $data['facturatieAdresId'];
        $this->leveringsAdresId = $data['leveringsAdresId'];
    }
}
