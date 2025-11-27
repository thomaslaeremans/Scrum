<?php
declare(strict_types=1);
session_start();

use App\Data\RegisterDao;
require_once __DIR__ . '/App/Data/RegisterDao.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['terms'])) {
        $errors[] = "Je moet akkoord gaan met de privacy policy en gebruikersvoorwaarden.";
    }

    $required = ['firstname', 'lastname', 'email', 'password', 'password-repeat', 'streetname', 'streetnumber', 'plaatsId'];
    foreach ($required as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            $errors[] = "Veld '$field' is verplicht.";
        }
    }

    // Wachtwoord check
    if (isset($_POST['password'], $_POST['password-repeat']) && $_POST['password'] !== $_POST['password-repeat']) {
        $errors[] = "Wachtwoorden komen niet overeen.";
    }

    // Wachtwoordvoorwaarden
    if (isset($_POST['password']) && !preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $_POST['password'])) {
        $errors[] = "Wachtwoord moet minstens 8 tekens bevatten, met 1 hoofdletter, 1 nummer en 1 symbool.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: registerController.php');
        exit;
    }

    // --- Alle data ophalen ---
    $voornaam = trim($_POST['firstname']);
    $familienaam = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $wachtwoord = $_POST['password'];
    $straat = trim($_POST['streetname']);
    $huisnummer = trim($_POST['streetnumber']);
    $busnummer = trim($_POST['busnumber'] ?? '');
    $plaatsId = (int) $_POST['plaatsId'];

    try {
        $dao = new RegisterDao();
        $dao->registreer(
            $voornaam,
            $familienaam,
            $email,
            $wachtwoord,
            $straat,
            $huisnummer,
            $busnummer ?: null,
            $plaatsId
        );

        // Succesmelding via session
        $_SESSION['success'] = "Registratie geslaagd! Je kunt nu inloggen.";
        header('Location: loginController.php');
        exit;

    } catch (Exception $e) {
        $_SESSION['errors'] = [$e->getMessage()];
        header('Location: registerController.php');
        exit;
    }
}
