<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$auth = new Auth();

// Require organizer role
if (!$auth->isLoggedIn() || !$auth->hasRole('organizer')) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$conferenceModel = new Conference();
$userModel = new User();

$currentUser = $auth->getCurrentUser();
$action = 'create';
$conference = null;

// Check if editing existing conference
if (isset($_GET['id'])) {
    $conference = $conferenceModel->findById($_GET['id']);
    if ($conference && $conference['organizer_email'] === $currentUser['email']) {
        $action = 'edit';
    } else {
        header('Location: ' . BASE_URL . 'organizer_dashboard.php');
        exit;
    }
}

$pageTitle = $action === 'edit' ? 'Редагування конференції' : 'Створення конференції';
$pageContent = 'organizer/conference_form';
include '../../app/Views/layouts/main.php';
?>