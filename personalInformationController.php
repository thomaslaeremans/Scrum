<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/App/Services/ClientService.php';
require_once __DIR__ . '/App/Services/SessionService.php';
require_once __DIR__ . '/App/Data/RegisterDao.php';
require __DIR__ . '/vendor/autoload.php';

use App\Services\ClientService;
use App\Services\SessionService;
use App\Data\RegisterDao;
use App\Data\OrderDAO;
use App\Services\OrderHistoryService;
use App\Services\CategoryService;
use App\Services\CartService;



// User ophalen
$user = SessionService::getUser();
if (!$user) {
    die("Niet ingelogd");
}

$username = $user->getName();
$klantId = $user->getId();

// Client gegevens ophalen
$clientService = new ClientService();
$client = $clientService->getCurrentUser($username);
$cartService = new CartService();

// Order history
$orderDAO = new OrderDAO();
$orderHistoryService = new OrderHistoryService($orderDAO);
$orders = $orderHistoryService->getOrderHistoryForUser($klantId);

// needed in orderhistory
$categoryService = new CategoryService();

$user = SessionService::getUser();
$username = $user ? $user->getName() : null;
$clientDAO = new \App\Data\ClientDataDAO();
$fullName = $username ? $clientDAO->getFullNameByEmail($username) : null;


include 'App/Helper/CategoryImages.php';


// Plaatsen ophalen
try {
    $dao = new RegisterDao();
    $plaatsOptions = $dao->getAllPlaatsen();
} catch (Exception $e) {
    $errors[] = "Kon plaatsen niet ophalen: " . $e->getMessage();
}

$title = "Mijn account";

// Naar de dashboard
require __DIR__ . '/App/Views/profile/accountDashboard.php';
