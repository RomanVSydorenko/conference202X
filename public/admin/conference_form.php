<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$adminController = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle POST request - could be create or update
    if (isset($_POST['id'])) {
        $adminController->editConference();
    } else {
        $adminController->createConference();
    }
} else {
    // Handle GET request - show form for create or edit
    if (isset($_GET['id'])) {
        $adminController->showEditConference();
    } else {
        $adminController->showCreateConference();
    }
}
?>