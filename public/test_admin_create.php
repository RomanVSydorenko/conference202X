<?php
require_once '../config/config.php';
require_once '../config/database.php';

$auth = new Auth();

echo "<h2>Тест створення конференції адміністратором</h2>";

if (!$auth->isLoggedIn()) {
    echo "<p><a href='login.php'>Спочатку увійдіть в систему</a></p>";
    exit;
}

if (!$auth->hasRole('admin')) {
    echo "<p>Ви не маєте прав адміністратора</p>";
    exit;
}

// Simulate POST request
if ($_POST) {
    echo "<h3>Отримані дані:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Test creation
    $adminController = new AdminController();
    try {
        $adminController->createConference();
    } catch (Exception $e) {
        echo "<p style='color: red;'>Помилка: " . $e->getMessage() . "</p>";
    }
} else {
    // Show test form
    ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
        
        <div class="mb-3">
            <label>Назва конференції:</label>
            <input type="text" name="title" value="Тестова конференція 2025" required class="form-control">
        </div>
        
        <div class="mb-3">
            <label>Email організатора:</label>
            <input type="email" name="organizer_email" value="organizer@conference.com" required class="form-control">
        </div>
        
        <button type="submit" class="btn btn-primary">Створити конференцію</button>
    </form>
    <?php
}
?>