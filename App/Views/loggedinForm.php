<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
</head>

<body>
    <p>
        Je bent ingelogd als
        <?= htmlspecialchars($loggedInName, ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <form action="logoutController.php" method="POST" style="margin-top:20px;">
        <button type="submit">Logout</button>
    </form>
</body>

</html>