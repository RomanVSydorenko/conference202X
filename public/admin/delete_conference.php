<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$adminController = new AdminController();
$adminController->deleteConference();
?>