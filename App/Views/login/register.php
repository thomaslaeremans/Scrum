<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= htmlspecialchars($title) ?></title>
</head>

<body class="bg-light-grey">
    <div class="prularia h-full flex items-center">
        <div class="register-card mx-2 p-2 my-2 sm:mx-auto w-full sm:p-5 bg-white rounded-xl sm:w-[610px] md:w-[700px]">

            <!-- Foutmelding -->
            <?php if (!empty($errors)): ?>
                <div class="p-2 mb-2 border-2 border-red-500 text-red-500 rounded">
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="form-container flex items-center justify-center flex-col gap-2 w-full">
                <h1 class="text-h5 font-semibold block w-full text-start">Registreren</h1>

                <form action="registerProcess.php" method="post"
                    class="flex justify-center items-center flex-col w-full gap-2">

                    <!-- Altijd particulier -->
                    <input type="hidden" name="account_type" value="particulier">

                    <!-- Persoonlijke info -->
                    <div class="personal-info-section w-full flex flex-col gap-1">
                        <h5 class="text-h6 font-semibold">Persoonlijke gegevens</h5>
                        <div class="form-group w-full">
                            <input type="text" name="firstname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Voornaam"
                                value="<?= isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : '' ?>">
                        </div>
                        <div class="form-group w-full">
                            <input type="text" name="lastname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Achternaam"
                                value="<?= isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : '' ?>">
                        </div>
                    </div>

                    <!-- Adresgegevens -->
                    <div class="address-info-section w-full flex flex-col gap-1">
                        <h5 class="text-h6 font-semibold">Adresgegevens</h5>
                        <div class="form-group w-full">
                            <input type="text" name="streetname"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Straatnaam"
                                value="<?= isset($_POST['streetname']) ? htmlspecialchars($_POST['streetname']) : '' ?>">
                        </div>
                        <div class="form-group w-full flex gap-1">
                            <input type="text" name="streetnumber"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg flex-1"
                                placeholder="Huisnummer"
                                value="<?= isset($_POST['streetnumber']) ? htmlspecialchars($_POST['streetnumber']) : '' ?>">
                            <input type="text" name="busnumber"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg flex-1"
                                placeholder="Bus"
                                value="<?= isset($_POST['busnumber']) ? htmlspecialchars($_POST['busnumber']) : '' ?>">
                        </div>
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
                    </div>
                    <!-- Inloggegevens -->
                    <div class="login-info-section w-full flex flex-col gap-1">
                        <h5 class="text-h6 font-semibold">Inloggegevens</h5>
                        <div class="form-group w-full">
                            <input type="email" name="email"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="E-mailadres"
                                value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                        </div>
                        <div class="form-group w-full">
                            <input type="password" name="password"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Wachtwoord">
                        </div>
                        <div class="form-group w-full">
                            <input type="password" name="password-repeat"
                                class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                                placeholder="Herhaal wachtwoord">
                        </div>
                    </div>

                    <!-- Voorwaarden -->
                    <div class="form-group w-full">
                        <label class="flex gap-2 cursor-pointer">
                            <input type="checkbox" name="terms" class="" <?= isset($_POST['terms']) ? 'checked' : '' ?>
                                required>
                            <span class="text-sm leading-tight">
                                Ik ga akkoord met de
                                <a href="extraInfoController.php?page=privacy" class="text-blue hover:underline">privacy
                                    policy</a>
                                en de
                                <a href="extraInfoController.php?page=gebruikersvoorwaarden"
                                    class="text-blue hover:underline">gebruikersvoorwaarden</a>.
                            </span>
                        </label>
                    </div>

                    <!-- Registreren button -->
                    <div class="form-group text-right mt-2 w-full">
                        <button type="submit"
                            class="btn btn-success w-full text-center p-1.5 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                            Registreren
                        </button>
                    </div>

                    <!-- Nieuwe knoppen: Terug naar login & Registreren als bedrijf -->
                    <div class="form-group flex flex-wrap gap-2 mt-2 w-full">
                        <a href="loginController.php"
                            class="btn btn-success flex-1 text-center p-1.5 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                            Terug naar login
                        </a>

                        <a href="registerControllerBedrijf.php"
                            class="btn btn-success flex-1 text-center p-1.5 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                            Registreren als bedrijf
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</body>

</html>