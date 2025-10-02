<?php
require_once '../config/config.php';
require_once '../config/database.php';

$auth = new Auth();
$auth->requireLogin();

$conferenceModel = new Conference();
$userModel = new User();

$currentUser = $auth->getCurrentUser();
$userConferences = $conferenceModel->findByOrganizer($currentUser['email']);
$publicConferences = $conferenceModel->findPublic();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель користувача - Conference Management</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-calendar-event me-2"></i>
                Conference Management
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-house me-1"></i>Панель
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="conferences.php">
                            <i class="bi bi-calendar3 me-1"></i>Конференції
                        </a>
                    </li>
                    
                    <?php if ($auth->hasRole('admin')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-gear me-1"></i>Адміністрування
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="admin/dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Панель керування
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="admin/users.php">
                                <i class="bi bi-people me-2"></i>Користувачі
                            </a></li>
                            <li><a class="dropdown-item" href="admin/conferences.php">
                                <i class="bi bi-calendar-check me-2"></i>Конференції
                            </a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= htmlspecialchars($currentUser['first_name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="bi bi-person me-2"></i>Профіль
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Вихід
                            </a></li>
                        </ul>
                    </li>
                </ul>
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

    <div class="container my-4">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    Вітаємо, <?= htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']) ?>!
                                </h2>
                                <p class="mb-0 opacity-75">
                                    <?= htmlspecialchars($currentUser['workplace']) ?> • 
                                    Ролі: <?php
                                    $roles = explode(',', $currentUser['roles']);
                                    $roleTexts = array_map(function($role) {
                                        return [
                                            'admin' => 'Адміністратор',
                                            'organizer' => 'Організатор',
                                            'reviewer' => 'Рецензент',
                                            'user' => 'Користувач'
                                        ][$role] ?? $role;
                                    }, $roles);
                                    echo implode(', ', $roleTexts);
                                    ?>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <i class="bi bi-person-circle" style="font-size: 4rem; opacity: 0.5;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- My Conferences -->
            <?php if ($auth->hasRole('organizer') || $auth->hasRole('admin')): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Мої конференції</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($userConferences)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">У вас поки немає конференцій</p>
                            <?php if ($auth->hasRole('admin')): ?>
                            <a href="admin/conference_form.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Створити конференцію
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach (array_slice($userConferences, 0, 3) as $conf): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($conf['title']) ?></h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?= $conf['start_date'] ? date('d.m.Y', strtotime($conf['start_date'])) : 'Дата не визначена' ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-<?php
                                        echo $conf['status'] === 'active' ? 'success' : 
                                             ($conf['status'] === 'draft' ? 'secondary' : 
                                             ($conf['status'] === 'completed' ? 'primary' : 'danger'));
                                    ?>">
                                        <?php
                                        echo $conf['status'] === 'active' ? 'Активна' : 
                                             ($conf['status'] === 'draft' ? 'Чернетка' : 
                                             ($conf['status'] === 'completed' ? 'Завершена' : 'Скасована'));
                                        ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if (count($userConferences) > 3): ?>
                        <div class="text-center mt-3">
                            <a href="conferences.php" class="btn btn-outline-primary btn-sm">
                                Показати всі (<?= count($userConferences) ?>)
                            </a>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Public Conferences -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i>Публічні конференції</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($publicConferences)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Наразі немає публічних конференцій</p>
                        </div>
                        <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach (array_slice($publicConferences, 0, 3) as $conf): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($conf['title']) ?></h6>
                                        <small class="text-muted">
                                            <i class="bi bi-person me-1"></i>
                                            <?= htmlspecialchars($conf['organizer_email']) ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-success">Публічна</span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if (count($publicConferences) > 3): ?>
                        <div class="text-center mt-3">
                            <a href="conferences.php" class="btn btn-outline-primary btn-sm">
                                Показати всі (<?= count($publicConferences) ?>)
                            </a>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Швидкі дії</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="profile.php" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-person me-2"></i>Мій профіль
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="conferences.php" class="btn btn-outline-success w-100">
                                    <i class="bi bi-calendar3 me-2"></i>Всі конференції
                                </a>
                            </div>
                            
                            <?php if ($auth->hasRole('admin')): ?>
                            <div class="col-md-3 mb-2">
                                <a href="admin/dashboard.php" class="btn btn-outline-warning w-100">
                                    <i class="bi bi-speedometer2 me-2"></i>Адмін панель
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="admin/conference_form.php" class="btn btn-outline-info w-100">
                                    <i class="bi bi-plus-circle me-2"></i>Нова конференція
                                </a>
                            </div>
                            <?php else: ?>
                            <div class="col-md-6"></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6>Conference Management System</h6>
                    <p class="text-muted small mb-0">Система управління науковими конференціями</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted small mb-0">
                        © <?= date('Y') ?> Всі права захищені
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app.js"></script>
</body>
</html>