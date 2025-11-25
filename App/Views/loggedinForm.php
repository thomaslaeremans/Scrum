<?php
declare(strict_types=1);

require_once __DIR__ . '/../Services/SessionService.php';
require_once __DIR__ . '/../Entities/User.php';

use App\SessionService;
use App\Entities\User;

// Get the logged-in user
$user = SessionService::getUser();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged in</title>
</head>

<body>
    <p>Je bent ingelogd als
        <?php
        if ($user instanceof User) {
            echo htmlspecialchars($user->getName(), ENT_QUOTES, 'UTF-8');
        } else {
            echo 'onbekende gebruiker';
        }
        ?>
    </p>

    <!-- Logout button -->
    <form action="logoutController.php" method="POST" style="margin-top:20px;">
        <button type="submit">Logout</button>
    </form>
</body>

</html>