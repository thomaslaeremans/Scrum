<?php
declare(strict_types=1);
session_start();

$title = "Aanmelden";

// Get success or error messages from session
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']); // Clear after showing

$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']); // Clear after showing

require_once __DIR__ . '/App/Views/login/login.php';
