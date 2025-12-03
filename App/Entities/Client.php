<?php
declare(strict_types=1);

namespace App\Entities;

class Client
{
    public int $gebruikersAccountId;
    public int $klantId;
    public string $emailadres;
    public string $klantType; // 'RP' of 'NP'

    // Names
    public ?string $voornaam = null;
    public ?string $familienaam = null;

    // RP fields
    public ?string $bedrijfsnaam = null;
    public ?string $btwNummer = null;
    public ?string $contact_functie = null;

    // Adressen
    public ?int $facturatieAdresId = null;
    public ?int $leveringsAdresId = null;
    public ?string $facturatie_straat = null;
    public ?string $facturatie_nummer = null;
    public ?string $facturatie_bus = null;
    public ?string $facturatie_postcode_plaats = null;
    public ?string $leverings_straat = null;
    public ?string $leverings_nummer = null;
    public ?string $leverings_bus = null;
    public ?string $leverings_postcode_plaats = null;
}
