<?php
declare(strict_types=1);

use App\Data\RegisterDao;

require_once __DIR__ . '/App/Data/RegisterDao.php';
session_start();

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;

// Clear session messages
unset($_SESSION['errors'], $_SESSION['success']);

try {
    $dao = new RegisterDao();
    $plaatsOptions = $dao->getAllPlaatsen();
} catch (Exception $e) {
    $errors[] = "Kon plaatsen niet ophalen: " . $e->getMessage();
}

$title = "Registratie";
require_once __DIR__ . '/App/Views/login/register.php';