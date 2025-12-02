<?php

declare(strict_types=1);

namespace App\Services;
require_once __DIR__ . '/../Data/RegisterDao.php';
use App\Data\RegisterDao;
use Exception;

class RegisterService
{
    private RegisterDao $dao;

    public function __construct()
    {
        $this->dao = new RegisterDao();
    }

    public function registerUser(array $data): int
    {
        $this->validate($data);

        return $this->dao->registreer(
            trim($data['firstname']),
            trim($data['lastname']),
            trim($data['email']),
            $data['password'],
            trim($data['streetname']),
            trim($data['streetnumber']),
            trim($data['busnumber'] ?? '') ?: null,
            (int) $data['plaatsId']
        );
    }

    private function validate(array $data): void
    {
        $required = ['firstname', 'lastname', 'email', 'password', 'password-repeat', 'streetname', 'streetnumber', 'plaatsId'];
        $errors = [];

        foreach ($required as $field) {
            if (!isset($data[$field]) || trim($data[$field]) === '') {
                $errors[] = "Veld '$field' is verplicht.";
            }
        }

        if (!isset($data['terms'])) {
            $errors[] = "Je moet akkoord gaan met de privacy policy en gebruikersvoorwaarden.";
        }

        if (isset($data['password'], $data['password-repeat']) && $data['password'] !== $data['password-repeat']) {
            $errors[] = "Wachtwoorden komen niet overeen.";
        }

        if (isset($data['password']) && !preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $data['password'])) {
            $errors[] = "Wachtwoord moet minstens 8 tekens bevatten, met 1 hoofdletter, 1 nummer en 1 symbool.";
        }

        if (!empty($errors)) {
            throw new Exception(implode('<br>', $errors));
        }
    }
}
