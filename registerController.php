<?php
declare(strict_types=1);
session_start();

use App\Data\RegisterDao;
require_once __DIR__ . '/App/Data/RegisterDao.php';

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']); // Clear errors after showing

$success = null; // Success only handled on login page

// --- Haal alle plaatsen op voor dropdown ---
$plaatsOptions = [];
try {
    $dao = new RegisterDao();
    $plaatsOptions = $dao->getAllPlaatsen();
} catch (Exception $e) {
    $errors[] = "Kon plaatsen niet ophalen: " . $e->getMessage();
}

$title = "Registreren";
require_once __DIR__ . '/App/Views/login/register.php';
