<?php
// App/Services/BestellijnService.php
declare(strict_types=1);

namespace App\Services;

require_once __DIR__ . '/../Data/BestellijnDAO.php';
use App\Data\BestellijnDAO;
use App\Entities\Bestellijn;

class BestellijnService
{
    private BestellijnDAO $dao;

    public function __construct()
    {
        $this->dao = new BestellijnDAO();
    }

    public function createBestellijn(Bestellijn $lijn): int
    {
        return $this->dao->insertBestellijn($lijn);
    }

    public function getBestellijnenByBestelId(int $bestelId): array
    {
        return $this->dao->getBestellijnenByBestelId($bestelId);
    }
}
