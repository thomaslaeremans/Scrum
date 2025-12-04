<?php
class BestellingPlaatsenDAO
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Plaats een nieuwe bestelling.
     *
     * @param array $sessionData Associatieve array met de sessiongegevens.
     *                           Verwachte keys:
     *                           klantId, betaalwijzeId, actieCodeGebruikt, bedrijfsnaam,
     *                           btwNummer, voornaam, familienaam,
     *                           facturatieAdresId, leveringsAdresId
     * @throws Exception bij fouten
     */
    public function plaatsBestelling(array $sessionData)
    {
        $nu = new DateTime();
        $datumTijd = $nu->format('Y-m-d H:i:s');

        $betaalwijzeId = $sessionData['betaalwijzeId'];

        // Bepaal betaald, betalingscode en bestellingsStatusId op basis van betaalwijze
        if ($betaalwijzeId == 2) {
            $betaald = 1;
            $betalingscode = 'K' . $nu->format('YmdHis'); // bv K20251204123045
            $bestellingsStatusId = 2;
        } elseif ($betaalwijzeId == 3) {
            $betaald = 0;
            $betalingscode = 'O' . $nu->format('YmdHis'); // bv O20251204123045
            $bestellingsStatusId = 1;
        } else {
            throw new Exception('Ongeldige betaalwijzeId: ' . $betaalwijzeId);
        }

        $sql = "INSERT INTO Bestellingen 
            (besteldatum, klantId, betaald, betalingscode, betaalwijzeId, annulatie, annulatiedatum, 
            terugbetalingscode, bestellingsStatusId, actiecodeGebruikt, bedrijfsnaam, btwNummer, 
            voornaam, familienaam, facturatieAdresId, leveringsAdresId)
            VALUES
            (:besteldatum, :klantId, :betaald, :betalingscode, :betaalwijzeId, 0, NULL, NULL,
            :bestellingsStatusId, :actiecodeGebruikt, :bedrijfsnaam, :btwNummer,
            :voornaam, :familienaam, :facturatieAdresId, :leveringsAdresId)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':besteldatum' => $datumTijd,
            ':klantId' => $sessionData['klantId'],
            ':betaald' => $betaald,
            ':betalingscode' => $betalingscode,
            ':betaalwijzeId' => $betaalwijzeId,
            ':bestellingsStatusId' => $bestellingsStatusId,
            ':actiecodeGebruikt' => $sessionData['actieCodeGebruikt'],
            ':bedrijfsnaam' => $sessionData['bedrijfsnaam'],
            ':btwNummer' => $sessionData['btwNummer'],
            ':voornaam' => $sessionData['voornaam'],
            ':familienaam' => $sessionData['familienaam'],
            ':facturatieAdresId' => $sessionData['facturatieAdresId'],
            ':leveringsAdresId' => $sessionData['leveringsAdresId']
        ]);
    }
}
