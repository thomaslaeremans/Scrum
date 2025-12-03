<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= htmlspecialchars($title) ?></title>
</head>

<body class="bg-gray-100">
    <div class="flex justify-center items-start min-h-screen p-4">
        <div class="w-full max-w-3xl bg-white rounded-xl shadow-lg p-6">

            <h1 class="text-2xl font-semibold mb-4">Mijn Profiel</h1>

            <!-- Success / Error messages -->
            <?php if (!empty($success)): ?>
                <p class="text-green-600 mb-4"><?= htmlspecialchars($success) ?></p>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <p class="text-red-600 mb-2"><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <form action="ClientProcess.php" method="post" class="flex flex-col gap-4">

                <!-- RP: Bedrijf + functie -->
                <?php if ($client->klantType === 'RP'): ?>
                    <div class="flex flex-col gap-2">
                        <label class="font-medium">Bedrijfsnaam</label>
                        <input type="text" name="bedrijfsnaam" required
                            value="<?= htmlspecialchars($client->bedrijfsnaam) ?>"
                            class="border-2 border-gray-300 rounded-lg p-2 w-full">

                        <label class="font-medium">BTW-nummer</label>
                        <input type="text" name="btwNummer" required value="<?= htmlspecialchars($client->btwNummer) ?>"
                            class="border-2 border-gray-300 rounded-lg p-2 w-full">

                        <label class="font-medium">Functie</label>
                        <input type="text" name="contact_functie" required
                            value="<?= htmlspecialchars($client->contact_functie) ?>"
                            class="border-2 border-gray-300 rounded-lg p-2 w-full">
                    </div>
                <?php endif; ?>

                <!-- Persoonsgegevens -->
                <div class="flex flex-col gap-2">
                    <label class="font-medium">Voornaam</label>
                    <input type="text" name="voornaam" required value="<?= htmlspecialchars($client->voornaam) ?>"
                        class="border-2 border-gray-300 rounded-lg p-2 w-full">

                    <label class="font-medium">Achternaam</label>
                    <input type="text" name="familienaam" required value="<?= htmlspecialchars($client->familienaam) ?>"
                        class="border-2 border-gray-300 rounded-lg p-2 w-full">
                </div>

                <!-- Adresgegevens -->
                <div class="flex flex-col gap-2">
                    <label class="font-medium">Facturatieadres</label>
                    <input type="text" name="facturatie_straat" required
                        value="<?= htmlspecialchars($client->facturatie_straat) ?>" placeholder="Straat"
                        class="border-2 border-gray-300 rounded-lg p-2 w-full">

                    <div class="flex gap-2">
                        <input type="text" name="facturatie_nummer" required
                            value="<?= htmlspecialchars($client->facturatie_nummer) ?>" placeholder="Huisnummer"
                            class="border-2 border-gray-300 rounded-lg p-2 flex-1">

                        <input type="text" name="facturatie_bus"
                            value="<?= htmlspecialchars($client->facturatie_bus) ?>" placeholder="Bus (optioneel)"
                            class="border-2 border-gray-300 rounded-lg p-2 flex-1">
                    </div>

                    <label class="font-medium">Postcode / Plaats</label>
                    <select name="facturatie_postcode_plaats" required
                        class="border-2 border-gray-300 rounded-lg p-2 w-full">
                        <option value="">-- Kies postcode + plaats --</option>
                        <?php foreach ($plaatsOptions as $plaats): ?>
                            <option value="<?= htmlspecialchars($plaats['postcode'] . ' ' . $plaats['plaats']) ?>"
                                <?= $client->facturatie_postcode_plaats === ($plaats['postcode'] . ' ' . $plaats['plaats']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($plaats['postcode'] . ' - ' . $plaats['plaats']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Leveringsadres -->
                <div class="flex flex-col gap-2">
                    <label class="font-medium">Leveringsadres</label>
                    <input type="text" name="leverings_straat" required
                        value="<?= htmlspecialchars($client->leverings_straat) ?>" placeholder="Straat"
                        class="border-2 border-gray-300 rounded-lg p-2 w-full">

                    <div class="flex gap-2">
                        <input type="text" name="leverings_nummer" required
                            value="<?= htmlspecialchars($client->leverings_nummer) ?>" placeholder="Huisnummer"
                            class="border-2 border-gray-300 rounded-lg p-2 flex-1">

                        <input type="text" name="leverings_bus" value="<?= htmlspecialchars($client->leverings_bus) ?>"
                            placeholder="Bus (optioneel)" class="border-2 border-gray-300 rounded-lg p-2 flex-1">
                    </div>

                    <label class="font-medium">Postcode / Plaats</label>
                    <select name="leverings_postcode_plaats" required
                        class="border-2 border-gray-300 rounded-lg p-2 w-full">
                        <option value="">-- Kies postcode + plaats --</option>
                        <?php foreach ($plaatsOptions as $plaats): ?>
                            <option value="<?= htmlspecialchars($plaats['postcode'] . ' ' . $plaats['plaats']) ?>"
                                <?= $client->leverings_postcode_plaats === ($plaats['postcode'] . ' ' . $plaats['plaats']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($plaats['postcode'] . ' - ' . $plaats['plaats']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Opslaan button -->
                <div class="flex justify-end mt-4">
                    <button type="submit"
                        class="bg-blue-600 text-white font-semibold p-2 rounded-lg hover:bg-blue-700 transition">
                        Gegevens opslaan
                    </button>
                </div>

            </form>
        </div>
    </div>
</body>

</html>