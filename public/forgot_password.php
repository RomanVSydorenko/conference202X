<?php
require_once '../config/config.php';
require_once '../config/database.php';

$authController = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->forgotPassword();
} else {
    $authController->showForgotPassword();
}
?>