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
$conferenceId = (int)($_POST['id'] ?? 0);

// Check if conference exists and belongs to current user
$conference = $conferenceModel->findById($conferenceId);
if (!$conference || $conference['organizer_email'] !== $currentUser['email']) {
    $auth->setFlashMessage('error', 'Конференцію не знайдено або немає прав доступу');
    header('Location: ' . BASE_URL . 'organizer_dashboard.php');
    exit;
}

// Prepare data
$data = [
    'title' => trim($_POST['title'] ?? ''),
    'organizer_email' => $currentUser['email'],
    'description' => trim($_POST['description'] ?? ''),
    'location' => trim($_POST['location'] ?? ''),
    'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
    'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
    'submission_deadline' => !empty($_POST['submission_deadline']) ? $_POST['submission_deadline'] : null,
    'max_participants' => !empty($_POST['max_participants']) ? (int)$_POST['max_participants'] : null,
    'status' => $_POST['status'] ?? $conference['status'],
    'visibility' => $_POST['visibility'] ?? $conference['visibility']
];

// Validate required fields
if (empty($data['title'])) {
    $auth->setFlashMessage('error', 'Назва конференції є обов\'язковою');
    header('Location: ' . BASE_URL . 'organizer/conference_form.php?id=' . $conferenceId);
    exit;
}

// Update conference
if ($conferenceModel->update($conferenceId, $data)) {
    $auth->setFlashMessage('success', 'Конференцію успішно оновлено');
} else {
    $auth->setFlashMessage('error', 'Помилка при оновленні конференції');
}

header('Location: ' . BASE_URL . 'organizer/conference_form.php?id=' . $conferenceId);
exit;
?>