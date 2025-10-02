<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$adminController = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminController->createConference();
} else {
    $adminController->showCreateConference();
}
?>