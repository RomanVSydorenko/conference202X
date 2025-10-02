<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$adminController = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form submission (edit user data)
    $adminController->editUser();
} else {
    // Show edit form
    $adminController->showEditUser();
}
?>