<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

$auth = new Auth();

// Require organizer role
if (!$auth->isLoggedIn() || !$auth->hasRole('organizer')) {
    echo json_encode(['success' => false, 'message' => 'Доступ заборонено']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Невірний метод запиту']);
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || !$auth->validateCsrfToken($_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'Недійсний токен безпеки']);
    exit;
}

$conferenceModel = new Conference();
$currentUser = $auth->getCurrentUser();
$conferenceId = (int)($_POST['id'] ?? 0);

// Check if conference exists and belongs to current user
$conference = $conferenceModel->findById($conferenceId);
if (!$conference || $conference['organizer_email'] !== $currentUser['email']) {
    echo json_encode(['success' => false, 'message' => 'Конференцію не знайдено або немає прав доступу']);
    exit;
}

// Delete logo file if exists
if (!empty($conference['logo'])) {
    FileUpload::deleteImage('conferences/' . $conference['logo']);
}

// Delete conference
if ($conferenceModel->delete($conferenceId)) {
    echo json_encode(['success' => true, 'message' => 'Конференцію успішно видалено']);
} else {
    echo json_encode(['success' => false, 'message' => 'Помилка при видаленні конференції']);
}
exit;
?>