<?php
declare(strict_types=1);

require_once __DIR__ . '/App/Services/ClientService.php';
require_once __DIR__ . '/App/Services/SessionService.php';

use App\Service\ClientService;
use App\Services\SessionService;

class ClientController
{
    private ClientService $service;

    public function __construct()
    {
        $this->service = new ClientService();
    }

    public function showCurrentUser(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $clientData = $this->service->getCurrentUserData();
        $error = null;

        if (!$clientData) {
            $error = "Geen ingelogde gebruiker of geen gegevens beschikbaar.";
        }

        $viewPath = __DIR__ . '/App/Views/ClientView.php';
        if (!file_exists($viewPath)) {
            die("View niet gevonden op: $viewPath");
        }

        include $viewPath;
    }
}

// Run the controller
$controller = new ClientController();
$controller->showCurrentUser();
