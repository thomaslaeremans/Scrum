<?php
declare(strict_types=1);

session_start();

use App\Services\RegisterService;

require_once __DIR__ . '/App/Services/RegisterService.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $service = new RegisterService();
        $service->registerUser($_POST);

        $_SESSION['success'] = "Registratie geslaagd! Je kunt nu inloggen.";
        header('Location: loginController.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['errors'] = [$e->getMessage()];
        header('Location: registerController.php');
        exit;
    }
}
