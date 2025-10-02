<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$auth = new Auth();

// Require organizer role
if (!$auth->isLoggedIn() || !$auth->hasRole('organizer')) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'organizer_dashboard.php');
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || !$auth->validateCsrfToken($_POST['csrf_token'])) {
    $auth->setFlashMessage('error', 'Недійсний токен безпеки');
    header('Location: ' . BASE_URL . 'organizer_dashboard.php');
    exit;
}

$conferenceModel = new Conference();
$currentUser = $auth->getCurrentUser();
$conferenceId = (int)($_POST['conference_id'] ?? 0);

// Check if conference exists and belongs to current user
$conference = $conferenceModel->findById($conferenceId);
if (!$conference || $conference['organizer_email'] !== $currentUser['email']) {
    $auth->setFlashMessage('error', 'Конференцію не знайдено або немає прав доступу');
    header('Location: ' . BASE_URL . 'organizer_dashboard.php');
    exit;
}

if (!empty($conference['logo'])) {
    // Delete file from filesystem
    FileUpload::deleteImage('conferences/' . $conference['logo']);
    
    // Remove logo from database
    if ($conferenceModel->updateLogo($conferenceId, null)) {
        $auth->setFlashMessage('success', 'Логотип конференції видалено');
    } else {
        $auth->setFlashMessage('error', 'Помилка при видаленні логотипу');
    }
} else {
    $auth->setFlashMessage('info', 'Логотип не встановлено');
}

header('Location: ' . BASE_URL . 'organizer/conference_form.php?id=' . $conferenceId);
exit;
?>