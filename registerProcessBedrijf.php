<?php
declare(strict_types=1);

use App\Data\RegisterDaoBedrijf;

require_once __DIR__ . '/App/Data/RegisterDaoBedrijf.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Vereiste velden ---
    $required = [
        'company_name',
        'btw_number',
        'firstname',
        'lastname',
        'functie',
        'email',
        'password',
        'password-repeat',
        'streetname',
        'streetnumber',
        'plaatsId'
    ];

    foreach ($required as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            $errors[] = "Veld '$field' is verplicht.";
        }
    }

    if (!isset($_POST['terms'])) {
        $errors[] = "Je moet akkoord gaan met de privacy policy en gebruikersvoorwaarden.";
    }

    // --- Wachtwoordregels ---
    if (isset($_POST['password'], $_POST['password-repeat']) && $_POST['password'] !== $_POST['password-repeat']) {
        $errors[] = "Wachtwoorden komen niet overeen.";
    }

    if (isset($_POST['password']) && !preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $_POST['password'])) {
        $errors[] = "Wachtwoord moet minstens 8 tekens bevatten, met 1 hoofdletter, 1 nummer en 1 symbool.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: registerControllerBedrijf.php');
        exit;
    }

    try {
        $dao = new RegisterDaoBedrijf();

        $klantId = $dao->registreerBedrijf(
            trim($_POST['company_name']),
            trim($_POST['btw_number']),
            trim($_POST['firstname']),
            trim($_POST['lastname']),
            trim($_POST['functie']),
            trim($_POST['email']),
            $_POST['password'],
            trim($_POST['streetname']),
            trim($_POST['streetnumber']),
            trim($_POST['busnumber'] ?? '') ?: null,
            (int) $_POST['plaatsId']
        );

        // --- Redirect naar loginController met succesmelding ---
        $_SESSION['success'] = "Registratie geslaagd! Je kan nu inloggen.";
        header('Location: loginController.php');
        exit;

    } catch (Exception $e) {
        // --- Foutmelding opslaan en terug naar registratiepagina ---
        $_SESSION['errors'] = [$e->getMessage()];
        header('Location: registerControllerBedrijf.php');
        exit;
    }
}
