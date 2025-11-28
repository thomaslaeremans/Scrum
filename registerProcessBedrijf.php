<?php
declare(strict_types=1);

use App\Services\RegisterServiceBedrijf;

require_once __DIR__ . '/App/Services/RegisterServiceBedrijf.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registerControllerBedrijf.php');
    exit;
}

$service = new RegisterServiceBedrijf();

try {
    $klantId = $service->registreerBedrijf($_POST);
    $_SESSION['success'] = "Registratie geslaagd! Je kan nu inloggen.";
    header('Location: loginController.php');
    exit;
} catch (Exception $e) {
    $_SESSION['errors'] = [$e->getMessage()];
    header('Location: registerControllerBedrijf.php');
    exit;
}
