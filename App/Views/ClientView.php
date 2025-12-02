<?php
// $clientData or $error is passed from the controller
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Client gegevens</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>

    <?php if (!empty($error)): ?>
        <div style="color: red;"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!empty($clientData)): ?>
        <h2>Gegevens voor <?= htmlspecialchars($clientData['emailadres']) ?></h2>
        <table>
            <tr>
                <th>Veld</th>
                <th>Waarde</th>
            </tr>
            <tr>
                <td>Voornaam</td>
                <td><?= htmlspecialchars($clientData['voornaam']) ?></td>
            </tr>
            <tr>
                <td>Familienaam</td>
                <td><?= htmlspecialchars($clientData['familienaam']) ?></td>
            </tr>
            <tr>
                <td>Bedrijfsnaam</td>
                <td><?= htmlspecialchars($clientData['bedrijfsnaam'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>BTW Nummer</td>
                <td><?= htmlspecialchars($clientData['btwNummer'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Contact functie</td>
                <td><?= htmlspecialchars($clientData['contact_functie'] ?? '-') ?></td>
            </tr>

            <tr>
                <td>Facturatie straat</td>
                <td><?= htmlspecialchars($clientData['facturatie_straat']) ?></td>
            </tr>
            <tr>
                <td>Facturatie nummer</td>
                <td><?= htmlspecialchars($clientData['facturatie_nummer']) ?></td>
            </tr>
            <tr>
                <td>Facturatie bus</td>
                <td><?= htmlspecialchars($clientData['facturatie_bus']) ?></td>
            </tr>
            <tr>
                <td>Facturatie postcode + plaats</td>
                <td><?= htmlspecialchars($clientData['facturatie_postcode_plaats']) ?></td>
            </tr>

            <tr>
                <td>Leverings straat</td>
                <td><?= htmlspecialchars($clientData['leverings_straat']) ?></td>
            </tr>
            <tr>
                <td>Leverings nummer</td>
                <td><?= htmlspecialchars($clientData['leverings_nummer']) ?></td>
            </tr>
            <tr>
                <td>Leverings bus</td>
                <td><?= htmlspecialchars($clientData['leverings_bus']) ?></td>
            </tr>
            <tr>
                <td>Leverings postcode + plaats</td>
                <td><?= htmlspecialchars($clientData['leverings_postcode_plaats']) ?></td>
            </tr>

            <tr>
                <td>Klant type</td>
                <td><?= htmlspecialchars($clientData['klantType']) ?></td>
            </tr>
        </table>
    <?php else: ?>
        <div>Geen gegevens beschikbaar.</div>
    <?php endif; ?>

</body>

</html>