<?php
// View voor overzicht van laatst aangemaakte bestelling
// Variabelen vanuit controller: $bestelling, $cartItems
?>

<h2>Overzicht van bestelling</h2>

<p><strong>Besteldatum:</strong> <?= htmlspecialchars($bestelling->besteldatum) ?></p>
<p><strong>Klant:</strong> <?= htmlspecialchars($bestelling->voornaam . ' ' . $bestelling->familienaam) ?></p>
<p><strong>Betaalwijze:</strong> <?= ($bestelling->betaalwijzeId == 2 ? 'Kaart' : 'Overschrijving') ?></p>
<p><strong>Betaald:</strong> <?= ($bestelling->betaald ? 'Ja' : 'Nee') ?></p>
<p><strong>Betaalcode:</strong> <?= htmlspecialchars($bestelling->betaalcode) ?></p>

<h3>Artikelen in winkelwagen</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>ArtikelId</th>
        <th>Aantal</th>
    </tr>
    <?php foreach ($cartItems as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['id']) ?></td>
            <td><?= htmlspecialchars($item['amount']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p><a href="create_bestelling.php">Nieuwe bestelling maken</a></p>
