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
    header('Location: ' . BASE_URL . 'organizer/conference_form.php');
    exit;
}

$conferenceModel = new Conference();
$currentUser = $auth->getCurrentUser();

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
    'created_by' => $currentUser['id']
];

// Set status based on action
$action = $_POST['action'] ?? 'save_draft';
if ($action === 'save_active') {
    $data['status'] = 'active';
    $data['visibility'] = $_POST['visibility'] ?? 'hidden';
} else {
    $data['status'] = 'draft';
    $data['visibility'] = 'hidden';
}

// Validate required fields
if (empty($data['title'])) {
    $auth->setFlashMessage('error', 'Назва конференції є обов\'язковою');
    header('Location: ' . BASE_URL . 'organizer/conference_form.php');
    exit;
}

// Create conference
$conferenceId = $conferenceModel->create($data);

if ($conferenceId) {
    $auth->setFlashMessage('success', 'Конференцію успішно створено');
    header('Location: ' . BASE_URL . 'organizer/conference_form.php?id=' . $conferenceId);
} else {
    $auth->setFlashMessage('error', 'Помилка при створенні конференції');
    header('Location: ' . BASE_URL . 'organizer/conference_form.php');
}
exit;
?>