<?php
declare(strict_types=1);

session_start();

// Welke pagina moet getoond worden?
$page = $_GET['page'] ?? '';

switch ($page) {
    case 'privacy':
        require_once __DIR__ . '/App/Views/extraInfo/privacyPolicy.php';
        break;

    case 'gebruikersvoorwaarden':
        require_once __DIR__ . '/App/Views/extraInfo/gebruiksvoorwaarden.php';
        break;

    default:
        // Als er iets misgaat, terug naar home of foutmelding
        header('Location: index.php');
        exit;
}
