<?php
declare(strict_types=1);

namespace App\Services;

require_once __DIR__ . '/../Data/ClientDataDAO.php';
require_once __DIR__ . '/../Entities/Client.php';

use App\Data\ClientDataDAO;
use App\Entities\Client;

class ClientService
{
    private ClientDataDAO $dao;

    public function __construct()
    {
        $this->dao = new ClientDataDAO();
    }

    public function getCurrentUser(string $email): ?Client
    {
        return $this->dao->getClientByEmail($email);
    }

    public function updateClient(Client $client): bool
    {
        return $this->dao->updateClient($client);
    }
}
