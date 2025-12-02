<?php
declare(strict_types=1);

namespace App\Service;

require_once __DIR__ . '/../Data/ClientDataDAO.php';
require_once __DIR__ . '/SessionService.php';

use App\Data\ClientDataDAO;
use App\Services\SessionService;

class ClientService
{
    private ClientDataDAO $dao;

    public function __construct()
    {
        $this->dao = new ClientDataDAO();
    }

    public function getCurrentUserData(): ?array
    {
        $user = SessionService::getUser();
        if (!$user) {
            return null;
        }

        $email = method_exists($user, 'getName') ? $user->getName() : null;
        if (!$email) {
            return null;
        }

        return $this->dao->getClientDataByEmail($email);
    }
}
