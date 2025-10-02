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

// Check if file was uploaded
if (!isset($_FILES['logo']) || $_FILES['logo']['error'] === UPLOAD_ERR_NO_FILE) {
    $auth->setFlashMessage('error', 'Файл логотипу не було вибрано');
    header('Location: ' . BASE_URL . 'organizer/conference_form.php?id=' . $conferenceId);
    exit;
}

// Upload logo
$uploadResult = FileUpload::uploadImage($_FILES['logo'], 'conferences/', $conference['logo']);

if (!$uploadResult['success']) {
    $auth->setFlashMessage('error', $uploadResult['message']);
    header('Location: ' . BASE_URL . 'organizer/conference_form.php?id=' . $conferenceId);
    exit;
}

// Update conference logo in database
if ($conferenceModel->updateLogo($conferenceId, $uploadResult['filename'])) {
    $auth->setFlashMessage('success', 'Логотип конференції успішно оновлено');
} else {
    // Delete uploaded file if database update failed
    FileUpload::deleteImage($uploadResult['path']);
    $auth->setFlashMessage('error', 'Помилка при оновленні логотипу в базі даних');
}

header('Location: ' . BASE_URL . 'organizer/conference_form.php?id=' . $conferenceId);
exit;
?>