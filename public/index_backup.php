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
$userModel = new User();
$publicConferences = $conferenceModel->findPublic();

// Generate initials from conference title for logo and format dates
foreach ($publicConferences as &$conference) {
    $conference_initials = '';
    if ($conference['title']) {
        $title_words = explode(' ', trim($conference['title']));
        $count = 0;
        foreach ($title_words as $word) {
            if (!empty($word) && $count < 2) {
                $conference_initials .= mb_strtoupper(mb_substr($word, 0, 1));
                $count++;
            }
        }
    }
    $conference['conference_initials'] = !empty($conference_initials) ? $conference_initials : 'КФ';
}

// Function to format date in Ukrainian
function formatUkrainianDate($date) {
    $months = [
        1 => 'січня', 2 => 'лютого', 3 => 'березня', 4 => 'квітня',
        5 => 'травня', 6 => 'червня', 7 => 'липня', 8 => 'серпня',
        9 => 'вересня', 10 => 'жовтня', 11 => 'листопада', 12 => 'грудня'
    ];
    
    $day = date('j', strtotime($date));
    $month = $months[(int)date('n', strtotime($date))];
    $year = date('Y', strtotime($date));
    
    return "$day $month, $year";
}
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
    
    <!-- Custom Conference Cards CSS -->
    <link href="css/conference-cards.css" rel="stylesheet">

        .conference-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
            text-align: center;
            padding: 2rem 1.5rem;
        }
        
        .conference-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .conference-logo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1.5rem;
            display: block;
            border: 4px solid #f8f9fa;
        }
        
        .conference-initials {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
            margin: 0 auto 1.5rem;
            border: 4px solid #f8f9fa;
        }
        
        .conference-header {
            padding: 0;
            background: none;
            border: none;
            margin-bottom: 1rem;
        }
        
        .conference-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
            line-height: 1.4;
            min-height: 2.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        

        

        
        .conference-status {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-draft {
            background: #f8d7da;
            color: #721c24;
        }
        
        .conference-dates {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid #e9ecef;
        }
        
        .conference-date-single {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .conference-date-range {
            color: #6c757d;
            font-size: 0.85rem;
        }
        
        .date-from, .date-to {
            display: block;
            font-weight: 600;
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
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h2 class="display-6 fw-bold text-center mb-3">Актуальні конференції</h2>
                    <p class="text-center text-muted fs-5">Відкриті для реєстрації та участі</p>
                </div>
            </div>
            
            <div class="row">
                <?php foreach ($publicConferences as $conference): ?>
                <div class="col-lg-4 col-xl-3 mb-4">
                    <div class="card conference-card h-100 position-relative">
                        <!-- Status Badge -->
                        <div class="conference-status status-<?= $conference['status'] ?>">
                            <?= $conference['status'] === 'active' ? 'Активна' : 'Чернетка' ?>
                        </div>
                        
                        <!-- Logo or Initials -->
                        <?php if (!empty($conference['logo'])): ?>
                            <img src="<?= BASE_URL ?>uploads/conferences/<?= htmlspecialchars($conference['logo']) ?>" 
                                 alt="Логотип конференції" 
                                 class="conference-logo">
                        <?php else: ?>
                            <div class="conference-initials">
                                <?= $conference['conference_initials'] ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Conference Title -->
                        <h5 class="conference-title">
                            <?= htmlspecialchars($conference['title']) ?>
                        </h5>
                        
                        <!-- Conference Dates -->
                        <div class="conference-dates">
                            <?php if (!empty($conference['start_date']) && !empty($conference['end_date'])): ?>
                                <?php if (date('Y-m-d', strtotime($conference['start_date'])) === date('Y-m-d', strtotime($conference['end_date']))): ?>
                                    <!-- Single day event -->
                                    <div class="conference-date-single">
                                        <?= formatUkrainianDate($conference['start_date']) ?>
                                    </div>
                                <?php else: ?>
                                    <!-- Multi-day event -->
                                    <div class="conference-date-range">
                                        <?php
                                        $start_day = date('j', strtotime($conference['start_date']));
                                        $end_day = date('j', strtotime($conference['end_date']));
                                        $start_month = date('n', strtotime($conference['start_date']));
                                        $end_month = date('n', strtotime($conference['end_date']));
                                        $year = date('Y', strtotime($conference['end_date']));
                                        
                                        $months = [
                                            1 => 'січня', 2 => 'лютого', 3 => 'березня', 4 => 'квітня',
                                            5 => 'травня', 6 => 'червня', 7 => 'липня', 8 => 'серпня',
                                            9 => 'вересня', 10 => 'жовтня', 11 => 'листопада', 12 => 'грудня'
                                        ];
                                        
                                        if ($start_month === $end_month) {
                                            echo "<span class=\"date-from\">$start_day-$end_day {$months[$end_month]}, $year</span>";
                                        } else {
                                            echo "<span class=\"date-from\">$start_day {$months[$start_month]} - $end_day {$months[$end_month]}, $year</span>";
                                        }
                                        ?>
                                    </div>
                                <?php endif; ?>
                            <?php elseif (!empty($conference['start_date'])): ?>
                                <div class="conference-date-single">
                                    <?= formatUkrainianDate($conference['start_date']) ?>
                                </div>
                            <?php else: ?>
                                <div class="conference-date-single text-muted">
                                    Дати уточнюються
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($publicConferences) === 0): ?>
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-1 text-muted mb-3"></i>
                        <h4 class="text-muted">Наразі немає активних конференцій</h4>
                        <p class="text-muted">Слідкуйте за оновленнями або зверніться до адміністратора</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php else: ?>
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-plus display-1 text-muted mb-3"></i>
                        <h4 class="text-muted">Конференції скоро з'являться</h4>
                        <p class="text-muted">Організатори працюють над підготовкою нових заходів</p>
                    </div>
                </div>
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