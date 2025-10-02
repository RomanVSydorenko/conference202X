<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$adminController = new AdminController();

if ($_GET['id'] ?? '') {
    $adminController->showEditConference();
} else {
    $adminController->editConference();
}
?>