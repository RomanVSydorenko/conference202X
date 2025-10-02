<?php
require_once '../config/config.php';
require_once '../config/database.php';

$auth = new Auth();

// Require organizer role
if (!$auth->isLoggedIn() || !$auth->hasRole('organizer')) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$conferenceModel = new Conference();
$userModel = new User();

// Get current user
$currentUser = $auth->getCurrentUser();
$currentUserId = $currentUser['id'];

// Get conferences organized by current user
$conferences = $conferenceModel->findByOrganizer($currentUser['email']);

$pageTitle = 'Панель організатора';
$pageContent = 'organizer/dashboard';
include '../app/Views/layouts/main.php';
?>