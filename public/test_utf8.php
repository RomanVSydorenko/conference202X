<?php
// Встановлюємо BASE_URL для тесту
define('BASE_URL', 'http://localhost:8001/');

// Тестові дані з різними алфавітами
$testUsers = [
    ['first_name' => 'Іван', 'last_name' => 'Петренко', 'photo' => ''],
    ['first_name' => 'John', 'last_name' => 'Smith', 'photo' => ''],
    ['first_name' => 'María', 'last_name' => 'García', 'photo' => ''],
    ['first_name' => 'Αλέξανδρος', 'last_name' => 'Παπαδόπουλος', 'photo' => ''],
    ['first_name' => 'محمد', 'last_name' => 'أحمد', 'photo' => ''],
    ['first_name' => '张', 'last_name' => '三', 'photo' => ''],
];

// Функція для генерації кольору (копія з BaseController)
function getAvatarColor($initials) {
    $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9', '#F8C471', '#82E0AA', '#F1948A', '#D7BDE2', '#A3E4D7', '#F9E79F', '#FADBD8', '#AED6F1', '#ABEBC6'];
    
    $hash = 0;
    for ($i = 0; $i < mb_strlen($initials, 'UTF-8'); $i++) {
        $char = mb_substr($initials, $i, 1, 'UTF-8');
        if (function_exists('mb_ord')) {
            $hash += mb_ord($char);
        } else {
            $utf32 = mb_convert_encoding($char, 'UTF-32BE', 'UTF-8');
            $hash += unpack('N', $utf32)[1];
        }
    }
    
    return $colors[$hash % count($colors)];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест UTF-8 Аватарів</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Тест UTF-8 підтримки для аватарів</h1>
    
    <div class="row">
        <?php foreach ($testUsers as $user): ?>
            <?php
            // UTF-8 безпечна генерація ініціалів
            $firstName = mb_substr($user['first_name'], 0, 1, 'UTF-8');
            $lastName = mb_substr($user['last_name'], 0, 1, 'UTF-8'); 
            $initials = mb_strtoupper($firstName . $lastName, 'UTF-8');
            $bgColor = getAvatarColor($initials);
            ?>
            
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="avatar text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 80px; height: 80px; font-size: 1.5rem; background-color: <?= $bgColor ?>;">
                            <?= htmlspecialchars($initials) ?>
                        </div>
                        <h6 class="card-title"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h6>
                        <p class="card-text">
                            <small class="text-muted">Ініціали: <?= htmlspecialchars($initials) ?></small><br>
                            <small class="text-muted">Колір: <?= $bgColor ?></small>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="mt-4">
        <a href="<?= BASE_URL ?>" class="btn btn-primary">Повернутися на головну</a>
    </div>
</div>
</body>
</html>