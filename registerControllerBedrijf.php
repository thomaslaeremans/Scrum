<?php
declare(strict_types=1);

use App\Services\RegisterServiceBedrijf;

require_once __DIR__ . '/App/Services/RegisterServiceBedrijf.php';
session_start();

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;

// Clear session messages
unset($_SESSION['errors'], $_SESSION['success']);

try {
    $service = new RegisterServiceBedrijf();
    $plaatsOptions = $service->getAllPlaatsen();
} catch (Exception $e) {
    $errors[] = "Kon plaatsen niet ophalen: " . $e->getMessage();
}

$title = "Registratie Bedrijf";
require_once __DIR__ . '/App/Views/login/registerBedrijf.php';
