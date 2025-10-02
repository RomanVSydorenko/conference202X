<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Conference Management System' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>">
                <i class="bi bi-calendar-event me-2"></i>
                <?= SITE_NAME ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>index.php">
                            <i class="bi bi-house me-1"></i>Головна
                        </a>
                    </li>
                    
                    <?php if ($auth->isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>conferences.php">
                                <i class="bi bi-calendar3 me-1"></i>Конференції
                            </a>
                        </li>
                        
                        <?php if ($auth->hasRole('organizer')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>organizer_dashboard.php">
                                <i class="bi bi-person-gear me-1"></i>Панель організатора
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if ($auth->hasRole('admin')): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i>Адміністрування
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/dashboard.php">
                                    <i class="bi bi-speedometer2 me-2"></i>Панель керування
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/users.php">
                                    <i class="bi bi-people me-2"></i>Користувачі
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/conferences.php">
                                    <i class="bi bi-calendar-check me-2"></i>Конференції
                                </a></li>
                            </ul>
                        </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if ($auth->isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <?php if (!empty($currentUser['photo'])): ?>
                                    <img src="<?= BASE_URL ?>uploads/profiles/<?= htmlspecialchars($currentUser['photo']) ?>" 
                                         alt="Фото профілю" 
                                         class="rounded-circle me-2" 
                                         style="width: 32px; height: 32px; object-fit: cover;">
                                <?php else: ?>
                                    <?php
                                    $firstName = $currentUser['first_name'] ?? 'К';
                                    $lastName = $currentUser['last_name'] ?? 'О';
                                    $initials = mb_strtoupper(mb_substr($firstName, 0, 1, 'UTF-8') . mb_substr($lastName, 0, 1, 'UTF-8'), 'UTF-8');
                                    $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9'];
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
                                    $bgColor = $colors[$hash % count($colors)];
                                    ?>
                                    <div class="avatar text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 32px; height: 32px; font-size: 0.9rem; background-color: <?= $bgColor ?>;">
                                        <?= $initials ?>
                                    </div>
                                <?php endif; ?>
                                <?= htmlspecialchars($currentUser['first_name'] ?? 'Користувач') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="dropdown-header d-flex align-items-center pb-2">
                                    <?php if (!empty($currentUser['photo'])): ?>
                                        <img src="<?= BASE_URL ?>uploads/profiles/<?= htmlspecialchars($currentUser['photo']) ?>" 
                                             alt="Фото профілю" 
                                             class="rounded-circle me-2" 
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php else: ?>
                                        <?php
                                        $firstName = $currentUser['first_name'] ?? 'К';
                                        $lastName = $currentUser['last_name'] ?? 'О';
                                        $initials = mb_strtoupper(mb_substr($firstName, 0, 1, 'UTF-8') . mb_substr($lastName, 0, 1, 'UTF-8'), 'UTF-8');
                                        $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9'];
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
                                        $bgColor = $colors[$hash % count($colors)];
                                        ?>
                                        <div class="avatar text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 40px; height: 40px; font-size: 1.1rem; background-color: <?= $bgColor ?>;">
                                            <?= $initials ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? '')) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($currentUser['email'] ?? '') ?></small>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>profile.php">
                                    <i class="bi bi-person me-2"></i>Профіль
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Вихід
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>login.php">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Вхід
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>register.php">
                                <i class="bi bi-person-plus me-1"></i>Реєстрація
                            </a>
                        </li>
                    <?php endif; ?>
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

    <!-- Main Content -->
    <main class="container my-4">
        <?php include __DIR__ . '/../' . $pageContent . '.php'; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6>Conference Management System</h6>
                    <p class="text-muted small mb-0">Система управління конференціями</p>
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
    
    <!-- Custom JavaScript -->
    <script src="<?= BASE_URL ?>js/app.js"></script>
    
    <!-- Page specific JavaScript -->
    <?php if (isset($pageJS)): ?>
        <script><?= $pageJS ?></script>
    <?php endif; ?>
</body>
</html>