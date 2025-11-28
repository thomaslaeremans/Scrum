<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body class="bg-light-grey">
    <div class="prularia h-full flex items-center ">
        <div
            class="register-card mx-2 p-2 my-2 sm:mx-auto w-full sm:p-5 bg-white rounded-xl sm:w-[610px] md:w-[700px] ">
            <div class="form-container flex items-center justify-center flex-col gap-2 w-full">
                <h1 class="text-h5 font-semibold block w-full text-start">Registreren</h1>
                <form action="registerProcess.php" method="post"
                    class="flex justify-center items-center flex-col w-full gap-2">
                    <div class="choise-section w-full">
                        <div class="flex w-full sm:justify-start gap-2">
                            <label class="flex items-center gap-1 cursor-pointer">
                                <input type="radio" name="account_type" id="account_particulier" value="particulier"
                                    checked class="accent-green">
                                <span>Particulier</span>
                            </label>
                            <label class="flex items-center gap-1 cursor-pointer">
                                <input type="radio" name="account_type" id="account_bedrijf" value="bedrijf"
                                    class="accent-green">
                                <span>Bedrijf</span>
                            </label>
                        </div>
                    </div><!-- /.choise-section -->
                    <div class="personal-info-section w-full flex flex-col gap-1">
                        <h5 class="text-h6 font-semibold">Persoonlijke gegevens</h5>
                        <div class="form-group w-full">
                            <input type="text" name="firstname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Voornaam">
                        </div><!-- form-group -->
                        <div class="form-group w-full">
                            <input type="text" name="lastname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Naam">
                        </div><!-- form-group -->
                    </div><!-- /.personal-info-section -->

                    <div class="company-info-section w-full flex flex-col gap-1 hidden">
                        <h5 class="text-h6 font-semibold">Bedrijfsgegevens</h5>
                        <div class="form-group w-full">
                            <input type="text" name="companyname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Bedrijfsnaam">
                        </div><!-- form-group -->
                        <div class="form-group w-full">
                            <input type="text" name="taxnr"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="BTW NR">
                        </div><!-- form-group -->
                    </div><!-- /.company-info-section -->

                    <div class="address-info-section w-full flex flex-col gap-1">
                        <h5 class="text-h6 font-semibold">Adresgegevens</h5>
                        <div class="form-group w-full">
                            <input type="text" name="streetname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Straatnaam">
                        </div><!-- form-group -->
                        <div class="form-group w-full flex justify-between gap-1">
                            <input type="text" name="streetnumber"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Huisnummer">
                            <input type="text" name="zipcode"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Bus">

                        </div><!-- form-group -->
                        <div class="form-group w-full">
                            <select name="plaatsId"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full">
                                <option value="">-- Kies Postcode + Plaats --</option>
                                <?php foreach ($plaatsOptions as $plaats): ?>
                                    <option value="<?= $plaats['plaatsId'] ?>" <?= (isset($_POST['plaatsId']) && $_POST['plaatsId'] == $plaats['plaatsId']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($plaats['postcode'] . ' - ' . $plaats['plaats']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div><!-- /.address-info-section -->

                    <div class="company-info-section w-full flex flex-col gap-1">
                        <h5 class="text-h6 font-semibold">Inloggegevens</h5>
                        <div class="form-group w-full">
                            <input type="text" name="companyname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Gebruikersnaam">
                        </div><!-- form-group -->
                        <div class="form-group w-full">
                            <input type="password" name="password"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Wachtwoord">
                        </div><!-- form-group -->
                        <div class="form-group w-full">
                            <input type="password" name="password-repeat"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Herhaal wachtwoord">
                        </div><!-- form-group -->
                    </div><!-- /.company-info-section -->


                    <div class="form-group w-full">
                        <label class="flex  gap-2 cursor-pointer">
                            <input type="checkbox" name="terms" class="" required>
                            <span class="text-sm leading-tight">
                                Ik ga akkoord met de
                                <a href="/privacy-policy" class="text-blue hover:underline">privacy policy</a>
                                en de
                                <a href="#" class="text-blue hover:underline">gebruikersvoorwaarden</a>.
                            </span>
                        </label>


                    </div><!-- /.form-group -->
                    <div class="form-group text-right mt-2 w-full">
                        <button type="submit"
                            class="btn btn-success w-full text-center p-1.5 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">Aanmelden</button>
                    </div><!-- form-group -->

                </form>
            </div><!-- form-container -->
        </div><!-- /.login-card -->
    </div><!-- /.prularia -->
</body>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const particulier = document.getElementById('account_particulier');
        const bedrijf = document.getElementById('account_bedrijf');
        const companySection = document.querySelector('.company-info-section')

        bedrijf.addEventListener('change', function () {
            if (bedrijf.checked) {
                companySection.classList.remove('hidden')
            }
        })

        particulier.addEventListener('change', function () {
            if (particulier.checked) {
                companySection.classList.add('hidden')
            }
        })
    })
</script>

</html>