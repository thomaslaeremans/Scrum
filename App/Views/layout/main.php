<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title ?></title>
</head>

<body>

    <nav>
        <ul>
            <?php require_once 'App/Views/components/navBarItems.php'; ?>
        </ul>
    </nav>

    <main>
        <?php include $view ?>
    </main>


</body>

</html>