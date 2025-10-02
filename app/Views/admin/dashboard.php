<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2 me-2"></i>Панель адміністратора</h2>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['users']['total'] ?></h4>
                        <p class="mb-0">Користувачів</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['conferences']['total'] ?></h4>
                        <p class="mb-0">Конференцій</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-check fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['users']['admins'] ?></h4>
                        <p class="mb-0">Адміністраторів</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['conferences']['active'] ?? 0 ?></h4>
                        <p class="mb-0">Активних конференцій</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-event fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Управління користувачами</h5>
            </div>
            <div class="card-body">
                <p class="card-text">Додавання, редагування та видалення користувачів системи</p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>admin/users.php" class="btn btn-primary">
                        <i class="bi bi-eye me-1"></i>Переглянути всіх
                    </a>
                    <a href="<?= BASE_URL ?>admin/user_form.php" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Додати користувача
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Управління конференціями</h5>
            </div>
            <div class="card-body">
                <p class="card-text">Створення та управління конференціями</p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>admin/conferences.php" class="btn btn-primary">
                        <i class="bi bi-eye me-1"></i>Переглянути всі
                    </a>
                    <a href="<?= BASE_URL ?>admin/conference_form.php" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Додати конференцію
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Conference Statistics -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Статистика конференцій</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="p-3">
                            <h3 class="text-secondary"><?= $stats['conferences']['draft'] ?? 0 ?></h3>
                            <p class="mb-0">Чернетки</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <h3 class="text-success"><?= $stats['conferences']['active'] ?? 0 ?></h3>
                            <p class="mb-0">Активні</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <h3 class="text-primary"><?= $stats['conferences']['completed'] ?? 0 ?></h3>
                            <p class="mb-0">Завершені</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <h3 class="text-danger"><?= $stats['conferences']['cancelled'] ?? 0 ?></h3>
                            <p class="mb-0">Скасовані</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>