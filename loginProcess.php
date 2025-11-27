<?php
declare(strict_types=1);
session_start(); // <- dit ontbreekt
require_once './App/Entities/User.php';
require_once './App/Services/LoginService.php';
require_once './App/Services/SessionService.php';
require_once './App/Exceptions/LoginException.php';

use App\Entities\User;
use App\Services\LoginService;
use App\SessionService;
use App\Exceptions\LoginException;

$formUser = User::create($_POST['email'], $_POST['password']);
$loginService = new LoginService();

try {
    $loginService->loginUser($formUser);
    header('Location: privatePageController.php');
    exit;
} catch (LoginException $e) {
    // Store the error message under 'error' in the session
    $_SESSION['error'] = $e->getMessage();
    header('Location: loginController.php');
    exit;
}