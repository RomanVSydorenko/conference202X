<?php
require_once '../config/config.php';
require_once '../config/database.php';

session_start();

$auth = new Auth();

echo "<h2>Тест автентифікації організатора</h2>";

if ($auth->isLoggedIn()) {
    $user = $auth->getCurrentUser();
    echo "<p>Користувач увійшов: " . $user['email'] . "</p>";
    echo "<p>Ролі користувача: " . $user['roles'] . "</p>";
    
    if ($auth->hasRole('organizer')) {
        echo "<p style='color: green;'>✓ Користувач має роль організатора</p>";
        
        $conferenceModel = new Conference();
        $conferences = $conferenceModel->findByOrganizer($user['email']);
        echo "<p>Знайдено конференцій: " . count($conferences) . "</p>";
        
        if (!empty($conferences)) {
            echo "<ul>";
            foreach ($conferences as $conf) {
                echo "<li>" . htmlspecialchars($conf['title']) . " (ID: " . $conf['id'] . ")</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p style='color: red;'>✗ Користувач НЕ має роль організатора</p>";
    }
} else {
    echo "<p>Користувач не увійшов в систему</p>";
    echo "<p><a href='login.php'>Увійти в систему</a></p>";
}

echo "<hr>";
echo "<p><a href='organizer_dashboard.php'>Панель організатора</a></p>";
echo "<p><a href='dashboard.php'>Головна панель</a></p>";
?>