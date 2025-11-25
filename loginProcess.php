<?php
declare(strict_types=1);

require_once './App/Entities/User.php';
require_once './App/Services/LoginService.php';
require_once './App/Services/SessionService.php';
require_once './App/Exceptions/LoginException.php';

use App\Entities\User;
use App\Services\LoginService;
use App\SessionService;
use App\Exceptions\LoginException;

$formUser = User::create($_POST['userName'], $_POST['password']);
$loginService = new LoginService();

try {
    $loginService->loginUser($formUser);
    header('Location: privatePageController.php');
    exit;
} catch (LoginException $e) {
    // Store the error message in session instead of URL
    SessionService::addError($e->getMessage());
    header('Location: loginController.php');
    exit;
}
