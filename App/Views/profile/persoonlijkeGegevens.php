<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body class="bg-gray-100">

    <?php require_once 'App/Views/components/navigatie.php'; ?>

    <div class="min-h-screen p-3 mt-4">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-6">

            <!-- Linker navigatie -->
            <aside class="w-full lg:w-1/4 bg-white p-6 rounded-lg shadow">
                <ul class="space-y-2">
                    <li><a href="#" class="text-blue-600 font-semibold hover:underline">Persoonlijke gegevens</a></li>
                    <li><a href="#" class="text-blue-600 hover:underline">Mijn bestellingen</a></li>
                </ul>
            </aside>

            <!-- Rechterkant: Formulier -->
            <main class="w-full lg:w-3/4 bg-white p-6 rounded-lg shadow">

                <!-- Titel + knop -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-2">
                    <h1 class="text-2xl font-semibold">Persoonlijke Gegevens</h1>
                    <button id="editButton" type="button"
                        class="btn btn-success text-center md:p-1.5 p-1 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                        Gegevens bewerken
                    </button>
                </div>

                <form class="flex flex-col">

                    <!-- ========================================================= -->
                    <!-- GEWONE GEBRUIKER                                            -->
                    <!-- ========================================================= -->
                    <section class="flex flex-col">
                        <h2 class="text-xl font-semibold mb-2">Algemene Gegevens</h2>

                        <!-- Voornaam & Familienaam -->
                        <div class="flex gap-2 flex-col md:flex-row md:!gap-6">
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Voornaam</label>
                                <input type="text" value="Tom"
                                    class="profileField mt-1 block w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                    readonly>
                            </div>

                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Familienaam</label>
                                <input type="text" value="Kwanten"
                                    class="profileField mt-1 block w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                    readonly>
                            </div>
                        </div>

                        <!-- Titel leveringsadres -->
                        <h3 class="text-lg font-semibold mb-2 mt-4">Leveringsadres</h3>

                        <div class="flex flex-col sm:flex-row gap-2 md:!gap-6">
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Straat</label>
                                <input type="text" value="Straatweg 1"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                    readonly>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Nummer</label>
                                <input type="text" value="12"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                    readonly>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Bus</label>
                                <input type="text" value="A"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                    readonly>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-2 md:!gap-6 mt-2">
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Postcode</label>
                                <input type="text" value="1234"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                    readonly>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <label class="block text-sm font-medium text-gray-700">Plaats</label>
                                <input type="text" value="Stad"
                                    class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                    readonly>
                            </div>
                        </div>
                    </section>

                    <!-- ========================================================= -->
                    <!-- BEDRIJFS GEBRUIKER — UITKLAPBAAR                          -->
                    <!-- ========================================================= -->
                    <section class="flex flex-col mt-6">

                        <!-- Toggle knop -->
                        <button type="button" id="toggleCompanyBtn"
                            class="w-full flex justify-between items-center text-left">
                            <h2 class="text-xl font-semibold">Bedrijfsgegevens</h2>
                            <span id="arrow" class="transition-transform text-lg text-black">◀</span>
                        </button>

                        <!-- Verborgen blok -->
                        <div id="companySection" class="flex flex-col mt-2 hidden">

                            <div class="flex flex-col md:flex-row gap-2 md:!gap-6">
                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">Bedrijfsnaam</label>
                                    <input type="text" value="Mijn Bedrijf"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>

                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">BTW-nummer</label>
                                    <input type="text" value="BE0123456789"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>

                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">Contact functie</label>
                                    <input type="text" value="Zaakvoerder"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>
                            </div>

                            <!-- Titel facturatieadres -->
                            <h3 class="text-lg font-semibold mt-4 mb-2">Facturatieadres</h3>

                            <div class="flex flex-col sm:flex-row gap-2 md:!gap-6">
                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">Straat</label>
                                    <input type="text" value="Bedrijfstraat"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>
                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">Nummer</label>
                                    <input type="text" value="55"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>
                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">Bus</label>
                                    <input type="text" value="2B"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row gap-2 mt-2 md:!gap-6">
                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">Postcode</label>
                                    <input type="text" value="2000"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>
                                <div class="flex-1 flex flex-col">
                                    <label class="block text-sm font-medium text-gray-700">Plaats</label>
                                    <input type="text" value="Antwerpen"
                                        class="profileField mt-1 w-full border border-gray-300 rounded-md p-1.5 bg-gray-100"
                                        readonly>
                                </div>
                            </div>

                        </div>
                    </section>

                    <!-- Opslaan knop -->
                    <div id="saveBtnWrapper" class="hidden">
                        <button type="submit"
                            class="mt-4 btn btn-success text-center md:p-1.5 p-1 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                            Wijzigingen opslaan
                        </button>
                    </div>

                </form>
            </main>
        </div>
    </div>

    <!-- ============================================= -->
    <!-- SCRIPTS                                        -->
    <!-- ============================================= -->
    <script>
        const editButton = document.getElementById('editButton');
        const saveBtnWrapper = document.getElementById('saveBtnWrapper');
        const fields = document.querySelectorAll('.profileField');

        editButton.addEventListener('click', () => {
            fields.forEach(f => {
                f.readOnly = !f.readOnly;
                f.classList.toggle('bg-gray-100');
            });

            saveBtnWrapper.classList.toggle('hidden');
        });

        // BEDRIJF UITKLAPPEN
        const toggleCompanyBtn = document.getElementById('toggleCompanyBtn');
        const companySection = document.getElementById('companySection');
        const arrow = document.getElementById('arrow');

        toggleCompanyBtn.addEventListener('click', () => {
            const isOpen = !companySection.classList.contains('hidden');
            companySection.classList.toggle('hidden');
            arrow.textContent = isOpen ? '◀' : '▼'; // Links (dicht) of omlaag (open)
        });
    </script>

</body>

</html>