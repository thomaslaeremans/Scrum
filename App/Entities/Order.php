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
    private ?DateTime $annulatiedatum;
    private ?string $terugbetalingscode;
    private int $bestellingsStatusId;
    private int $actiecodeGebruikt;
    private string $bedrijfsnaam;
    private string $btwNummer;
    private string $voornaam;
    private string $familienaam;
    private int $facturatieAdresId;
    private int $leveringsAdresId;

    private ?string $statusName = null;

    
    private array $orderLines = [];

    

    public function __construct(
    int $bestelId,
     DateTime $besteldatum,
    int $klantId,
     int $betaald,
     string $betalingscode,
     int $betaalwijzeId,
    int $annulatie,
     ?DateTime $annulatiedatum,
    ?string $terugbetalingscode,
     int $bestellingsStatusId,
    ?string $bestellingsStatusNaam,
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

public function getOrderId(): int
{
    return $this->bestelId;
}

public function getOrderDate(): DateTime
{
    return $this->besteldatum;
}

public function getClientId(): int
{
    return $this->klantId;
}

public function getPaymentMade(): int
{
    return $this->betaald;
}

public function getPaymentCode(): string
{
    return $this->betalingscode;
}

public function getPaymentMethodId(): int
{
    return $this->betaalwijzeId;
}

public function getCancelled(): int
{
    return $this->annulatie;
}

public function getCancelledDate(): ?DateTime
{
    return $this->annulatiedatum;
}

public function getRefundCode(): ?string
{
    return $this->terugbetalingscode;
}

public function getOrderStatusId(): int
{
    return $this->bestellingsStatusId;
}

public function getPromoCodeUsed(): int
{
    return $this->actiecodeGebruikt;
}

public function getCompanyName(): string
{
    return $this->bedrijfsnaam;
}

public function getBtwNumber(): string
{
    return $this->btwNummer;
}

public function getFirstName(): string
{
    return $this->voornaam;
}

public function getLastName(): string
{
    return $this->familienaam;
}

public function getBillingAddressId(): int
{
    return $this->facturatieAdresId;
}

public function getDeliveryAddressId(): int
{
    return $this->leveringsAdresId;
}


//orderline and status

public function addOrderLine(OrderLine $line): void
{
    $this->orderLines[] = $line;
}

public function getOrderLines(): array
{
    return $this->orderLines;
}

 public function setStatusName(?string $name): void
{
    $this->statusName = $name;
}

public function getStatusName(): ?string
{
    return $this->statusName;
}



}
