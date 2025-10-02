<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

$auth = new Auth();

// Require organizer role
if (!$auth->isLoggedIn() || !$auth->hasRole('organizer')) {
    echo "<p><a href='../login.php'>Увійдіть як організатор</a></p>";
    exit;
}

$conferenceModel = new Conference();
$currentUser = $auth->getCurrentUser();

echo "<h2>Тест редагування конференції</h2>";

// Get conference ID from URL
$conferenceId = $_GET['id'] ?? null;

if (!$conferenceId) {
    echo "<p style='color: red;'>Не вказано ID конференції</p>";
    echo "<p><a href='../organizer_dashboard.php'>Повернутися до панелі</a></p>";
    exit;
}

echo "<p><strong>ID конференції:</strong> $conferenceId</p>";
echo "<p><strong>Поточний користувач:</strong> " . $currentUser['email'] . "</p>";

// Try to find conference
$conference = $conferenceModel->findById($conferenceId);

if (!$conference) {
    echo "<p style='color: red;'>Конференція не знайдена</p>";
} else {
    echo "<h3>Знайдена конференція:</h3>";
    echo "<pre>";
    print_r($conference);
    echo "</pre>";
    
    echo "<p><strong>Організатор конференції:</strong> " . $conference['organizer_email'] . "</p>";
    echo "<p><strong>Поточний користувач:</strong> " . $currentUser['email'] . "</p>";
    
    if ($conference['organizer_email'] === $currentUser['email']) {
        echo "<p style='color: green;'>✅ Доступ дозволено - ви організатор цієї конференції</p>";
        echo "<p><a href='conference_form.php?id=$conferenceId'>Редагувати конференцію</a></p>";
    } else {
        echo "<p style='color: red;'>❌ Доступ заборонено - ви не організатор цієї конференції</p>";
    }
}

echo "<hr>";
echo "<p><a href='../organizer_dashboard.php'>Повернутися до панелі організатора</a></p>";
?>