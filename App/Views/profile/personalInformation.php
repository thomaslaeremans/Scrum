<?php
// $client: Client object
// $plaatsOptions: array met ['postcode' => '1234', 'plaats' => 'Stad']
?>

            <!-- Rechterkant: Formulier -->
            <div class="w-full bg-white p-6 rounded-lg shadow">

                <!-- Titel + knop -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-2">
                    <h1 class="text-2xl font-semibold">Persoonlijke Gegevens</h1>
                    <button id="editButton" type="button"
                        class="btn btn-success text-center md:p-1.5 p-1 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                        Gegevens bewerken
                    </button>
                </div>

                <!-- Success / Error messages -->
                <?php if (!empty($success)): ?>
                    <p class="text-green-600 mb-4"><?= htmlspecialchars($success) ?></p>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <?php foreach ($errors as $error): ?>
                        <p class="text-red-600 mb-2"><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>

                <form action="ClientProcess.php" method="post" class="flex flex-col">

                    <!-- Algemene gegevens -->
                    <section class="flex flex-col">
                        <h2 class="text-xl font-semibold mb-2">Algemene Gegevens</h2>
                        <div class="flex gap-2 flex-col md:flex-row md:!gap-6">
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Voornaam</label>
                                <input type="text" name="voornaam"
                                    value="<?= htmlspecialchars($client->voornaam ?? '') ?>"
                                    class="profileField mt-1 block w-full border border-gray-300 rounded-md p-1.5"
                                    readonly required>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Familienaam</label>
                                <input type="text" name="familienaam"
                                    value="<?= htmlspecialchars($client->familienaam ?? '') ?>"
                                    class="profileField mt-1 block w-full border border-gray-300 rounded-md p-1.5"
                                    readonly required>
                            </div>
                        </div>
                    </section>

                    <!-- Leveringsadres -->
                    <section class="flex flex-col mt-6">
                        <h2 class="text-xl font-semibold mb-2">Leveringsadres</h2>
                        <div class="flex flex-col sm:flex-row gap-2 md:!gap-6">
                            <div class="flex-1 flex flex-col">
                                <label>Straat</label>
                                <input type="text" name="leverings_straat"
                                    value="<?= htmlspecialchars($client->leverings_straat ?? '') ?>"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    readonly required>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label>Nummer</label>
                                <input type="text" name="leverings_nummer"
                                    value="<?= htmlspecialchars($client->leverings_nummer ?? '') ?>"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    readonly required>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label>Bus</label>
                                <input type="text" name="leverings_bus"
                                    value="<?= htmlspecialchars($client->leverings_bus ?? '') ?>"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    readonly>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-2 md:!gap-6 mt-2">
                            <div class="flex-1 flex flex-col">
                                <label>Postcode / Plaats</label>
                                <select name="leverings_postcode_plaats"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    disabled required>
                                    <option value="">-- Kies postcode + plaats --</option>
                                    <?php foreach ($plaatsOptions as $plaats): ?>
                                        <option
                                            value="<?= htmlspecialchars($plaats['postcode'] . ' ' . $plaats['plaats']) ?>"
                                            <?= ($client->leverings_postcode_plaats ?? '') === ($plaats['postcode'] . ' ' . $plaats['plaats']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($plaats['postcode'] . ' - ' . $plaats['plaats']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </section>
                    <!-- Facturatieadres altijd tonen -->
                    <section class="flex flex-col mt-6">
                        <h2 class="text-xl font-semibold mb-2">Facturatieadres</h2>
                        <div class="flex flex-col sm:flex-row gap-2 md:!gap-6">
                            <div class="flex-1 flex flex-col">
                                <label>Straat</label>
                                <input type="text" name="facturatie_straat"
                                    value="<?= htmlspecialchars($client->facturatie_straat ?? '') ?>"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    readonly required>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label>Nummer</label>
                                <input type="text" name="facturatie_nummer"
                                    value="<?= htmlspecialchars($client->facturatie_nummer ?? '') ?>"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    readonly required>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label>Bus</label>
                                <input type="text" name="facturatie_bus"
                                    value="<?= htmlspecialchars($client->facturatie_bus ?? '') ?>"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    readonly>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-2 md:!gap-6 mt-2">
                            <div class="flex-1 flex flex-col">
                                <label>Postcode / Plaats</label>
                                <select name="facturatie_postcode_plaats"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                    disabled required>
                                    <option value="">-- Kies postcode + plaats --</option>
                                    <?php foreach ($plaatsOptions as $plaats): ?>
                                        <option
                                            value="<?= htmlspecialchars($plaats['postcode'] . ' ' . $plaats['plaats']) ?>"
                                            <?= ($client->facturatie_postcode_plaats ?? '') === ($plaats['postcode'] . ' ' . $plaats['plaats']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($plaats['postcode'] . ' - ' . $plaats['plaats']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </section>


                    <!-- Bedrijfsgegevens alleen voor RP -->
                    <?php if (($client->klantType ?? '') === 'RP'): ?>
                        <section class="flex flex-col mt-6">
                            <button type="button" id="toggleCompanyBtn"
                                class="w-full flex justify-between items-center text-left">
                                <h2 class="text-xl font-semibold">Bedrijfsgegevens</h2>
                                <span id="arrow" class="transition-transform text-lg text-black">◀</span>
                            </button>

                            <div id="companySection" class="flex flex-col mt-2 hidden">

                                <div class="flex flex-col md:flex-row gap-2 md:!gap-6">
                                    <div class="flex-1 flex flex-col">
                                        <label>Bedrijfsnaam</label>
                                        <input type="text" name="bedrijfsnaam"
                                            value="<?= htmlspecialchars($client->bedrijfsnaam ?? '') ?>"
                                            class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                            readonly required>
                                    </div>
                                    <div class="flex-1 flex flex-col">
                                        <label>BTW-nummer</label>
                                        <input type="text" name="btwNummer"
                                            value="<?= htmlspecialchars($client->btwNummer ?? '') ?>"
                                            class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                            readonly required>
                                    </div>
                                    <div class="flex-1 flex flex-col">
                                        <label>Functie</label>
                                        <input type="text" name="contact_functie"
                                            value="<?= htmlspecialchars($client->contact_functie ?? '') ?>"
                                            class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5"
                                            readonly required>
                                    </div>
                                </div>

                            </div>
                        </section>
                    <?php endif; ?>


                    <!-- Opslaan knop -->
                    <div id="saveBtnWrapper" class="hidden">
                        <button type="submit"
                            class="mt-4 btn btn-success text-center md:p-1.5 p-1 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                            Wijzigingen opslaan
                        </button>
                    </div>

                </form>
            </div>
   <!--      </div>
   </div>
</div>-->
    <script src="public/js/companyToggle.js"></script>



