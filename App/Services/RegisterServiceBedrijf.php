<?php
declare(strict_types=1);

namespace App\Services;

use App\Data\RegisterDaoBedrijf;
use Exception;

require_once __DIR__ . '/../Data/RegisterDaoBedrijf.php';

class RegisterServiceBedrijf
{
    private RegisterDaoBedrijf $dao;

    public function __construct()
    {
        $this->dao = new RegisterDaoBedrijf();
    }

    public function registreerBedrijf(array $data): int
    {
        $this->validate($data);

        return $this->dao->registreerBedrijf(
            $data['company_name'],
            $data['btw_number'],
            $data['firstname'],
            $data['lastname'],
            $data['functie'],
            $data['email'],
            $data['password'],
            $data['streetname'],
            $data['streetnumber'],
            trim($data['busnumber'] ?? '') ?: null,
            (int) $data['plaatsId']
        );
    }

    public function getAllPlaatsen(): array
    {
        return $this->dao->getAllPlaatsen();
    }

    private function validate(array $data): void
    {
        $required = ['company_name', 'btw_number', 'firstname', 'lastname', 'functie', 'email', 'password', 'password-repeat', 'streetname', 'streetnumber', 'plaatsId'];
        $errors = [];

        foreach ($required as $field) {
            if (!isset($data[$field]) || trim($data[$field]) === '')
                $errors[] = "Veld '$field' is verplicht.";
        }

        if (!isset($data['terms']))
            $errors[] = "Je moet akkoord gaan met de privacy policy en gebruikersvoorwaarden.";

        if (isset($data['password'], $data['password-repeat']) && $data['password'] !== $data['password-repeat'])
            $errors[] = "Wachtwoorden komen niet overeen.";

        if (isset($data['password']) && !preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $data['password']))
            $errors[] = "Wachtwoord moet minstens 8 tekens bevatten, met 1 hoofdletter, 1 nummer en 1 symbool.";

        if (!empty($errors))
            throw new Exception(implode('<br>', $errors));
    }
}
