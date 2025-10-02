<?php
require_once '../config/config.php';
require_once '../config/database.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Тест створення конференції</h2>";

try {
    $conferenceModel = new Conference();
    
    $testData = [
        'title' => 'Тестова конференція ' . date('Y-m-d H:i:s'),
        'organizer_email' => 'organizer@conference.com',
        'status' => 'draft',
        'visibility' => 'hidden',
        'description' => '',
        'start_date' => null,
        'end_date' => null,
        'submission_deadline' => null,
        'location' => '',
        'max_participants' => null,
        'created_by' => 1
    ];
    
    echo "<h3>Дані для створення:</h3>";
    echo "<pre>";
    print_r($testData);
    echo "</pre>";
    
    $result = $conferenceModel->create($testData);
    
    if ($result) {
        echo "<p style='color: green;'>✅ Конференція успішно створена з ID: $result</p>";
        
        // Test retrieval
        $conference = $conferenceModel->findById($result);
        echo "<h3>Створена конференція:</h3>";
        echo "<pre>";
        print_r($conference);
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>❌ Помилка при створенні конференції</p>";
        
        // Get PDO error info
        global $conn;
        if ($conn) {
            $errorInfo = $conn->errorInfo();
            echo "<p>PDO Error: " . $errorInfo[2] . "</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<p><a href='admin/conference_form.php'>Форма створення конференції</a></p>";
echo "<p><a href='admin/conferences.php'>Список конференцій</a></p>";
?>