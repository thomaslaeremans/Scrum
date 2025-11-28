<?php
namespace App\Services;

require_once __DIR__ . '/../Data/UserDAO.php';
require_once __DIR__ . '/../Entities/User.php';
require_once __DIR__ . '/../Services/SessionService.php';
require_once __DIR__ . '/../Exceptions/LoginException.php';

use App\Data\UserDAO;
use App\Entities\User;
use App\Services\SessionService;
use App\Exceptions\LoginException;

class LoginService
{
    public function loginUser(User $formUser): void
    {
        $dao = new UserDAO();
        $data = $dao->getUserByName($formUser);

        // User not found
        if ($data === null) {
            throw new LoginException(
                'Wrong username and/or password',
                LoginException::INVALID_CREDENTIALS
            );
        }

        // Account disabled
        if ((int) $data['disabled'] === 1) {
            SessionService::removeUser();
            throw new LoginException(
                'Your account is disabled. Please contact support if you think this was a mistake.',
                LoginException::DISABLED_ACCOUNT
            );
        }

        $storedPassword = $data['wachtwoord'];
        $inputPassword = $formUser->getPassword();

        $isHashed = str_starts_with($storedPassword, '$2y$')
            || str_starts_with($storedPassword, '$2a$')
            || str_starts_with($storedPassword, '$argon2');

        if ($isHashed) {
            // Hashed password → verify
            if (!password_verify($inputPassword, $storedPassword)) {
                throw new LoginException(
                    'Wrong username and/or password',
                    LoginException::INVALID_CREDENTIALS
                );
            }
        } else {
            // Plain password → compare directly
            if ($storedPassword !== $inputPassword) {
                throw new LoginException(
                    'Wrong username and/or password',
                    LoginException::INVALID_CREDENTIALS
                );
            }

            // Upgrade to hashed password
            $hashedPassword = password_hash($inputPassword, PASSWORD_DEFAULT);
            $dao->updatePassword((int) $data['id'], $hashedPassword);
            $storedPassword = $hashedPassword; // Update variable for session storage
        }

        // Login successful → store user in session
        $user = User::create(
            $data['gebruikersnaam'],
            $storedPassword,
            (int) $data['id']
        );

        SessionService::addUser($user);
    }
}
