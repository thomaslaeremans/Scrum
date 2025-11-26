<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body class="bg-light-grey">
    <div class="prularia h-[100vh] flex items-center ">
        <div class="register-card  my-auto mx-auto w-full p-2 sm:w-[610px]">
            <div class="form-container flex items-center bg-white  rounded-xl justify-center flex-col p-2 gap-2 w-full">
                <h1 class="text-h5 font-semibold text-red-500">Registreren</h1>
                <form action="registerProcess.php" method="post"
                    class="flex justify-center items-center flex-col w-full">
                    <div class="choise-section w-full">
                        <div class="flex justify-around w-full sm:justify-start sm:gap-2">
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


                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Naam">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Voornaam">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Straatnaam">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Huisnummer">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Postcode">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Gemeente">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Email">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Wachtwoord">
                    </div><!-- form-group -->
                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Herhaal wachtwoord">
                    </div><!-- form-group -->

                    <div class="forget-password w-full mt-1 text-center sm:text-left">
                        <a class="text-dark-grey underline hover:text-blue" href="">Wachtwoord vergeten?</a>
                    </div><!-- /.forget-password -->

                    <div class="form-group text-right mt-2 w-full">
                        <button type="submit"
                            class="btn btn-success w-full text-center p-1.5 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">Aanmelden</button>
                    </div><!-- form-group -->

                </form>
                <div class="register-section">
                    <p class="text-center text-dark-grey ">Heb je nog geen account bij ons? Maak
                        dan eerst een nieuw
                        account aan <a class="text-blue underline hover:no-underline"
                            href="./registerController.php">voor jezelf</a> of <a
                            class="text-blue underline hover:no-underline" href="./registerController.php">je
                            bedrijf</a>.
                    </p>
                </div><!-- /.register-section -->
            </div><!-- form-container -->
        </div><!-- /.login-card -->
    </div><!-- /.prularia -->
</body>

</html>