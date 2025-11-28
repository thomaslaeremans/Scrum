<?php
namespace App\Data;

require_once __DIR__ . '/AbstractDataHandler.php'; // relative path to the file

use PDO;
use App\Entities\User;

class UserDAO extends AbstractDataHandler
{
    public function getUserByName(User $user): ?array
    {
        $this->connectToDB();

        $stmt = $this->pdo->prepare(
            "SELECT gebruikersAccountID AS id, emailadres AS gebruikersnaam, paswoord AS wachtwoord, disabled
             FROM gebruikersaccounts
             WHERE emailadres = :userName"
        );

        $stmt->execute([':userName' => $user->getName()]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->disconnect();

        return $data ?: null;
    }
    public function updatePassword(int $userId, string $hashedPassword): void
    {
        $this->connectToDB();
        $stmt = $this->pdo->prepare(
            "UPDATE gebruikersaccounts SET paswoord = :hash WHERE gebruikersAccountID = :id"
        );
        $stmt->execute([
            ':hash' => $hashedPassword,
            ':id' => $userId
        ]);
        $this->disconnect();
    }
}
