<?php
declare(strict_types=1);

require_once __DIR__ . '/App/Services/ClientService.php';
require_once __DIR__ . '/App/Services/SessionService.php';
require_once __DIR__ . '/App/Data/RegisterDao.php';

use App\Services\ClientService;
use App\Services\SessionService;
use App\Data\RegisterDao;

session_start();

$service = new ClientService();
$errors = [];
$success = null;

// Huidige gebruiker ophalen
$user = SessionService::getUser();
$username = $user ? $user->getName() : null;
$clientDAO = new \App\Data\ClientDataDAO();
$fullName = $username ? $clientDAO->getFullNameByEmail($username) : null;
if (!$username)
    die("Niet ingelogd");

// Clientgegevens ophalen
$client = $service->getCurrentUser($username);

// Plaatsen ophalen voor dropdown
try {
    $dao = new RegisterDao();
    $plaatsOptions = $dao->getAllPlaatsen();
} catch (Exception $e) {
    $errors[] = "Kon plaatsen niet ophalen: " . $e->getMessage();
}

$title = "Mijn account";
require __DIR__ . '/App/Views/profile/personalInformation.php';
