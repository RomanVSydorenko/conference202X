<?php
require_once '../config/config.php';
require_once '../config/database.php';

$auth = new Auth();

// If already logged in, redirect to dashboard
if ($auth->isLoggedIn()) {
    if ($auth->hasRole('admin')) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
}

$conferenceModel = new Conference();
$publicConferences = $conferenceModel->findPublic();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conference Management System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-calendar-event text-primary me-2"></i>
                Conference Management
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="login.php">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Вхід
                </a>
                <a class="nav-link" href="register.php">
                    <i class="bi bi-person-plus me-1"></i>Реєстрація
                </a>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php 
    $flashMessages = $auth->getAllFlashMessages();
    if (!empty($flashMessages)): 
    ?>
    <div class="container mt-3">
        <?php foreach ($flashMessages as $type => $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show" role="alert">
            <?= $message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Система управління конференціями
                    </h1>
                    <p class="lead mb-4">
                        Професійна платформа для організації наукових конференцій, 
                        управління користувачами та контенту
                    </p>
                    <div class="d-flex gap-3">
                        <a href="register.php" class="btn btn-light btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Реєстрація
                        </a>
                        <a href="login.php" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Увійти
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="bi bi-calendar-check" style="font-size: 200px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-12">
                    <h2 class="display-6 fw-bold mb-3">Можливості системи</h2>
                    <p class="text-muted">Всі необхідні інструменти для успішної організації конференцій</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="feature-icon mx-auto">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5>Управління користувачами</h5>
                        <p class="text-muted">
                            Система ролей: адміністратори, організатори, рецензенти та користувачі
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="feature-icon mx-auto">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <h5>Організація конференцій</h5>
                        <p class="text-muted">
                            Створення, редагування та управління конференціями з різними статусами
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="feature-icon mx-auto">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Безпека</h5>
                        <p class="text-muted">
                            Надійна система аутентифікації та авторизації користувачів
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Public Conferences -->
    <?php if (!empty($publicConferences)): ?>
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-12">
                    <h2 class="display-6 fw-bold text-center mb-3">Публічні конференції</h2>
                    <p class="text-center text-muted">Актуальні конференції, відкриті для реєстрації</p>
                </div>
            </div>
            
            <div class="row">
                <?php foreach ($publicConferences as $conference): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($conference['title']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($conference['description']) ?></p>
                            
                            <?php if ($conference['start_date']): ?>
                            <p class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                <?= date('d.m.Y H:i', strtotime($conference['start_date'])) ?>
                            </p>
                            <?php endif; ?>
                            
                            <?php if ($conference['location']): ?>
                            <p class="text-muted">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($conference['location']) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-transparent">
                            <small class="text-muted">
                                Організатор: <?= htmlspecialchars($conference['organizer_email']) ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6>Conference Management System</h6>
                    <p class="mb-0 text-muted">Система управління науковими конференціями</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-muted">© <?= date('Y') ?> Всі права захищені</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>