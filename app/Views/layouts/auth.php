<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Вхід в систему' ?> - Conference Management</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        .auth-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <!-- Flash Messages -->
                <?php 
                $flashMessages = $auth->getAllFlashMessages();
                if (!empty($flashMessages)): 
                ?>
                <?php foreach ($flashMessages as $type => $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show mb-4" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>

                <div class="auth-card">
                    <div class="auth-header p-4 text-center">
                        <i class="bi bi-calendar-event fs-1 mb-2"></i>
                        <h4 class="mb-0">Conference Management</h4>
                        <p class="mb-0 opacity-75">Система управління конференціями</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <?php include __DIR__ . '/../' . $pageContent . '.php'; ?>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <a href="<?= BASE_URL ?>" class="text-white text-decoration-none">
                        <i class="bi bi-house me-1"></i>На головну
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>