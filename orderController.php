<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/vendor/autoload.php';
require_once 'bootstrap.php';

use App\Data\OrderDAO;
use App\Services\OrderHistoryService;


$klantId = 1; // ← CHANGE THIS to this -> $klantId = $_SESSION['user']->getId();


$orderDAO = new OrderDAO();
$service = new OrderHistoryService($orderDAO);


$orders = $service->getOrderHistoryForUser($klantId);



$title = 'Mijn account';
$view = 'App/Views/components/orderHistory.php';

include $view;
