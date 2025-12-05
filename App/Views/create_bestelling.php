<?php
// View voor nieuwe bestelling
// Variabelen vanuit controller: $betaalwijzeId, $actieCodeGebruikt
?>

<h2>Nieuwe bestelling</h2>

<form method="post" action="">
    <label>Betaalwijze:</label>
    <select name="betaalwijze">
        <option value="2" <?= ($betaalwijzeId ?? 3) == 2 ? "selected" : "" ?>>Kaart</option>
        <option value="3" <?= ($betaalwijzeId ?? 3) == 3 ? "selected" : "" ?>>Overschrijving</option>
    </select>
    <br><br>

    <label>Actiecode gebruikt?</label>
    <select name="actiecode">
        <option value="0" <?= ($actieCodeGebruikt ?? 0) == 0 ? "selected" : "" ?>>Nee</option>
        <option value="1" <?= ($actieCodeGebruikt ?? 0) == 1 ? "selected" : "" ?>>Ja</option>
    </select>
    <br><br>

    <button type="submit">Bestelling aanmaken</button>
</form>

<?php if (!empty($cartItems)): ?>
    <hr>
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
<?php else: ?>
    <p>Winkelwagen is leeg.</p>
<?php endif; ?>