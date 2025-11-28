<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body class="bg-light-grey">
    <div class="prularia h-[100vh] flex items-center ">
        <div
            class="login-card mx-2 p-2 my-auto sm:mx-auto w-full sm:p-5 bg-white rounded-xl sm:w-[610px] md:w-[700px] ">
            <div class="form-container flex items-center  justify-center flex-col gap-2 w-full">
                <h1 class="text-h5 font-semibold w-full text-start">Aanmelden</h1>

                <!-- ERROR BLOCK -->
                <?php if (!empty($error)): ?>
                    <p class="error text-red-500 text-center">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                <?php endif; ?>
                <!-- END ERROR BLOCK -->

                <form action="loginProcess.php" method="post" class="flex justify-center items-center flex-col w-full">
                    <div class="form-group w-full">
                        <input type="text" name="email"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="E-mailadres">
                    </div><!-- form-group -->

                    <div class="form-group mt-1 w-full">
                        <input type="password" name="password"
                            class="form-control px-1.5 py-1.5 border-2 border-grey rounded-lg w-full"
                            placeholder="Wachtwoord">
                    </div><!-- form-group -->
                    <div class="forget-password w-full mt-1 text-center sm:text-left">
                        <a class="text-dark-grey underline hover:text-blue" href="">Wachtwoord vergeten?</a>
                    </div><!-- /.forget-password -->

                    <div class="form-group text-right mt-2 w-full">
                        <button type="submit"
                            class="btn btn-success w-full text-center p-1.5 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                            Aanmelden
                        </button>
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