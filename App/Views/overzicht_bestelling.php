<!DOCTYPE html>
<html lang="nl">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= htmlspecialchars($title) ?></title>
</head>

<body>
    <?php include_once 'App/Views/components/navigatie.php'; ?>

    <div class="container mx-auto mt-4 mb-4 px-2 sm:px-2 lg:px-0 md:px-0">
        <div class="bg-white p-4 rounded-xl shadow-md">
            <h1 class="text-h3 font-semibold mb-4">Bedankt voor je bestelling!</h1>

            <h2 class="text-h5 font-semibold mt-2">Bestelgegevens</h2>
            <p><strong>Besteldatum:</strong> <?= htmlspecialchars($bestelling->besteldatum) ?></p>
            <p><strong>Klant:</strong> <?= htmlspecialchars($bestelling->voornaam . ' ' . $bestelling->familienaam) ?>
            </p>
            <p><strong>Betaalwijze:</strong> <?= ($bestelling->betaalwijzeId == 2 ? 'Kaart' : 'Overschrijving') ?></p>
            <p><strong>Betaald:</strong> <?= ($bestelling->betaald ? 'Ja' : 'Nee') ?></p>
            <p><strong>Betaalcode:</strong> <?= htmlspecialchars($bestelling->betaalcode) ?></p>
            <p><strong>Promo code gebruikt:</strong> <?= !empty($bestelling->actieCodeGebruikt) ? 'Ja' : 'Nee' ?></p>

            <h2 class="text-h5 font-semibold mt-4">Artikelen in bestelling</h2>
            <table class="table-auto w-full border border-gray-200 mt-2">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-2 py-1 border">Naam</th>
                        <th class="px-2 py-1 border">Aantal</th>
                        <th class="px-2 py-1 border">Prijs per stuk</th>
                        <th class="px-2 py-1 border">Totaal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td class="px-2 py-1 border"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="px-2 py-1 border"><?= htmlspecialchars($item['amount']) ?></td>
                            <td class="px-2 py-1 border"><?= number_format($item['price'], 2, ',', '.') ?>€</td>
                            <td class="px-2 py-1 border"><?= number_format($item['productTot'], 2, ',', '.') ?>€</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="mt-4 text-right">
                <p><strong>Subtotaal:</strong> <?= number_format($summary['subTot'], 2, ',', '.') ?>€</p>
                <p><strong>Korting:</strong> <?= number_format($summary['discount'] ?? 0, 2, ',', '.') ?>€</p>
                <p><strong>BTW (21%):</strong> <?= number_format(($summary['total'] ?? 0) * 0.21, 2, ',', '.') ?>€</p>
                <p class="text-xl font-semibold"><strong>Totaal:</strong>
                    <?= number_format($summary['total'] ?? 0, 2, ',', '.') ?>€</p>
            </div>

            <div class="mt-4">
                <a href="homeController.php"
                    class="btn bg-green text-white px-4 py-2 rounded-lg hover:bg-green-dark">Terug naar producten</a>
                <a href="cartController.php"
                    class="btn bg-green text-white px-4 py-2 rounded-lg hover:bg-green-dark">Winkelwagen bekijken</a>
            </div>
        </div>
    </div>

    <?php include_once 'App/Views/components/footer.php'; ?>
</body>

</html>